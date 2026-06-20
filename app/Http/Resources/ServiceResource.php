<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name_ar,
            'description' => $this->description,
            'price'       => (float) $this->price,
            'category'    => [
                'id'   => $this->category?->id,
                'name' => $this->category?->name_ar,
            ],
            'district'    => [
                'id'   => $this->district?->id,
                'name' => $this->district?->name_ar,
            ],
            'created_at'  => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
