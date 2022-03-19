<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product_categorys extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_categorys';

          /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
      
    'product_category_name',
    'product_category_active',
    'created_at',
    'created_by',
        
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
       
        'product_category_name' => 'string',
        'product_category_active' => 'integer',
        'created_at' => 'char',
        'created_by' => 'integer',
    ];


}
