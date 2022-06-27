<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategorys extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_categorys';

    protected $primaryKey = 'id_product_category';  

          /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
      
    'product_category_name',
    'product_category_depreciation',
    'product_category_active',
    'product_category_lifespan',
    'created_at',
    'created_by',
    'deleted_at',
        
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
       
        'product_category_name' => 'string',
        'product_category_depreciation' => 'integer',
        'product_category_lifespan' => 'integer',
        'product_category_active' => 'integer',
        'created_at' => 'datetime',
        'created_by' => 'integer',
        'deleted_at' => 'datetime',
    ];


}
