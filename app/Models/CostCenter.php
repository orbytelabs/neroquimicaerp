<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class CostCenter extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'sys_cost_center';
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        
        'cost_center_name',
        'created_at', 
        'created_by',
        'cost_center_active ',
       
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        
        'cost_center_name' => 'char',
        'created_at' => 'datetime', 
        'created_by' => 'integer' ,
        'cost_center_active' => 'intenger',
    ];
}
