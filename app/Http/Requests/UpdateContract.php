<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContract extends FormRequest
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
        $rules = [
            //'contract_name' => 'required',
            //'value_month_contract' => 'required',
            //'contract_expiration' => 'required',
            //'contract_file' => 'required',
            // 'user_img' => 'required',
            //  'id_status' => 'required',
        ];

        if(request()->input('contract_file')){
            array_push($rules, [
                'contract_file' => 'image|mimes:pdf',
            ]);
        }

        return $rules;
    }

    public function messages(){
        return [
            //'contract_name.required' => 'Campo obrigatorio.',
            //'value_month_contract.required' => 'Campo obrigatorio.',
            //'contract_expiration.required' => 'Campo obrigatorio.',
            //'contract_file.required' => 'Campo obrigatorio.',
            //'contract_file.mimes' => 'O arquivo não está no formato correto.',
        ];
    }
}
