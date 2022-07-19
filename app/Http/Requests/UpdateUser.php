<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUser extends FormRequest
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

    public function rules()
    {
        $rules = [
            'user_f_name' => 'required',
            'user_s_name' => 'required',
            'user_cpf' => 'required',
            'user_email' => 'required|unique:sys_users,user_email',
            'username' => 'required|unique:sys_users,username',
            'password' => 'nullable',
        ];

        if(request()->input('user_img')){
            array_push($rules, [
                'user_img' => 'image|mimes:jpg,png,jpeg,svg|max:50124',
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
            'user_img.max' => 'A foto não pode ser superior a 50mb.',
            'user_email.unique' => 'O email ja está em uso.',
            'username.unique' => 'O email ja está em uso.'
        ];
    }
}
