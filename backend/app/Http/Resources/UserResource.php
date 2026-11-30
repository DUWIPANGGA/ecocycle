<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'profile_photo_url' => $this->profile_photo
                ? url('/api/v1/auth/profile/photo')
                : null,
            'is_admin' => (bool) $this->is_admin,
            'coins' => (int) ($this->coins ?? 0),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
