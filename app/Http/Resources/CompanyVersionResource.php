<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyVersionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'version' => $this->version,
            'name' => $this->data['name'] ?? null,
            'edrpou' => $this->data['edrpou'] ?? null,
            'address' => $this->data['address'] ?? null,
            'created_at' => $this->created_at->toDateTimeString(), // можна форматувати
        ];
    }
}
