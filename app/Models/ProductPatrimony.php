<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ProductPatrimony extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_patrimony';
    protected $primaryKey = 'id_product_patrimony';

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
        'id_department',
        'id_product_batch',
        'id_product',
        'product_patrimony_acquisition_date',
        'product_patrimony_price',
        'product_patrimony_status',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        
        'product_patrimony_tag'      => 'string',
        'product_patrimony_date'     => 'datetime', 
        'product_patrimony_model'    => 'string',
        'product_patrimony_serial'   => 'string',
        'product_patrimony_brand'    => 'string',
        'product_patrimony_specs'    => 'string',
        'product_patrimony_acessories'  => 'string',
        'id_department' => 'integer',
        'id_product_batch' => 'integer',
        'id_product' => 'integer',
        'product_patrimony_acquisition_date' => 'datetime',
        'product_patrimony_price' => 'float',
        'product_patrimony_status' => 'string',
    ];

}
