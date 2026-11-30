<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessingGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'processing_method_id',
        'title',
        'description',
        'steps',
        'estimated_duration',
        'safety_notes',
        'image',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'steps' => 'array',
            'safety_notes' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function processingMethod(): BelongsTo
    {
        return $this->belongsTo(ProcessingMethod::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
