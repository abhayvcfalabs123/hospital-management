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
            // 'requesting_doctor_id' => 'required|exists:doctor_info,id',
            // 'exam_category_id' => 'required|exists:exam_categories,id',
            'exam_types' => 'required|array',
            'exam_types.*' => 'exists:exam_types,id',
            'requested_date' => 'required|date_format:d/m/Y',
            // 'scheduled_date' => 'required|date|after_or_equal:requested_date',
            // 'priority' => 'required',
            'note' => 'nullable|string|max:255',
            'instructions' => 'nullable|string|max:255',
            'status' => "required"
        ];
    }
    public function messages()
    {
        return [
            'customer_id.required' => 'Il paziente è obbligatorio.',
            'customer_id.exists' => 'Il paziente selezionato non esiste.',

            // 'requesting_doctor_id.required' => 'Il medico richiedente è obbligatorio.',
            // 'requesting_doctor_id.exists' => 'Il medico richiedente selezionato non esiste.',

            'exam_category_id.required' => 'La categoria dell\'esame è obbligatoria.',
            'exam_category_id.exists' => 'La categoria dell\'esame selezionata non è valida.',

            'exam_types.required' => 'Il tipo di esame è obbligatorio.',
            'exam_types.array' => 'Il tipo di esame deve essere un array.',
            'exam_types.*.exists' => 'Uno o più tipi di esame selezionati non sono validi.',

            'requested_date.required' => 'La data richiesta è obbligatoria.',
            'requested_date.date' => 'La data richiesta non è valida.',
            'requested_date.before_or_equal' => 'La data richiesta deve essere precedente o uguale alla data programmata.',

            // 'scheduled_date.required' => 'La data programmata è obbligatoria.',
            // 'scheduled_date.date' => 'La data programmata non è valida.',
            // 'scheduled_date.after_or_equal' => 'La data programmata deve essere uguale o successiva alla data richiesta.',

            // 'priority.required' => 'La priorità è obbligatoria.',

            'note.string' => 'La nota deve essere un testo.',
            'note.max' => 'La nota non può superare i 255 caratteri.',

            'instructions.string' => 'Le istruzioni devono essere un testo.',
            'instructions.max' => 'Le istruzioni non possono superare i 255 caratteri.',

            'status.required' => 'Lo stato è obbligatorio.',
        ];
    }
}
