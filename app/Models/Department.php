<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory;

    public $table = 'sys_departments';

    protected $primaryKey = 'id_department';
    
    protected $fillable = [
        'department_name',
        'department_active' ,
        'department_description',
        'id_cost_center',
        'created_by',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        
        'department_name'  => 'string',
        'department_description'  => 'string',
        'department_active' => 'integer',
        'id_cost_center' => 'integer',
        'created_by' => 'integer',
        'created_at' => 'datetime',
    ];


}
