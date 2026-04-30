<?php

namespace App\DTOs;

class GradeDTO
{
    public function __construct(
        public readonly string $name,
        public readonly int $stage_id,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            stage_id: (int) $data['stage_id'],
        );
    }

    public function toArray(): array
    {
        return [
            'name'     => $this->name,
            'stage_id' => $this->stage_id,
        ];
    }
}
