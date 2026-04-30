<?php

namespace App\DTOs;

use Illuminate\Support\Facades\Hash;

class TeacherDTO
{
    public function __construct(
        public readonly int $school_id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
        public readonly string $specilaiz,
        public readonly ?int $expirt_years,
        public readonly string $degree,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
            school_id: $data['school_id'],
            specilaiz: $data['specilaiz'],
            expirt_years: $data['expirt_years'] ?? null,
            degree: $data['degree'],
        );
    }
    public function userdata()
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make( $this->password),
            'school_id' => $this->school_id,
            'user_type'=>'teacher'


        ];
    }
    public function teacherdata($user_id)
    {
        return [
            'specilaiz' => $this->specilaiz,
            'expirt_years' => $this->expirt_years,
            'degree' => $this->degree,
            'user_id' => $user_id
        ];
    }
}
