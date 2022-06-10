<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStock extends FormRequest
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
            'stock_name' => 'required',
            'stock_active' => 'required',
            'id_department' => 'required',
        ];
    }

    public function message()
    {
        return [
            'stock_name' => 'Campo Obrigatório',
            'stock_active' => 'Campo Obrigatório',
            'id_department' => 'Campo Obrigatório',
        ];
    }
}
