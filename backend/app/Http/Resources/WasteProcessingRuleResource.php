<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WasteProcessingRuleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'waste_type_id' => $this->waste_type_id,
            'processing_method_id' => $this->processing_method_id,
            'suitability' => (float) $this->suitability,
            'instructions' => $this->instructions ?? [],
            'warnings' => $this->warnings ?? [],
            'processing_method' => new ProcessingMethodResource($this->whenLoaded('processingMethod')),
            'waste_type' => new WasteTypeResource($this->whenLoaded('wasteType')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
