<?php

namespace App\DTOs;

class SubjectDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly int $weekly_hours,
        public readonly string $status,
        public readonly int $school_id, // لو المواد مربوطة بالمدرسة
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            weekly_hours: (int)($data['weekly_hours'] ?? 0),
            status: $data['status'] ?? 'active',
            school_id: (int)$data['school_id'],
        );
    }

    public function toArray(): array
    {
        return [
            'name'         => $this->name,
            'description'  => $this->description,
            'weekly_hours' => $this->weekly_hours,
            'status'       => $this->status,
            'school_id'    => $this->school_id,
        ];
    }
}
