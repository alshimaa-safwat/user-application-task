<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'phone' => [
                'required',
                'regex:/^\+[1-9]\d{1,14}$/', 
            ],
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'country' => 'required|string|max:100',
            'comments' => 'nullable|string|max:500',
            'files' => 'required|array|min:1',
            'files.*' => 'file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.regex' => 'رقم الهاتف يجب أن يكون بصيغة دولية، مثل +201001234567',
            'date_of_birth.required' => 'تاريخ الميلاد مطلوب',
            'gender.required' => 'النوع مطلوب',
            'country.required' => 'الدولة مطلوبة',
            'files.required' => 'يجب إرفاق ملف واحد على الأقل',
        ];
    }
}
