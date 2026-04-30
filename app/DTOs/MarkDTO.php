<?php

namespace App\DTOs;

class MarkDTO
{
    public function __construct(
        public readonly int $schoolId,
        public readonly int $studentId,
        public readonly int $subjectId,
        public readonly int $examId,
        public readonly ?int $tca,
        public readonly ?int $exm,
        public readonly ?string $cumAve
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            schoolId: $data['school_id'],
            studentId: $data['student_id'],
            subjectId: $data['subject_id'],
            examId: $data['exam_id'],
            tca: $data['tca'] ?? null,
            exm: $data['exm'] ?? null,
            cumAve: $data['cum_ave'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'school_id' => $this->schoolId,
            'student_id' => $this->studentId,
            'subject_id' => $this->subjectId,
            'exam_id' => $this->examId,
            'tca' => $this->tca,
            'exm' => $this->exm,
            'cum_ave' => $this->cumAve,
        ];
    }
}
