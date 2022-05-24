<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductCategoryRequest extends FormRequest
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
            'product_category_name' => 'required',
            'product_category_active' => 'required',
        ];
    }

    public function message()
    {
        return [
            'product_category_name' => 'Campo Obrigatorio',
            'product_category_active' => 'Preencha uma opção',
        ];
    }
}
