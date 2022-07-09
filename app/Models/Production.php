<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Production extends Model
{
    use HasFactory, SoftDeletes;
     
    public $table = 'sys_productions';
    protected $primaryKey = 'id_production';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'created_by',
        'production_description',
        'production_number',
        'production_maxdate',
        'production_status',
        'id_stock',
        'id_quotation',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'created_by' => 'integer',
        'production_status' => 'integer',
        'production_description' => 'string',
        'production_number' => 'string',
        'production_maxdate' => 'datetime',
        'id_stock' => 'integer', 
        'id_quotation' => 'integer',
    ];

    public function products(){
        return $this->belongsToMany(ProductionProducts::class, 'sys_production_products', 'id_production', 'id_product');
    }
}
