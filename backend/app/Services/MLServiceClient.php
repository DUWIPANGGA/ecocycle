<?php

namespace App\Services;

use App\Exceptions\MlAnalysisFailedException;
use App\Exceptions\MlServiceUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MLServiceClient
{
    private const RECOMMENDATION_TYPES = [
        'fertilizer',
        'animal_feed',
        'recycling',
        'other',
        'not_suitable',
    ];

    public function health(): array
    {
        $baseUrl = (string) config('services.ml.base_url');
        $timeout = (int) config('services.ml.timeout', 30);

        if ($baseUrl === '') {
            return ['reachable' => false, 'message' => 'ML_SERVICE_URL belum dikonfigurasi.'];
        }

        try {
            $response = Http::baseUrl($baseUrl)
                ->timeout(min(5, $timeout))
                ->acceptJson()
                ->get('/health');

            return [
                'reachable' => $response->successful(),
                'status_code' => $response->status(),
                'message' => $response->successful() ? 'ML Service dapat dihubungi.' : 'ML Service mengembalikan status tidak sehat.',
                'body' => $response->json(),
            ];
        } catch (ConnectionException $exception) {
            return [
                'reachable' => false,
                'status_code' => null,
                'message' => 'ML Service tidak dapat dihubungi.',
                'body' => null,
            ];
        }
    }

    public function analyze(string $absolutePath, array $metadata = []): array
    {
        $baseUrl = (string) config('services.ml.base_url');
        $timeout = (int) config('services.ml.timeout', 30);

        if ($baseUrl === '' || ! is_file($absolutePath)) {
            throw new MlServiceUnavailableException('ML Service belum dikonfigurasi atau file tidak ditemukan.');
        }

        try {
            $response = Http::baseUrl($baseUrl)
                ->timeout($timeout)
                ->connectTimeout(min(10, $timeout))
                ->acceptJson()
                ->attach(
                    'image',
                    file_get_contents($absolutePath),
                    $metadata['filename'] ?? basename($absolutePath)
                )
                ->post('/api/v1/analyze', array_filter([
                    'scan_id' => $metadata['scan_id'] ?? null,
                    'user_id' => $metadata['user_id'] ?? null,
                ]));
        } catch (ConnectionException $exception) {
            throw new MlServiceUnavailableException(
                'ML Service tidak dapat dihubungi. Silakan coba beberapa saat lagi.',
                $exception
            );
        }

        return $this->normalizeResponse($response);
    }

    private function normalizeResponse(Response $response): array
    {
        if (in_array($response->status(), [502, 503, 504], true)) {
            throw new MlServiceUnavailableException('ML Service sedang tidak tersedia.');
        }

        if ($response->failed()) {
            $body = $response->json();
            $message = is_array($body)
                ? (string) ($body['detail'] ?? $body['message'] ?? 'Analisis gagal diproses.')
                : 'Analisis gagal diproses.';

            Log::warning('ML service analysis failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new MlAnalysisFailedException($message);
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new MlAnalysisFailedException('Respons ML Service tidak valid.');
        }

        return $this->normalizePayload($payload);
    }

    private function normalizePayload(array $payload): array
    {
        $root = $payload;
        foreach (['data', 'result', 'prediction', 'analysis'] as $key) {
            if (isset($payload[$key]) && is_array($payload[$key])) {
                $root = array_merge($payload, $payload[$key]);
                break;
            }
        }

        $status = strtolower((string) ($root['status'] ?? $root['analysis_status'] ?? ''));
        $mode = strtolower((string) (
            $root['analysis_mode']
            ?? $root['mode']
            ?? ($root['metadata']['mode'] ?? null)
            ?? ''
        ));

        if ($mode === '' && in_array($status, ['simulated', 'simulation'], true)) {
            $mode = 'simulation';
        }

        $modelDeployed = $root['model_deployed'] ?? $root['is_model_deployed'] ?? null;
        $modelNotDeployed = $status === 'model_not_deployed'
            || $modelDeployed === false
            || (! empty($root['error_code']) && str_contains((string) $root['error_code'], 'model'));

        $rawWasteType = strtolower((string) ($root['waste_type'] ?? $root['type'] ?? ''));
        $wasteType = match (true) {
            in_array($rawWasteType, ['wet', 'basah', 'organic', 'organik'], true) => 'wet',
            in_array($rawWasteType, ['dry', 'kering', 'anorganic', 'anorganik'], true) => 'dry',
            default => null,
        };

        $rawRecommendation = strtolower((string) ($root['recommendation_type'] ?? $root['recommendation'] ?? ''));
        $recommendation = in_array($rawRecommendation, self::RECOMMENDATION_TYPES, true)
            ? $rawRecommendation
            : null;

        $confidence = $root['confidence'] ?? $root['score'] ?? $root['probability'] ?? null;
        $confidence = is_numeric($confidence) ? (float) $confidence : null;

        if ($confidence !== null && $confidence > 1) {
            $confidence = $confidence / 100;
        }

        return [
            'mode' => in_array($mode, ['simulation', 'production'], true) ? $mode : null,
            'status' => $status !== '' ? $status : null,
            'success' => (bool) ($root['success'] ?? true),
            'model_not_deployed' => $modelNotDeployed,
            'message' => $root['message'] ?? $root['detail'] ?? null,
            'waste_name' => $root['waste_name'] ?? $root['label'] ?? $root['predicted_class'] ?? $root['class'] ?? null,
            'waste_slug' => $root['waste_slug'] ?? $root['predicted_class_slug'] ?? null,
            'waste_category' => $root['waste_category'] ?? $root['category'] ?? null,
            'waste_category_name' => $root['waste_category_name'] ?? null,
            'waste_category_slug' => $root['waste_category_slug'] ?? null,
            'waste_type' => $wasteType,
            'recommendation_type' => $recommendation,
            'confidence' => $confidence,
            'predicted_class' => $root['predicted_class'] ?? null,
            'class_probabilities' => is_array($root['class_probabilities'] ?? null)
                ? $root['class_probabilities']
                : null,
            'destination' => $root['destination'] ?? null,
            'destination_label' => $root['destination_label'] ?? null,
            'destination_description' => $root['destination_description'] ?? null,
            'fuzzy' => is_array($root['fuzzy'] ?? null) ? $root['fuzzy'] : null,
            'processing' => is_array($root['processing'] ?? null) ? $root['processing'] : null,
            'explanation' => $root['explanation'] ?? ($root['processing']['description'] ?? null),
            'raw' => $payload,
        ];
    }
}
