<?php

namespace App\DTOs;

use App\Traits\UserFileTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;

class BusDTO
{
    use UserFileTrait;
    
    public function __construct(
        public int $schoolId,
        public string $plateNumber,
        public int $capacity,
        public int $busAdmin_id,
        public string $name,
        public string $email,
        public string $password,
        public string $phone,
        public ?UploadedFile $photo = null,
        // الوثائق الأربعة
        public ?UploadedFile $license_file = null,
        public ?UploadedFile $guarantee_file = null,
        public ?UploadedFile $criminal_record_file = null,
        public ?UploadedFile $contract_file = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            schoolId: Auth::user()->school_id,
            plateNumber: $data['plate_number'],
            capacity: $data['capacity'],
            busAdmin_id: $data['busAdmin_id'],
            name: $data['name'],
            email: $data['email'],
            phone: $data['phone'],
            password: $data['password'],
            photo: $data['photo'] ?? null,
            license_file: $data['license_file'] ?? null,
            guarantee_file: $data['guarantee_file'] ?? null,
            criminal_record_file: $data['criminal_record_file'] ?? null,
            contract_file: $data['contract_file'] ?? null,
        );
    }

    // رفع الصورة الشخصية وتخزينها
    public function uploadPhoto(): ?string
    {
        if ($this->photo) {
            return $this->uploadFileDirect(
                $this->photo, 
                'users/photos', 
                time() . '_' . uniqid() . '_photo_' . $this->photo->getClientOriginalName()
            );
        }
        return null;
    }
    
    // رفع جميع الوثائق وتخزينها (مع حفظ البيانات المطلوبة للجدول)
    public function uploadDocuments(): array
    {
        $uploadedDocs = [];
        
        if ($this->license_file) {
            $uploadedDocs['license'] = [
                'path' => $this->uploadFileDirect(
                    $this->license_file, 
                    'users/documents',
                    time() . '_' . uniqid() . '_license_' . $this->license_file->getClientOriginalName()
                ),
                'original_name' => $this->license_file->getClientOriginalName()
            ];
        }
        
        if ($this->guarantee_file) {
            $uploadedDocs['guarantee'] = [
                'path' => $this->uploadFileDirect(
                    $this->guarantee_file, 
                    'users/documents',
                    time() . '_' . uniqid() . '_guarantee_' . $this->guarantee_file->getClientOriginalName()
                ),
                'original_name' => $this->guarantee_file->getClientOriginalName()
            ];
        }
        
        if ($this->criminal_record_file) {
            $uploadedDocs['criminal_record'] = [
                'path' => $this->uploadFileDirect(
                    $this->criminal_record_file, 
                    'users/documents',
                    time() . '_' . uniqid() . '_criminal_' . $this->criminal_record_file->getClientOriginalName()
                ),
                'original_name' => $this->criminal_record_file->getClientOriginalName()
            ];
        }
        
        if ($this->contract_file) {
            $uploadedDocs['contract'] = [
                'path' => $this->uploadFileDirect(
                    $this->contract_file, 
                    'users/documents',
                    time() . '_' . uniqid() . '_contract_' . $this->contract_file->getClientOriginalName()
                ),
                'original_name' => $this->contract_file->getClientOriginalName()
            ];
        }
        
        return $uploadedDocs;
    }
    
    public function driverdata(): array
    {
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
            'school_id' => $this->schoolId,
            'user_type' => 'driver',
        ];
        
        // إضافة مسار الصورة الشخصية إذا وجدت
        $photoPath = $this->uploadPhoto();
        if ($photoPath) {
            $data['photo'] = $photoPath;
        }
        
        return $data;
    }
    
    public function Busdata($userid): array
    {
        return [
            'school_id' => $this->schoolId,
            'plate_number' => $this->plateNumber,
            'capacity' => $this->capacity,
            'busAdmin_id' => $this->busAdmin_id,
            'driver_id' => $userid
        ];
    }
}