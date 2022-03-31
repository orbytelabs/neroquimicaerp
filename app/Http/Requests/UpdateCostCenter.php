<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCostCenter extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            
            'cost_center_name' => 'required',
            'cost_center_active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'cost_center_name' => 'Campo Obrigatório',
            'cost_center_active' => 'Campo Obrigatório',

        ];
    }
}
