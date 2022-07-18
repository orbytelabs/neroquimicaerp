<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionProducts extends Model
{
    use HasFactory, SoftDeletes;
     
    public $table = 'sys_production_products';
    protected $primaryKey = 'id_production_product';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'id_product',
        'id_packing',
        'production_product_batch',
        'production_product_qty',
        'production_product_description',
        'production_product_status',
        'production_product_remaining_qty',
        'id_product_batch',
        'id_production',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'id_product' => 'integer',
        'id_packing' => 'integer',
        'production_product_status' => 'integer',
        'production_product_batch' => 'string',
        'production_product_qty' => 'float',
        'production_product_description' => 'string', 
        'production_product_remaining_qty' => 'float',
        'id_product_batch' => 'integer',
        'id_production' => 'integer'
    ];
}
