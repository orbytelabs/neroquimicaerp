<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    public $table= 'sys_contracts';
    public $primaryKey= 'id_contract';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_contract',
        'contract_file',
        'id_client',
        'value_month_contract', 
        'contract_expiration',
        'id_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        
        'id_contract' => 'integer',
        'id_client' => 'integer',
        'contract_file' => 'string',
        'value_month_contract' => 'float', 
        'contract_expiration' => 'datetime',
        'id_status' => 'integer',
    ];



}
