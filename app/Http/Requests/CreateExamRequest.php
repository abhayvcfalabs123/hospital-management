<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateExamRequest extends FormRequest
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
            'patient_type' => 'required|in:new,existing',
            // 'doctor_id' => 'required|exists:doctor_info,id',
            // 'exam_category_id' => 'required|exists:exam_categories,id',
            'exams' => 'required|array',
            // 'exam_types.*' => 'required|exists:exam_types,id',
            'requested_date' => 'required|date_format:d/m/Y',
            // 'scheduled_date' => 'required|date|after_or_equal:requested_date',
            // 'priority' => 'required',
            'note' => 'nullable|string|max:255',
            'instructions' => 'nullable|string|max:255',
            // 'status'=>"required"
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
            $rules['customer_id'] = 'required|exists:customers,id';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'patient_type.required' => 'Il tipo di paziente è obbligatorio.',
            'patient_type.in' => 'Il tipo di paziente selezionato non è valido.',

            // 'doctor_id.required' => 'Il medico è obbligatorio.',
            // 'doctor_id.exists' => 'Il medico selezionato non esiste.',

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

            'note.max' => 'La nota non può superare i 255 caratteri.',
            'instructions.max' => 'Le istruzioni non possono superare i 255 caratteri.',

            'new_patient_name.required' => 'Il nome del nuovo paziente è obbligatorio.',
            'new_patient_surname.required' => 'Il cognome del nuovo paziente è obbligatorio.',
            'new_patient_phone.required' => 'Il numero di telefono è obbligatorio.',
            'new_patient_email.required' => 'L\'email è obbligatoria.',
            'new_patient_email.email' => 'Il formato dell\'email non è valido.',
            'new_patient_email.unique' => 'Questa email è già stata registrata.',
            'new_patient_date_of_birth.required' => 'La data di nascita è obbligatoria.',
            'new_patient_date_of_birth.date' => 'La data di nascita non è valida.',
            'new_patient_place_of_birth.required' => 'Il luogo di nascita è obbligatorio.',
            'new_patient_tax_code.required' => 'Il codice fiscale è obbligatorio.',
'new_patient_tax_code.string'   => 'Il codice fiscale deve essere una stringa valida.',
'new_patient_tax_code.size'     => 'Il codice fiscale deve contenere esattamente 16 caratteri.',

            'new_patient_gender.required' => 'Il genere è obbligatorio.',
            'new_patient_postal_code.required' => 'Il CAP è obbligatorio.',
            'new_patient_postal_code.required' => 'Il CAP è obbligatorio.',
            'new_patient_postal_code.digits'   => 'Il CAP deve contenere esattamente 5 cifre numeriche.',
            'new_patient_city.required' => 'La città è obbligatoria.',
            // 'new_patient_province.required' => 'La provincia è obbligatoria.',
            // 'new_patient_province.string' => 'La provincia deve essere una stringa.',
            // 'new_patient_province.size' => 'La provincia deve essere composta esattamente da 2 caratteri.',
          'new_patient_country.required' => 'Il campo paese è obbligatorio.',
'new_patient_country.string'   => 'Il campo paese deve essere una stringa.',
'new_patient_country.size'     => 'Il campo paese deve contenere esattamente 2 caratteri.',


            'new_patient_address.required' => 'L\'indirizzo è obbligatorio.',

            'customer_id.required' => 'Il paziente esistente è obbligatorio.',
            'customer_id.exists' => 'Il paziente selezionato non esiste.',
        ];
    }
}
