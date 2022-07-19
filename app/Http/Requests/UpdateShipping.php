<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipping extends FormRequest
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
            'shipping_name' => 'required',
            'shipping_corporate_name' => 'required',
            //'shipping_ie' => 'required',
            'shipping_cep' => 'required',
            'shipping_address_street' => 'required',
            //'shipping_address_number' => 'required',
            'shipping_address_district' => 'required',
            'shipping_address_city' => 'required',
            'shipping_address_state' => 'required',
            'shipping_address_country' => 'required',
            'shipping_active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'shipping_name' => 'Campo Obrigatório',
            'shipping_corporate_name' => 'Campo Obrigatório',
            'shipping_ie' => 'Campo Obrigatório',
            'shipping_cep' => 'Campo Obrigatório',
            'shipping_address_street' => 'Campo Obrigatório',
            'shipping_address_number' => 'Campo Obrigatório',
            'shipping_address_district' => 'Campo Obrigatório',
            'shipping_address_city' => 'Campo Obrigatório',
            'shipping_address_state' => 'Campo Obrigatório',
            'shipping_address_country' => 'Campo Obrigatório',
            'shipping_active' => 'Campo Obrigatório',
        ];
    }
}
