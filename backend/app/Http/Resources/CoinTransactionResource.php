<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CoinTransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => (int) $this->amount,
            'type' => $this->type,
            'description' => $this->description,
            'balance_after' => (int) $this->balance_after,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
