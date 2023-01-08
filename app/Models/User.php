<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Routes;
use App\Models\Notifications;
use App\Models\NotificationTypes;
use App\Models\UsersAccess;
use App\Models\StockUserAccess;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public $table = 'sys_users';

    protected $primaryKey = 'id_user';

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
        'password',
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
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_f_name' => 'string',
        'user_s_name' => 'string',
        'user_cpf' => 'integer',
        'user_email' => 'string',
        'username' => 'string',
        'password' => 'string',
        'user_attempts' => 'integer',
        'user_img' => 'string',
        'user_verify_token' => 'string',
        'user_api_token' => 'string',
        'created_by' => 'integer',
        'id_status' => 'integer',
        'id_department' => 'integer',
    ];

    public function routes()
    {
        return $this->belongsToMany(Routes::class, 'sys_users_access', 'id_user', 'id_route');
    }

    public function notifications()
    {
        return $this->belongsToMany(Notifications::class, 'notifications', 'id_user', 'notification_type');
    }

    public function notificationTypes()
    {
        return $this->belongsToMany(NotificationTypes::class, 'sys_notification_types_users', 'id_user', 'notification_type');
    }

    public function stockAccess(){
        return $this->belongsToMany(StockUserAccess::class, 'sys_stock_user_accesses', 'id_user', 'id_stock');
    }

    public static function hasPermission($route, $method){
        $route = preg_replace("/[0-9]+/", "{id}", $route);

        $perm = Routes::
        join('sys_users_access as ua', 'sys_routes.id_route', '=', 'ua.id_route')
        ->leftJoin('sys_sub_routes as sr', 'sys_routes.id_route', '=', 'sr.id_route')
        ->where('id_user', Auth::user()->id_user)
        ->where(function($query) use ($route){
            $query->where('sys_routes.route', $route)
            ->orWhere('sys_routes.route', 'all')
            ->orWhere('sr.route', $route);
        })
        ->where(function($query) use ($method){
            $query->where('sys_routes.route_method', $method)
            ->orWhere('sys_routes.route_method', 'all')
            ->orWhere('sr.route_method', $method);
        })->exists();

        return $perm;
    }
}
