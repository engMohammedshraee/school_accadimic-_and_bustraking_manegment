<?php

namespace App\DTOs;

class StopDTO
{
    public function __construct(
        public readonly int $schoolId,
        public readonly string $name,
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly ?string $description
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            schoolId: $data['school_id'],
            name: $data['name'],
            latitude: $data['latitude'],
            longitude: $data['longitude'],
            description: $data['description'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'school_id' => $this->schoolId,
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'description' => $this->description,
        ];
    }
}
