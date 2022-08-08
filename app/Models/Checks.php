<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Checks extends Model
{
    use HasFactory, SoftDeletes;
    
    public $table = 'sys_checks';
    
    protected $primaryKey = 'id_checks';


    protected $fillable = [
        'check_number',
        'check_value',
        'check_crossed',
        'check_nominal',
        'check_person_name',
        'check_maxdate',
        'check_status',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_sale',
        'id_purchase_order',
        'id_chashbook'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'check_number' => 'string',
        'check_value' => 'float',
        'check_crossed' => 'integer',
        'check_nominal' => 'integer',
        'check_person_name' => 'string',
        'check_maxdate' => 'datetime',
        'check_status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'id_sale' => 'integer',
        'id_purchase_order' => 'integer',
        'id_cashbook' => 'integer'
    ];
}