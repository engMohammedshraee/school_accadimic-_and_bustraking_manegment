<?php

namespace App\DTOs;

class ExamDTO
{
    public function __construct(
        public readonly int $schoolId,
        public readonly string $name,
        public readonly int $term,
        public readonly string $year
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            schoolId: $data['school_id'],
            name: $data['name'],
            term: $data['term'],
            year: $data['year']
        );
    }

    public function toArray(): array
    {
        return [
            'school_id' => $this->schoolId,
            'name' => $this->name,
            'term' => $this->term,
            'year' => $this->year,
        ];
    }
}
