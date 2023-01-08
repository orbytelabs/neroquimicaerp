<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionComposition extends Model
{
    use HasFactory, SoftDeletes;
     
    public $table = 'sys_production_compositions';
    protected $primaryKey = 'id_production_composition';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'id_product',
        'id_product_batch',
        'id_new_product_batch',
        'id_production_product',
        'production_composition_qty',
        'production_composition_approved_qty',
        'production_composition_status',
        'id_stock_requisition',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'id_product' => 'integer',
        'id_product_batch' => 'integer',
        'id_new_product_batch' => 'integer',
        'id_production_product' => 'integer',
        'production_composition_qty' => 'float',
        'production_composition_approved_qty' => 'float',
        'production_composition_status' => 'integer',
        'id_stock_requisition' => 'integer',
    ];
}
