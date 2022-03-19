<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Notifications extends Model
{
    use HasFactory, SoftDeletes;


public $table = 'sys_notifications';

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
    'notification_type'
  
];

/**
* The attributes that should be cast.
*
* @var array<string, string>
*/
protected $casts = [
    
    'notification_title' => 'string',
    'notification_body' => 'string',
    'notification_url' => 'char',
    'notification_read' => 'integer',
    'notification_type' => 'integer',

];

}
