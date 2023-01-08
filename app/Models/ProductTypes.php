<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductTypes extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_types';

    protected $primaryKey = 'id_product_type';
   
              /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
       

        'product_type_name',
        'product_type_active',
        'product_type_composition',
        'product_type_packing',
        'product_patrimony',
        'is_service',
        'product_consumption',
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
    
    
        'product_type_name' => 'string',
        'product_type_active' => 'integer',
        'product_type_composition' => 'integer',
        'product_patrimony'   => 'integer', 
        'product_type_packing' => 'integer',
        'is_service' => 'integer',
        'product_consumption' => 'integer',
        'created_at' => 'datetime',
        'created_by' => 'integer',
        'deleted_at' => 'datetime',
    ];
}
