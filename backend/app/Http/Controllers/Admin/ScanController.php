<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\AnalyzeWasteJob;
use App\Models\WasteScan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScanController extends Controller
{
    public function index(Request $request): View
    {
        $scans = WasteScan::query()
            ->with('user')
            ->when($request->filled('status'), fn ($query) => $query->where('analysis_status', $request->string('status')))
            ->when($request->filled('mode'), fn ($query) => $query->where('analysis_mode', $request->string('mode')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->where(function ($query) use ($term) {
                    $query->whereRaw('LOWER(waste_name) LIKE ?', [$term])
                        ->orWhereHas('user', fn ($user) => $user->whereRaw('LOWER(email) LIKE ?', [$term]));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.scans.index', compact('scans'));
    }

    public function show(WasteScan $scan): View
    {
        $scan->load('user', 'wasteType.category');

        return view('admin.scans.show', compact('scan'));
    }

    public function image(WasteScan $scan): StreamedResponse
    {
        $disk = (string) config('services.ecocycle.scan_disk', 'local');

        abort_unless(Storage::disk($disk)->exists($scan->image_path), 404, 'Gambar scan tidak ditemukan.');

        return Storage::disk($disk)->response($scan->image_path);
    }

    public function retry(WasteScan $scan): RedirectResponse
    {
        if ($scan->analysis_status === WasteScan::STATUS_PROCESSING) {
            return back()->with('error', 'Scan sedang diproses, tunggu hingga selesai.');
        }

        $scan->forceFill([
            'analysis_status' => WasteScan::STATUS_PENDING,
            'analysis_result' => null,
        ])->save();

        AnalyzeWasteJob::dispatch($scan->id);

        return back()->with('success', 'Analisis scan dijadwalkan ulang.');
    }
}
