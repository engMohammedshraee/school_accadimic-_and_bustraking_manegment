<?php

namespace App\Http\Requests\FeesInvoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFeesInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fee_id' => [
                'required',
                'integer',
                Rule::exists('fees', 'id')
            ],
            
            'amount' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
                'regex:/^\d+(\.\d{1,2})?$/'
            ],
            
            'invoice_date' => [
                'required',
                'date',
                'date_format:Y-m-d'
            ],
            
            'description' => [
                'nullable',
                'string',
                'max:500'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'fee_id.required' => 'نوع الرسوم مطلوب',
            'fee_id.exists' => 'نوع الرسوم غير موجود',
            
            'amount.required' => 'المبلغ مطلوب',
            'amount.min' => 'المبلغ يجب أن يكون أكبر من أو يساوي صفر',
            'amount.regex' => 'صيغة المبلغ غير صحيحة',
            
            'invoice_date.required' => 'تاريخ الفاتورة مطلوب',
            'invoice_date.date' => 'تاريخ الفاتورة غير صحيح'
        ];
    }
}