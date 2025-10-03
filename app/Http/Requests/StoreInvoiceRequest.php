<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
        $rules = [
            'document_type'              => 'required', 
            'document_create_date'      => 'required|date_format:d/m/Y',
            'document_number'           => 'required|string|max:50',
            'customer_id'               => 'required|integer|exists:customers,id',
    
            'services'                          => 'required|array|min:1',

'services.*.price'                  => 'required|numeric|min:0',
'services.*.vat_id'                => 'required|integer|exists:vats,id',

    
            'payment_mode'      => 'required|integer',
            'payment_date'      => 'required|date_format:d/m/Y',
            'account_type_id'   => 'required|integer',
            'is_stamp'          => 'nullable|in:on',
            'has_insurance'     => 'nullable|in:1', // always define it here
           

        ];
        if ($this->input('invoice_type') && $this->input('invoice_type') != 'exam') {
         $rules['services.*.specialization' ]        = 'required|integer|exists:categories,id';
         $rules['services.*.doctor'  ]               = 'required|integer|exists:doctor_info,id';
        } 
    
        if ( $this->input('has_insurance') &&  $this->input('has_insurance') == 1) {
            $rules['insurance_id']       = 'required|integer';
            $rules['insurance_number']   = 'required|string|max:50';
            $rules['deductible_amount']  = 'required|numeric|min:0';
        } else {
            $rules['insurance_id']       = 'nullable';
            $rules['insurance_number']   = 'nullable';
            $rules['deductible_amount']  = 'nullable';
        }
        // if (request()->input('total_amount') && (float) request()->input('total_amount') > 77.47) {
        //     $rules['stamp_number'] = 'required|string|size:14';
        // } else {
           
        // }
        $rules['stamp_number'] = 'nullable|string|size:14';
        
    
        return $rules;
    }
    
public function messages()
{
    return [
        'document_type.required' => 'Il campo tipo è obbligatorio.',
        'document_type.in' => 'Il tipo selezionato non è valido.',

        'document_create_date.required' => 'La data è obbligatoria.',
        'document_create_date.date' => 'Inserisci una data valida.',

        'document_number.required' => 'Il numero del documento è obbligatorio.',
        'document_number.max' => 'Il numero del documento non può superare i 50 caratteri.',

        'fiscal_code.size' => 'Il codice fiscale deve essere lungo 16 caratteri.',
        'fiscal_code.same' => 'Il codice fiscale non corrisponde.',
        'fiscal_code_hidden.required' => 'Il campo codice fiscale nascosto è obbligatorio.',

        'customer_id.required' => 'Il cliente è obbligatorio.',
        'customer_id.exists' => 'Cliente non valido.',

        'services.required' => 'Almeno una prestazione è richiesta.',

'services.*.specialization.required' => 'La specializzazione è obbligatoria.',
'services.*.specialization.exists'   => 'Specializzazione non valida.',

'services.*.doctor.required' => 'Il medico è obbligatorio.',
'services.*.doctor.exists'   => 'Medico non valido.',

'services.*.price.required' => 'Il prezzo è obbligatorio.',
'services.*.price.numeric'  => 'Il prezzo deve essere un numero.',
'services.*.price.min'      => 'Il prezzo deve essere maggiore o uguale a zero.',

'services.*.vat_id.required' => 'L\'IVA è obbligatoria.',
'services.*.vat_id.exists'   => 'Valore IVA non valido.',


        'payment_mode.required' => 'Il metodo di pagamento è obbligatorio.',
        'payment_mode.exists' => 'Metodo di pagamento non valido.',
        'payment_date.required' => 'La data di pagamento è obbligatoria.',
        'payment_date.date' => 'Inserisci una data di pagamento valida.',
        'account_type_id.required' => 'Il conto è obbligatorio.',
        'account_type_id.exists' => 'Conto selezionato non valido.',

        'insurance_id.required' => 'La compagnia assicurativa è obbligatoria se l\'assicurazione è selezionata.',
        'insurance_id.exists' => 'Compagnia assicurativa non valida.',
        'insurance_number.required' => 'Il assicurativo è obbligatorio se l\'assicurazione è selezionata.',
        'insurance_number.max' => 'Il assicurativo non può superare i 50 caratteri.',
        'deductible_amount.required' => 'La franchigia è obbligatoria se l\'assicurazione è selezionata.',
        'deductible_amount.numeric' => 'La franchigia deve essmero.',
        'stamp_number.required' => 'Il numero del bollo è obbligatorio se l\'importo totale supera €77,47.',
        'stamp_number.size'     => 'Il numero del bollo deve contenere esattamente 14 caratteri.',
        'stamp_number.string'   => 'Il numero del bollo deve essere una stringa valida.',

    ];
}

}
