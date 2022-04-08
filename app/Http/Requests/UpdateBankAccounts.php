<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBankAccounts extends FormRequest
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
            'bank_account_number' => 'required',
            'bank_account_agency' => 'required',
            'bank_account_desc' => 'required',
            'bank_account_name' => 'required',
            'bank_account_transfertax' => 'required',
            'bank_account_withdrawtax' => 'required',
            'bank_account_maintenance' => 'required',
        ];
    }

    public function messages(){
        return [
            'bank_account_number.required' => 'Campo obrigatorio.',
            'bank_account_agency.required' => 'Campo obrigatorio.',
            'bank_account_desc.required' => 'Campo obrigatorio.',
            'bank_account_name.required' => 'Campo obrigatorio.',
            'bank_account_transfertax.required' => 'Campo obrigatorio.',
            'bank_account_withdrawtax.required' => 'Campo obrigatorio.',
            'bank_account_maintenance.required' => 'Campo obrigatorio.',
        ];
    }
}
