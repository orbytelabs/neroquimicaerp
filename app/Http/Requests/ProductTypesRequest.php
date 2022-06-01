<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductTypesRequest extends FormRequest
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
            'product_type_name' => 'required',
            'product_type_active' => '',
            'product_type_composition' => '',
            'product_patrimony' => '',
        ];
    }

    public function message()
    {
        return [
            'product_type_name' => 'Campo Obrigatório',
            'product_type_active' => 'Campo Obrigatório',
            'product_type_composition' => 'Campo Obrigatório',    
            'product_patrimony' => 'Campo Obrigatório',

        ];
    }
}
