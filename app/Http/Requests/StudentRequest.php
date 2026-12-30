<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'registration_number' => ['required', 'digits:8', Rule::unique('students')->ignore($this->route('student'))],
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'gender' => 'required|in:m,f',
            'birth_date' => 'required|date_format:Y-m-d|before:today|after_or_equal:1920-01-01',
            'circle_id' => 'required|exists:circles,id',
            'level_id' => 'required|exists:levels,id',
            'hizb' => 'required|integer|between:0,'.Student::MAX_HIZB,
            'guardian_phone' => 'nullable|string|max:30',
        ];
    }
}
