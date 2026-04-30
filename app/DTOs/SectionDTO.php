<?php

namespace App\DTOs;

use App\Http\Requests\SectionRequest;

class SectionDTO
{
    public function __construct(
        public string $name,
        public int $school_id,
        public int $grade_id,
        public ?int $supervisor_id = null, // تصحيح: جعله nullable
    ) {}

    public static function fromRequest(SectionRequest $request, int $school_id): self
    {
        $data = $request->validated();

        // تحسين معالجة supervisor_id
        $supervisorId = $data['supervisor_id'] ?? null;
        if ($supervisorId === '' || $supervisorId === null) {
            $supervisorId = null;
        } else {
            $supervisorId = (int) $supervisorId;
        }

        return new self(
            name: $data['name'],
            school_id: $school_id,
            grade_id: (int) $data['grade_id'],
            supervisor_id: $supervisorId,
        );
    }

    public function toArray(): array
    {
        return [
            'name'          => $this->name,
            'school_id'     => $this->school_id,
            'grade_id'      => $this->grade_id,
            'supervisor_id' => $this->supervisor_id,
        ];
    }
}
