<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProcessingMethod extends Model
{
    use HasFactory;

    public const TYPE_FERTILIZER = 'fertilizer';
    public const TYPE_ANIMAL_FEED = 'animal_feed';
    public const TYPE_RECYCLING = 'recycling';
    public const TYPE_OTHER = 'other';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'safety_information',
    ];

    public function rules(): HasMany
    {
        return $this->hasMany(WasteProcessingRule::class);
    }

    public function guides(): HasMany
    {
        return $this->hasMany(ProcessingGuide::class);
    }
}
