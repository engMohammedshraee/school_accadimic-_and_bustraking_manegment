<?php

namespace App\DTOs;

use App\Enums\UserType;

class UserDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $code,
        public readonly ?string $username,
        public readonly UserType $userType,
        public readonly ?string $phone,
        public readonly string $password,
        public readonly int $schoolId
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            code: $data['code'],
            username: $data['username'] ?? null,
            userType: UserType::from($data['user_type']),
            phone: $data['phone'] ?? null,
            password: $data['password'],
            schoolId: $data['school_id']
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'code' => $this->code,
            'username' => $this->username,
            'user_type' => $this->userType->value,
            'phone' => $this->phone,
            'password' => $this->password,
            'school_id' => $this->schoolId,
        ];
    }
}
