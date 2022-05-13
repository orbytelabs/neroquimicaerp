<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Notifications extends Model
{
    use HasFactory;

    public $table = 'notifications';
    protected $primaryKey = 'id_notification';

        /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'notification_title',
        'notification_body',
        'notification_url',
        'notification_read',
        'notification_type',
        'notifications_icon',
        'created_by',
        'id_user',
        'created_at',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        
        'notification_title' => 'string',
        'notification_body' => 'string',
        'notification_url' => 'string',
        'notifications_icon' => 'string',
        'notification_read' => 'integer',
        'notification_type' => 'integer',
        'created_at' => 'datetime',
        'id_user' => 'integer',
        'created_by' => 'integer'
    ];

}
