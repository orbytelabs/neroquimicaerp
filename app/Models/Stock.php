<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stock extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_stock';

    protected $primaryKey = 'id_stock';

    /**
* The attributes that are mass assignable.
*
* @var array<int, string>
*/
protected $fillable = [

    'stock_name',
    'stock_description',
    'id_department',
    'stock_active',
    'deleted_at',
  
];

/**
* The attributes that should be cast.
*
* @var array<string, string>
*/
protected $casts = [
 
    'stock_name' => 'string',
    'stock_description' => 'string',
    'id_department' => 'integer',
    'stock_active' => 'integer',
    'deleted_at' => 'datetime',
];
}
