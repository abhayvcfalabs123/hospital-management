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
        'appointment_date' => 'required|date_format:d/m/Y',
        'appointment_time' => 'required|date_format:H:i',
        'customer_id' => 'required|exists:customers,id',
        'status' => 'required',
        'note' => 'nullable|string|max:500',
        'visit_type' => 'required',

        // Repeater validations
        'appointment_products' => 'required|array|min:1',
        'appointment_products.*.specialization_id' => 'required|exists:categories,id',
        'appointment_products.*.doctor_id' => 'required|exists:doctor_info,id',
    ];
}

public function messages()
{
    return [
        'appointment_date.required' => 'La data della visita è obbligatoria.',
        'appointment_date.date' => 'La data della visita non è valida.',
        
        'appointment_time.required' => "L'orario della visita è obbligatorio.",
        'appointment_time.date_format' => "L'orario della visita deve essere nel formato HH:MM.",
        
        'customer_id.required' => 'Il paziente è obbligatorio.',
        'customer_id.exists' => 'Il paziente selezionato non è valido.',

        'status.required' => 'Lo stato della visita è obbligatorio.',
        'note.max' => 'La nota non può superare i 500 caratteri.',
        'visit_type.required' => 'Il tipo di visita è obbligatorio.',

        // Repeater field messages
        'appointment_products.required' => 'Almeno una prestazione deve essere aggiunta.',
        'appointment_products.array' => 'Il formato delle prestazioni non è valido.',
        'appointment_products.*.specialization_id.required' => 'La specializzazione è obbligatoria per ogni riga.',
        'appointment_products.*.specialization_id.exists' => 'La specializzazione selezionata non è valida.',
        'appointment_products.*.doctor_id.required' => 'Il dottore è obbligatorio per ogni riga.',
        'appointment_products.*.doctor_id.exists' => 'Il dottore selezionato non è valido.',
    ];
}

}
