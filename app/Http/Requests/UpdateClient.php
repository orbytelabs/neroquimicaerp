<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClient extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'client_name' => 'required',
            'client_corporate_name' => 'required',
            'client_ie' => 'required',
            'client_cep' => 'required',
            'client_address_street' => 'required',
            'client_address_number' => 'required',
            'client_address_district' => 'required',
            'client_address_city' => 'required',
            'client_address_state' => 'required',
            'client_address_country' => 'required',
            'client_active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'client_name' => 'Campo Obrigatório',
            'client_corporate_name' => 'Campo Obrigatório',
            'client_ie' => 'Campo Obrigatório',
            'client_cep' => 'Campo Obrigatório',
            'client_address_street' => 'Campo Obrigatório',
            'client_address_number' => 'Campo Obrigatório',
            'client_address_district' => 'Campo Obrigatório',
            'client_address_city' => 'Campo Obrigatório',
            'client_address_state' => 'Campo Obrigatório',
            'client_address_country' => 'Campo Obrigatório',
            'client_active' => 'Campo Obrigatório',
        ];
    }
}
