<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductComposition extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_composition';

    protected $primaryKey = 'id_product_composition';  

          /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_product',
        'id_composition',
        'product_composition_qty',
        'created_at',
        'deleted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_product' => 'integer',
        'id_composition' => 'integer',
        'product_composition_qty' => 'float',
        'created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}