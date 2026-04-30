<?php

namespace App\DTOs;

use App\Enums\SchoolStatus;

class SchoolDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
        public readonly ?string $phone,
        public readonly SchoolStatus $status
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
            phone: $data['phone'] ?? null,
            status: SchoolStatus::from($data['status'] ?? 'active')
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'phone' => $this->phone,
            'status' => $this->status->value,
        ];
    }
}
