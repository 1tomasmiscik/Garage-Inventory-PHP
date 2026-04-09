<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'serialnumber'  => $this->serialnumber,
            'car_id'        => $this->car_id,
            'car' => $this->whenLoaded('car', function () {
                return [
                    'id'                 => $this->car->id,
                    'name'               => $this->car->name,
                    'registration_number'=> $this->car->registration_number,
                ];
            }),
        ];
    }
}
