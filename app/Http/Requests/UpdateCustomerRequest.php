<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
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
            'first_name'           => ['required', 'string', 'max:255'],
            'last_name'            => ['required', 'string', 'max:255'],
            'phone'                => ['required', 'string', 'max:20'],
            'email'                => ['required', 'email', 'max:255', Rule::unique('customers', 'email_pec')->ignore($this->customer->id)],
            'date_of_birth'        => ['required', 'date_format:d/m/Y'],
            'place_of_birth'       => ['required', 'string', 'max:255'],
            'province_of_birth'    => ['required', 'string', 'max:255'],
            'fiscal_code'          => ['alpha_num', 'size:16'],
            'gender'               => ['required'],
            'postal_code'          => ['required', 'digits:5'],
            'city'                 => ['required', 'string', 'max:100'],
            'province'             => ['required', 'string', 'size:2'],
            // 'country'           => ['required', 'string', 'max:100'],
            'address'              => ['required', 'string', 'max:255'],
        ];
    }
    public function messages()
{
    return [
        'first_name.required' => 'Il nome è obbligatorio.',
        'first_name.string' => 'Il nome deve essere una stringa.',
        'first_name.max' => 'Il nome non può superare i 255 caratteri.',

        'last_name.required' => 'Il cognome è obbligatorio.',
        'last_name.string' => 'Il cognome deve essere una stringa.',
        'last_name.max' => 'Il cognome non può superare i 255 caratteri.',

        'phone.required' => 'Il numero di telefono è obbligatorio.',
        'phone.string' => 'Il numero di telefono deve essere una stringa.',
        'phone.max' => 'Il numero di telefono non può superare i 20 caratteri.',

        'email.required' => "L'indirizzo email è obbligatorio.",
        'email.email' => "L'indirizzo email deve essere valido.",
        'email.max' => "L'indirizzo email non può superare i 255 caratteri.",
        'email.unique' => "L'indirizzo email non è presente nei nostri registri.",

        'date_of_birth.required' => 'La data di nascita è obbligatoria.',
        'date_of_birth.date' => 'La data di nascita deve essere una data valida.',

        'place_of_birth.required' => 'Il luogo di nascita è obbligatorio.',
        'place_of_birth.string' => 'Il luogo di nascita deve essere una stringa.',
        'place_of_birth.max' => 'Il luogo di nascita non può superare i 255 caratteri.',

        'province_of_birth.required' => 'La provincia di nascita è obbligatoria.',
        'province_of_birth.string' => 'La provincia di nascita deve essere una stringa.',
        'province_of_birth.max' => 'La provincia di nascita non può superare i 255 caratteri.',

        'fiscal_code.alpha_num' => 'Il codice fiscale deve contenere solo lettere e numeri.',
        'fiscal_code.size' => 'Il codice fiscale deve contenere 16 caratteri.',

        'gender.required' => 'Il genere è obbligatorio.',

        'postal_code.required' => 'Il CAP è obbligatorio.',
        'postal_code.digits' => 'Il CAP deve contenere 5 cifre.',

        'city.required' => 'La città è obbligatoria.',
        'city.string' => 'La città deve essere una stringa.',
        'city.max' => 'La città non può superare i 100 caratteri.',

        'province.required' => 'La provincia è obbligatoria.',
        'province.string' => 'La provincia deve essere una stringa.',
        'province.size' => 'La provincia deve essere di 2 caratteri.',

        'address.required' => "L'indirizzo è obbligatorio.",
        'address.string' => "L'indirizzo deve essere una stringa.",
        'address.max' => "L'indirizzo non può superare i 255 caratteri.",
    ];
}
}
