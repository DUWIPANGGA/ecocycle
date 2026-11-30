<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProcessingGuideResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'processing_method_id' => $this->processing_method_id,
            'title' => $this->title,
            'description' => $this->description,
            'steps' => $this->steps ?? [],
            'estimated_duration' => $this->estimated_duration,
            'safety_notes' => $this->safety_notes ?? [],
            'image_url' => $this->image ? asset('storage/'.$this->image) : null,
            'is_published' => (bool) $this->is_published,
            'processing_method' => new ProcessingMethodResource($this->whenLoaded('processingMethod')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
