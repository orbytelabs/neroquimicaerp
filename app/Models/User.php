<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public $table = 'sys_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_f_name',
        'user_s_name',
        'user_cpf',
        'user_email',
        'username',
        'user_password',
        'user_attempts',
        'user_img',
        'user_verify_token',
        'user_api_token',
        'created_by',
        'id_status',
        'deleted_at',
        'updated_at',
        'id_department'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'user_password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_f_name' => 'char',
        'user_s_name' => 'char',
        'user_cpf' => 'integer',
        'user_email' => 'char',
        'username' => 'char',
        'user_password' => 'string',
        'user_attempts' => 'integer',
        'user_img' => 'char',
        'user_verify_token' => 'string',
        'user_api_token' => 'string',
        'created_by' => 'integer',
        'id_status' => 'integer',
        'id_department' => 'integer',
    ];
}
