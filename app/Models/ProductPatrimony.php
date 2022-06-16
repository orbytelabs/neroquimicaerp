<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ProductPatrimony extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_patrimony';

            /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'product_patrimony_tag',
            'product_patrimony_date' ,
            'product_patrimony_model',
            'product_patrimony_serial',
            'product_patrimony_brand',
            'product_patrimony_specs',
            'product_patrimony_acessories',
            'id_stock',
            'id_product_batch',
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
            
            'product_patrimony_tag'      => 'string',
            'product_patrimony_date'     => 'datetime', 
            'product_patrimony_model'    => 'char',
            'product_patrimony_serial'   => 'char',
            'product_patrimony_brand'    => 'char',
            'product_patrimony_specs'    => 'char',
            'product_patrimony_acessories'  => 'char',
            'id_stock' => 'integer',
            'id_product_batch' => 'integer',
        ];

}
