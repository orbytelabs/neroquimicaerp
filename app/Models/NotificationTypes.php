<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationTypes extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'notification_types';

    protected $primaryKey = 'id_notification_type';

    protected $fillable = [
        'notification_type_name',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'notification_type_name' => 'string',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'sys_notification_types_users', 'notification_type', 'id_user');
    }

}
