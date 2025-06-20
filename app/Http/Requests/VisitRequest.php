<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
     public function rules(): array
    {
        $rules = [
            'patient_type'       => 'required|in:new,existing',
            'doctor_id'          => 'required|exists:doctor_info,id',
            'specialization_id'  => 'required|exists:categories,id',
            'visit_type'         => 'required',
            'cost' => 'required|numeric|min:0',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i'
        ];

        if ($this->input('patient_type') === 'new') {
            $rules = array_merge($rules, [
                'new_patient_name'           => 'required|string|max:255',
                'new_patient_surname'        => 'required|string|max:255',
                'new_patient_phone'          => 'required|string|max:20',
                'new_patient_email'          => 'required|email|max:255|unique:customers,email',
                'new_patient_date_of_birth'  => 'required|date',
                'new_patient_place_of_birth' => 'required|string|max:255',
                'new_patient_tax_code'       => 'nullable|string|max:50',
                'new_patient_gender'         => 'required',
                'new_patient_postal_code'    => 'required|string|max:10',
                'new_patient_city'           => 'required|string|max:100',
                'new_patient_province'       => 'required|string|max:100',
                'new_patient_country'        => 'required|string|max:100',
                'new_patient_address'        => 'required|string|max:255',
            ]);
        } else {
            $rules['patient_id'] = 'required|exists:customers,id';
        }

        return $rules;
    }

}
