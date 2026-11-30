<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteProcessingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'waste_type_id',
        'processing_method_id',
        'suitability',
        'instructions',
        'warnings',
    ];

    protected function casts(): array
    {
        return [
            'suitability' => 'decimal:2',
            'instructions' => 'array',
            'warnings' => 'array',
        ];
    }

    public function wasteType(): BelongsTo
    {
        return $this->belongsTo(WasteType::class);
    }

    public function processingMethod(): BelongsTo
    {
        return $this->belongsTo(ProcessingMethod::class);
    }
}
