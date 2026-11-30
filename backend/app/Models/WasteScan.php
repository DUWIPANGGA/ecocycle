<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteScan extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    public const MODE_SIMULATION = 'simulation';
    public const MODE_PRODUCTION = 'production';

    protected $fillable = [
        'user_id',
        'image_path',
        'waste_type_id',
        'waste_name',
        'waste_category',
        'waste_type',
        'recommendation_type',
        'confidence',
        'analysis_status',
        'analysis_mode',
        'analysis_result',
        'scanned_at',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:4',
            'analysis_result' => 'array',
            'scanned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wasteType(): BelongsTo
    {
        return $this->belongsTo(WasteType::class);
    }

    public function scopeOwnedBy($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }
}
