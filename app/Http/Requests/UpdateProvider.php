<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProvider extends FormRequest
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
            'provider_name' => 'required',
            'provider_corporate_name' => 'required',
            //'provider_ie' => 'required',
            'provider_cep' => 'required',
            'provider_address_street' => 'required',
            //'provider_address_number' => 'required',
            'provider_address_city' => 'required',
            'provider_address_state' => 'required',
            'provider_address_country' => 'required',
            'provider_active'         => 'required',
        ];
    }

    public function message()

    {
        return[

            'provider_name' => 'Campo Obrigatório',
            'provider_corporate' => 'Campo Obrigatório',
            'provider_ie' => 'Campo Obrigatório',
            'provider_cep' => 'Campo Obrigatório',
            'provider_address_street' => 'Campo Obrigatório',
            'provider_address_number' => 'Campo Obrigatório',
            'provider_address_city' => 'Campo Obrigatório',
            'provider_address_state' => 'Campo Obrigatório',
            'provider_address_country' => 'Campo Obrigatório',
            'provider_active'   => 'Campo Obrigatório',
        ];
    }
}
