<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'registration_number'=> $this->registration_number,
            'is_registered'      => (bool) $this->is_registered,
            'parts_count'        => $this->when(isset($this->parts_count), (int) $this->parts_count),
        ];
    }
}
