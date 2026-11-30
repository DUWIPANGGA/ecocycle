<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class WasteScanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $result = $this->analysis_result ?? [];

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'image_url' => $this->image_path ? url('/api/v1/scans/'.$this->id.'/image') : null,
            'waste_type_id' => $this->waste_type_id,
            'waste_name' => $this->waste_name,
            'waste_category' => $this->waste_category,
            'waste_type' => $this->waste_type,
            'recommendation_type' => $this->recommendation_type,
            'confidence' => $this->confidence !== null ? (float) $this->confidence : null,
            'predicted_class' => $result['predicted_class'] ?? null,
            'class_probabilities' => $result['class_probabilities'] ?? null,
            'destination' => $result['destination'] ?? null,
            'destination_label' => $result['destination_label'] ?? null,
            'destination_description' => $result['destination_description'] ?? null,
            'fuzzy' => $result['fuzzy'] ?? null,
            'processing' => $result['processing'] ?? null,
            'analysis_status' => $this->analysis_status,
            'analysis_mode' => $this->analysis_mode,
            'analysis_result' => $this->analysis_result,
            'is_simulated' => $this->analysis_mode === 'simulation',
            'scanned_at' => $this->scanned_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
