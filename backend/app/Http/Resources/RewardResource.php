<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RewardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $balance = (int) ($request->user()?->coins ?? 0);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'cost' => (int) $this->cost,
            'stock' => $this->stock,
            'icon' => $this->icon,
            'is_active' => (bool) $this->is_active,
            'is_available' => $this->isAvailable(),
            'can_afford' => $balance >= (int) $this->cost,
        ];
    }
}
