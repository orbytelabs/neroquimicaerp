<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsersAccess extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_users_access';
    public $timestamps = true;
    public $incrementing = true;

    protected $primaryKey = 'id_users_access';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_user',
        'id_route',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_user' => 'integer',
        'id_route' => 'integer',
        // 'created_at' => 'timestamps',
        // 'updated_at' => 'timestamps',
        'deleted_at' => 'datetime',
    ];

}
