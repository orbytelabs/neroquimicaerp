<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductTaxes extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_taxes';

    protected $primaryKey = 'id_product_tax';
   
              /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_tax_state',
        'product_tax_value',
        'id_product',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_tax_state' => 'string',
        'product_tax_value' => 'float',
        'id_product' => 'integer',
    ];
}
