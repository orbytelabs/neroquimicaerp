<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sped extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_sped';

    protected $primaryKey = 'id_sped';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sped_name',
        'sped_block_k',
        'id_user',
        'sped_reference_date',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sped_name' => 'string',
        'sped_block_k' => 'integer',
        'id_user' => 'integer',
        'sped_reference_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
