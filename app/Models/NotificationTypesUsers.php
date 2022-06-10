<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class NotificationTypesUsers extends Model
{

  use HasFactory, SoftDeletes;

      
  public $table = 'sys_notification_types_users';

      /**
  * The attributes that are mass assignable.
  *
  * @var array<int, string>
  */
  protected $fillable = [
    'notification_type',  
    'id_user',
  ];

  /**
  * The attributes that should be cast.
  *
  * @var array<string, string>
  */
  protected $casts = [
    'notification_type' => 'integer',
    'id_user' => 'integer',
  ];

}
