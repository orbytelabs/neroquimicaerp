<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Logs extends Model
{
    use HasFactory, SoftDeletes;
    
    public $table = 'sys_logs';

          /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
       
        'created_at',
        'log_data',
       
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
       
        'created_at' => 'datetime',
        'log_data' => 'char',
    ];


}
