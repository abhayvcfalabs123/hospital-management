<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExamRequest extends FormRequest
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
    public function rules()
    {
        return [
            'customer_id' => 'required|exists:customers,id', 
            'requesting_doctor_id' => 'required|exists:doctor_info,id', 
            'exam_category_id' => 'required|exists:exam_categories,id', 
            'exam_type' => 'required|array',
            'exam_type.*' => 'exists:exam_types,id',
            'requested_date' => 'required|date|before_or_equal:scheduled_date', 
            'scheduled_date' => 'required|date|after_or_equal:requested_date', 
            'priority' => 'required', 
            'note' => 'nullable|string|max:255', 
            'instructions' => 'nullable|string|max:255',
            'status'=>"required"
        ];
    }
    public function messages()
    {
        return [
            'customer_id.required' => 'Customer ID is required.',
            'customer_id.exists' => 'The selected customer does not exist.',
            'doctor_id.required' => 'Doctor ID is required.',
            'doctor_id.exists' => 'The selected doctor does not exist.',
            'exam_category_id.required' => 'Exam category ID is required.',
            'exam_category_id.exists' => 'The selected exam category does not exist.',
            'exam_type.required' => 'At least one exam type must be selected.',
            'exam_type.array' => 'Exam types must be an array.',
            'exam_type.*.exists' => 'One or more selected exam types do not exist.',
            'requested_date.required' => 'Requested date is required.',
            'requested_date.date' => 'Requested date must be a valid date.',
            'requested_date.before_or_equal' => 'Requested date must be before or equal to the scheduled date.',
            'scheduled_date.required' => 'Scheduled date is required.',
            'scheduled_date.date' => 'Scheduled date must be a valid date.',
            'scheduled_date.after_or_equal' => 'Scheduled date must be after or equal to the requested date.',
            'priority.required' => 'Priority is required.',
            'priority.in' => 'Priority must be either "normale" or "alta".',
            'note.string' => 'Note must be a string.',
            'note.max' => 'Note can be at most 255 characters.',
            'instructions.string' => 'Instructions must be a string.',
            'instructions.max' => 'Instructions can be at most 255 characters.',
        ];
    }
}
