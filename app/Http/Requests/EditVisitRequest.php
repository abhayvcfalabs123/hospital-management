<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditVisitRequest extends FormRequest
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
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'doctor_id' => 'required|exists:doctor_info,id',
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required',
            'note' => 'nullable|string|max:500',
            'specialization_id' => 'required|exists:categories,id',
            'visit_type' => 'required',
            // 'cost' => 'required|numeric|min:0',
        ];
    }
    public function messages()
    {
        return [
            'appointment_date.required' => 'La data dell\'appuntamento è obbligatoria.',
            'appointment_date.date' => 'La data dell\'appuntamento non è valida.',

            'appointment_time.required' => 'L\'orario dell\'appuntamento è obbligatorio.',
            'appointment_time.date_format' => 'L\'orario dell\'appuntamento deve essere nel formato HH:MM.',

            'doctor_id.required' => 'Il medico è obbligatorio.',
            'doctor_id.exists' => 'Il medico selezionato non esiste.',

            'customer_id.required' => 'Il paziente è obbligatorio.',
            'customer_id.exists' => 'Il paziente selezionato non esiste.',

            'status.required' => 'Lo stato è obbligatorio.',

            'note.string' => 'La nota deve essere un testo.',
            'note.max' => 'La nota non può superare i 500 caratteri.',

            'specialization_id.required' => 'La specializzazione è obbligatoria.',
            'specialization_id.exists' => 'La specializzazione selezionata non esiste.',

            'visit_type.required' => 'Il tipo di visita è obbligatorio.',

            // 'cost.required' => 'Il costo è obbligatorio.',
            // 'cost.numeric' => 'Il costo deve essere un numero.',
            // 'cost.min' => 'Il costo non può essere negativo.',
        ];
    }
}
