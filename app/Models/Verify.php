<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Verify extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_verify';
        
    protected $primaryKey = 'id_verify';


    protected $fillable = [
        'verify_token',
        'created_by'
    ];

    protected $casts = [
        
        'verify_code_token' => 'string',
        'created_by' => 'integer',

    ];
}
