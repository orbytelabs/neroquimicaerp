<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartment extends FormRequest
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

            'department_name' => 'required',
            'department_active' => 'required',
            'id_cost_center'=> 'required',
        ];
    }

    public function message()
    {
        return [

            'department_name' =>'Campo Obrigatório',
            'department_active'=> 'Campo Obrigatório',
            'id_cost_center'=> 'Campo Obrigatório',
            
        ];
    }
}
