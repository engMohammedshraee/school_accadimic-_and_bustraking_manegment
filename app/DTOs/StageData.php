<?php

namespace App\DTOs;

use Illuminate\Support\Facades\Auth;

class StageData
{
    public function __construct(
        public readonly int $schoolId,
        public readonly ?string $name,
        public readonly ?string $code = null,
        public readonly ?string $notes = null,
        public readonly ?int $id = null
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            schoolId: Auth::user()->school_id,
            name:$request->input('name'),

            code: $request->input('code'),
            notes: $request->input('notes'),
            // id: $request->input('id')
        );
    }

    public function toArray(): array
    {
        return [
            'school_id' => $this->schoolId,
            'name' => $this->name,
            'code' => $this->code,
            'notes' => $this->notes
        ];
    }
}
