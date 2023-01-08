<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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
            'service_name' => 'required',
            'service_description' =>'required',
            'service_percentage'  => 'required'  ,
            'products'  =>  'required',
            'stock_service_product_qty' => 'required',
            'service_total_products' => 'required',
            'services_manual' => 'required',
            'service_manual_qty' => 'required',
            'service_manual_total'=> 'required',
            'service_manual_value' => 'required',
            'service_manual_unit' => 'required',
    
        ];
    }

    public function messages(){
        return [
            
            'service_name.required' => 'Campo obrigatorio.',
            'service_description.required' => 'Campo obrigatorio.',
            'service_percentage.required' => 'Campo obrigatorio.',
            'products.required' => 'Campo obrigatorio.',
            'stock_service_product_qty.required' => 'Campo obrigatorio.',
            'service_total_products.required' => 'Campo obrigatorio.',
            'services_manual.required' => 'Campo obrigatorio.',
            'service_manual_qty.required' => 'Campo obrigatorio.',
            'service_manual_total.required' => 'Campo obrigatorio.',
            'service_manual_value.required' => 'Campo obrigatorio.',
            'service_manual_unit.required' => 'Campo obrigatorio.',


        ];
    }
}
