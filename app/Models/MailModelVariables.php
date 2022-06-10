<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MailModelVariables extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'mail_model_variables';

    protected $primaryKey = 'id_mail_model_variables';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'variable',
        'table',
        'column'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'variable' => 'string',
        'table' => 'string',
        'column' => 'string',
    ];
}
