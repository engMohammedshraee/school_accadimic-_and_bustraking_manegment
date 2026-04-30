<?php

namespace App\DTOs;

use Laravel\Pail\File;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StudentStoreRequest;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class StudentData
{
    public function __construct(
        // بيانات الطالب (جدول users)
        public string $name,
        public ?string $email,
        public ?string $username,
        public string $password,
        public string $gender,
        public ?string $birthdate = null,
        public ?string $phone = null,
        public ?string $photo = null,
        public ?int $blood_id = null,


        // public string $parentGender,
        public string $relationType,
        public ?string $parentPhone = null,
        // public ?UploadedFile $parentPhoto = null,

        // البيانات الجغرافية المشتركة
        public ?string $country = null,
        public ?string $state = null,
        public ?string $city = null,


        public ?string $address = null,


        // البيانات الأكاديمية للطالب
        public int $schoolId,
        public int $stageId,
        public int $gradeId,
        public ?int $sectionId,
        public ?int $busId = null,
        public string $year_admitted,

        // أولياء أمور إضافيين
        // public array $additionalParentIds = []
    ) {}

    public static function fromRequest(array $data)
    {
        return new self(
            name: $data['name'],
            email: $data['email'] ?? null,
            username: $data['username'] ?? null,
            password: $data['password'],
            gender: $data['gender'],
            birthdate: $data['birthdate'] ?? null,
            phone: $data['phone'] ?? null,
            photo: $data['photo'] ?? null,
            blood_id: $data['blood_id'] ?? null,
            // parentGender: $data['parent_gender'],
            // relationType: $data['relation_type'],
            country: $data['country'] ?? null,
            state: $data['state'] ?? null,
            city: $data['city'] ?? null,
            // address: $data['address'] ?? null,
            schoolId: $data['school_id'],
            stageId: $data['stage_id'],
            gradeId: $data['grade_id'],
            sectionId: $data['section_id'],
            busId: $data['bus_id'] ?? null,
            year_admitted: $data['year_admitted']
            // additionalParentIds: $data['additional_parent_ids'] ?? []
        );
    }

    public function getStudentUserData(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'username' => $this->username,
            'password' => Hash::make($this->password),
            'gender' => $this->gender,
            'birthdate' => $this->birthdate,
            'phone' => $this->phone,
            'photo' => $this->photo,
            'blood_id' => $this->blood_id,
            'country' => $this->country,
            'state' => $this->state,
            'city' => $this->city,
            'address' => $this->address,
            'user_type' => 'student',
            'school_id' => Auth::user()->school_id
        ];
    }




    public function getStudentRecordData(int $userId): array
    {
        return [
            'user_id' => $userId,
            'school_id' => $this->schoolId,
            'stage_id' => $this->stageId,
            'year_admitted' => $this->year_admitted,
            'grade_id' => $this->gradeId,
            'section_id' => $this->sectionId,
            'bus_id' => $this->busId,
        ];
    }
}
