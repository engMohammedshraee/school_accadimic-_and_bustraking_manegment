<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($teacher): array
    {
            return [
            'id' => $this->id,

            // بيانات المستخدم
            'name' => $this->user?->name,
            'photo' => $this->user?->photo,
            'phone'=>$this->user->phone,
            'expirt_years'=>$this->expirt_years,

            // بيانات المعلم
            'specilaiz' => $this->specilaiz,
            'degree' => $this->degree,
            // 'salary' => $this->salary,

            // المستندات
            'documents' => $this->user->documents
        ];
        
    }
}
