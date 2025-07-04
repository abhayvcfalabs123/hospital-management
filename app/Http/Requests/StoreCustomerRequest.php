<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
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
                'first_name'           => 'required|string|max:255',
                'last_name'        => 'required|string|max:255',
                'phone'          => 'required|string|max:20',
                'email'          => 'required|email|max:255|unique:customers,email_pec',
                'date_of_birth'  => 'required|date',
                'place_of_birth' => 'required|string|max:255',
                'province_of_birth' => 'required|string|max:255',
                'fiscal_code'       => 'alpha_num|size:16',
                'gender'         => 'required',
                'postal_code'    => 'required|digits:5',
                'city'           => 'required|string|max:100',
                'province'       => 'required|string|size:2',
                // 'country'        => 'required|string|max:100',
                'address'        => 'required|string|max:255',
        ];
    }
}
