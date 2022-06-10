<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUser extends FormRequest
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
            'user_f_name' => 'required',
            'user_s_name' => 'required',
            'user_cpf' => 'required',
            'user_email' => 'required',
            'username' => 'required',
            'password' => 'nullable',
            //'password' => 'required',
            // 'user_attempts' => 'required',
            // 'user_img' => 'required',
            // 'user_verify_token' => 'required',
            // 'user_api_token' => 'required',
            // 'id_status' => 'required',
            // 'id_department' => 'required'
        ];

        if(request()->input('user_img')){
            array_push($rules, [
                'user_img' => 'image|mimes:jpg,png,jpeg,svg|max:5124',
            ]);
        }

        return $rules;
    }

    public function messages(){
        return [
            'user_f_name.required' => 'Campo obrigatorio.',
            'user_s_name.required' => 'Campo obrigatorio.',
            'user_cpf.required' => 'Campo obrigatorio.',
            'user_email.required' => 'Campo obrigatorio.',
            'username.required' => 'Campo obrigatorio.',
            'user_img.image' => 'O arquivo precisa ser uma foto.',
            'user_img.mimes' => 'A foto não está no formato correto.',
            'user_img.max' => 'A foto não pode ser superior a 5mb.',
            // 'user_password.required' => 'Campo obrigatorio.',
            // 'user_attempts.required' => 'Campo obrigatorio.',
            // 'user_api_token.required' => 'Campo obrigatorio.',
            // 'id_status.required' => 'Campo obrigatorio.',
            // 'id_department.required' => 'Campo obrigatorio.'
        ];
    }
}
