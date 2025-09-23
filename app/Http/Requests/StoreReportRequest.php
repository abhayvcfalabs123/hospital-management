<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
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
            'appointment_product_id' => 'required|exists:appointment_products,id',
            'description' => 'nullable|string|max:1000',
            'diagnosis' => 'nullable|string|max:1000',
            'prescriptions_and_therapies' => 'nullable|string|max:1000',
            'report_notes' => 'nullable|string|max:1000',
            'pdf_path' => 'nullable|file|mimes:pdf|max:2048',
            'next_checkup_date' => 'nullable|date_format:d/m/Y',
            'urgent_checkup' => 'nullable|string|max:255',

        ];
    }

    public function messages()
    {
        return [
            'report.visit_id.required' => 'La visita è obbligatoria.',
            'report.visit_id.exists' => 'La visita selezionata non è valida.',

            'report.description.max' => 'La descrizione non può superare i 1000 caratteri.',
            'report.diagnosis.max' => 'La diagnosi non può superare i 1000 caratteri.',
            'report.prescriptions_and_therapies.max' => 'Le prescrizioni non possono superare i 1000 caratteri.',
            'report.report_notes.max' => 'Le note aggiuntive non possono superare i 1000 caratteri.',

            'report.pdf_path.file' => 'Il referto deve essere un file.',
            'report.pdf_path.mimes' => 'Il referto deve essere un file PDF.',
            'report.pdf_path.max' => 'Il file PDF non può superare i 2MB.',

            'report.next_checkup_date.date' => 'La data del prossimo controllo non è valida.',
            'report.urgent_checkup.max' => 'Il campo urgenza non può superare i 255 caratteri.',
        ];
    }
}
