<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMailModel extends FormRequest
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
            'mail_model_subject' => 'required',
            'mail_model_body' => 'required',
            'mail_model_type' => 'required', 
        ];
    }

    public function messages(){
        return [
            'mail_model_subject.required' => 'Campo obrigatorio',
            'mail_model_body.required' => 'Campo obrigatorio',
            'mail_model_type.required' => 'Campo obrigatorio',
        ];
    }
}
