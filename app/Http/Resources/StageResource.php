<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'notes' => $this->notes,
            'grades_count' => $this->grades_count ?? 0,
            'created_at' => $this->created_at?->format('Y-m-d'),
        ];
    }
}
