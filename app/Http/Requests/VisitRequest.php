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
            // 'doctor_id'          => 'required|exists:doctor_info,id',
            // 'specialization_id'  => 'required|exists:categories,id',
            'visit_type'         => 'required',
            'appointment_date'   => 'required|date_format:d/m/Y',
            'appointment_time'   => 'required|date_format:H:i',
            'note'               => 'nullable|string|max:500',
    
            'appointment_products'                            => 'nullable|array',
            'appointment_products.*.specialization_id'        => 'required|exists:categories,id',
            'appointment_products.*.doctor_id'                => 'required|exists:doctor_info,id',
        ];
    
        if ($this->input('patient_type') === 'new') {
            $rules = array_merge($rules, [
                'new_patient_name'           => 'required|string|max:255',
                'new_patient_surname'        => 'required|string|max:255',
                'new_patient_phone'          => 'required|string|max:20',
                'new_patient_email'          => 'required|email|max:255|unique:customers,email_pec',
                'new_patient_date_of_birth'  => 'required|date_format:d/m/Y',
                'new_patient_place_of_birth' => 'required|string|max:255',
                'new_patient_tax_code'       => 'nullable|string|size:16',
                'new_patient_gender'         => 'required',
                'new_patient_postal_code'    => 'required|digits:5',
                'new_patient_city'           => 'required|string|max:100',
                // 'new_patient_province'       => 'required|string|size:2',
                'new_patient_country'        => 'required|string|size:2',
                'new_patient_address'        => 'required|string|max:255',
            ]);
        } else {
            $rules['patient_id'] = 'required|exists:customers,id';
        }
    
        return $rules;
    }
    

    public function messages()
    {
        return [
            // General fields
            'patient_type.required' => 'Il tipo di paziente è obbligatorio.',
            'patient_type.in' => 'Il tipo di paziente selezionato non è valido.',
        
            'doctor_id.required' => 'Il medico è obbligatorio.',
            'doctor_id.exists' => 'Il medico selezionato non esiste.',
        
            'specialization_id.required' => 'La specializzazione è obbligatoria.',
            'specialization_id.exists' => 'La specializzazione selezionata non è valida.',
        
            'visit_type.required' => 'Il tipo di visita è obbligatorio.',
        
            // 'cost.required' => 'Il costo è obbligatorio.',
            // 'cost.numeric' => 'Il costo deve essere un numero.',
            // 'cost.min' => 'Il costo non può essere negativo.',
        
            'appointment_date.required' => 'La data dell\'appuntamento è obbligatoria.',
            'appointment_date.date' => 'La data dell\'appuntamento non è valida.',
        
            'appointment_time.required' => 'L\'orario dell\'appuntamento è obbligatorio.',
            'appointment_time.date_format' => 'L\'orario dell\'appuntamento deve essere nel formato HH:MM.',
        
            // New patient
            'new_patient_name.required' => 'Il nome del nuovo paziente è obbligatorio.',
            'new_patient_name.string' => 'Il nome del nuovo paziente deve essere una stringa.',
            'new_patient_name.max' => 'Il nome del nuovo paziente non può superare i 255 caratteri.',
        
            'new_patient_surname.required' => 'Il cognome del nuovo paziente è obbligatorio.',
            'new_patient_surname.string' => 'Il cognome del nuovo paziente deve essere una stringa.',
            'new_patient_surname.max' => 'Il cognome del nuovo paziente non può superare i 255 caratteri.',
        
            'new_patient_phone.required' => 'Il numero di telefono è obbligatorio.',
            'new_patient_phone.string' => 'Il numero di telefono deve essere una stringa.',
            'new_patient_phone.max' => 'Il numero di telefono non può superare i 20 caratteri.',
        
            'new_patient_email.required' => 'L\'email è obbligatoria.',
            'new_patient_email.email' => 'Il formato dell\'email non è valido.',
            'new_patient_email.max' => 'L\'email non può superare i 255 caratteri.',
            'new_patient_email.unique' => 'Questa email è già registrata.',
        
            'new_patient_date_of_birth.required' => 'La data di nascita è obbligatoria.',
            'new_patient_date_of_birth.date' => 'La data di nascita non è valida.',
        
            'new_patient_place_of_birth.required' => 'Il luogo di nascita è obbligatorio.',
            'new_patient_place_of_birth.string' => 'Il luogo di nascita deve essere una stringa.',
            'new_patient_place_of_birth.max' => 'Il luogo di nascita non può superare i 255 caratteri.',

            'new_patient_tax_code.required' => 'Il codice fiscale è obbligatorio.',
            'new_patient_tax_code.string' => 'Il codice fiscale deve essere una stringa.',
            'new_patient_tax_code.size' => 'Il codice fiscale italiano deve contenere esattamente 16 caratteri.',

        
            'new_patient_gender.required' => 'Il genere è obbligatorio.',
        
            'new_patient_postal_code.required' => 'Il CAP è obbligatorio.',
           'new_patient_postal_code.digits'   => 'Il CAP deve contenere esattamente 5 cifre numeriche.',

        
            'new_patient_city.required' => 'La città è obbligatoria.',
            'new_patient_city.string' => 'La città deve essere una stringa.',
            'new_patient_city.max' => 'La città non può superare i 100 caratteri.',
        
            // 'new_patient_province.required' => 'La provincia è obbligatoria.',
            // 'new_patient_province.string' => 'La provincia deve essere una stringa.',
            // 'new_patient_province.size' => 'La provincia deve essere composta esattamente da 2 caratteri.',
        
            'new_patient_country.required' => 'Il paese è obbligatorio.',
            'new_patient_country.string' => 'Il paese deve essere una stringa.',
            // 'new_patient_country.max' => 'Il paese non può superare i 100 caratteri.',
            'new_patient_country.size'     => 'Il campo paese deve contenere esattamente 2 caratteri.',
        
            'new_patient_address.required' => 'L\'indirizzo è obbligatorio.',
            'new_patient_address.string' => 'L\'indirizzo deve essere una stringa.',
            'new_patient_address.max' => 'L\'indirizzo non può superare i 255 caratteri.',
        
            // Existing patient
            'patient_id.required' => 'Il paziente è obbligatorio.',
            'patient_id.exists' => 'Il paziente selezionato non esiste.',
            'note.string' => 'Le note devono essere un testo.',
'note.max' => 'Le note non possono superare i 500 caratteri.',
'appointment_products.*.specialization_id.required' => 'La specializzazione è obbligatoria.',
'appointment_products.*.specialization_id.exists'   => 'La specializzazione selezionata non è valida.',
'appointment_products.*.doctor_id.required'         => 'Il dottore è obbligatorio.',
'appointment_products.*.doctor_id.exists'           => 'Il dottore selezionato non è valido.',
        ];
        
    }
}
