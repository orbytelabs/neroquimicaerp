<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClientContacts extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_client_contacts';

    protected $primaryKey = 'id_client_contact';

    protected $fillable = [
        'client_contact_name',
        'client_contact_email',
        'client_contact_phone',
        'client_contact_main',
        'client_contact_description',
        'created_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_client'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'client_contact_name' => 'string',
        'client_contact_email' => 'string',
        'client_contact_phone' => 'string',
        'client_contact_main' => 'integer',
        'client_contact_description' => 'string',
        'created_by' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'id_client' => 'integer',
    ];
}
