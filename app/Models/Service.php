<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Service extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'services';

    protected $primaryKey = 'id_service';

     /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [

        'service_name',
        'service_description',
        'service_percentage',
        'id_product',
        'service_product_qty',
        'service_product_medium',
        'service_total_product',
        'service_manual',
        'service_manual_qty',
        'service_manual_total',
        'service_medium_value',
        'service_manual_value',
        'service_manual_unit'

    
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
         
        'service_name' => 'string',
        'service_description' => 'string',
        'service_percentage' => 'integer',
        'products' => 'string',
        'service_product_qty' => 'integer',
        'service_total_product' => 'integer',
        'service_manual' => 'string',
        'service_manual_qty'    => 'integer',
        'service_manual_total'  => 'integer',  
        'service_manual_value'  => 'float',
        'service_manual_unit'   => 'integer',


    ];
}
