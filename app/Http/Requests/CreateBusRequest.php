<?php

namespace App\Http\Requests\Bus;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\BusStatus;

class CreateBusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'school_id' => 'required|exists:schools,id',
            'user_id' => 'required|exists:users,id',
            'plate_number' => 'required|string|max:50|unique:buses,plate_number',
            'capacity' => 'required|integer|min:1|max:100',
            'status' => 'sometimes|in:' . implode(',', BusStatus::getValues())
        ];
    }
}
