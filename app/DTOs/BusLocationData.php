<?php

namespace App\DTOs;

use App\Http\Requests\BusLocationRequest;

class BusLocationData
{
    public function __construct(
        public int $busId,
        public float $latitude,
        public float $longitude
    ) {}

    public static function fromRequest(BusLocationRequest $request): self
    {
        return new self(
            busId: $request->input('bus_id'),
            latitude: $request->input('latitude'),
            longitude: $request->input('longitude')
        );
    }

    public function toArray(): array
    {
        return [
            'bus_id' => $this->busId,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude
        ];
    }
}
