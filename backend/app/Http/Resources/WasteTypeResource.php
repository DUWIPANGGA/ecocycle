<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WasteTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'waste_category_id' => $this->waste_category_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => new WasteCategoryResource($this->whenLoaded('category')),
            'processing_rules' => WasteProcessingRuleResource::collection($this->whenLoaded('processingRules')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
