<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class CostCenter extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'sys_cost_center';
    protected $primaryKey = 'id_cost_center';
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cost_center_name',
        'cost_center_active',
        'created_at', 
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        
        'cost_center_name' => 'string',
        'created_at' => 'datetime', 
        'cost_center_active' => 'integer',
    ];
}
