<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MailModels extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_mail_models';

    protected $primaryKey = 'id_mail_model';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mail_model_subject',
        'mail_model_body',
        'mail_model_type'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'mail_model_subject' => 'string',
        'mail_model_body' => 'string',
        'mail_model_type' => 'integer',
    ];
}
