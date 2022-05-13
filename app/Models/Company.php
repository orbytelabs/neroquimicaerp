<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_company';

    protected $hidden = [
        "company_email_password",
    ];

    protected $primaryKey = 'id_company';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_name',
        'company_phone',
        'company_address',
        'company_smtp_port',
        'company_smtp_host',
        'company_email',
        'company_email_password',
        'company_cnpj',
        'company_ie',
        'company_service_charge',
        'company_pis',
        'company_irpj',
        'company_csll',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'company_name' => 'string',
        'company_phone' => 'integer',
        'company_address' => 'string',
        'company_smtp_port' => 'integer',
        'company_smtp_host' => 'string',
        'company_email' => 'string',
        'company_email_password' => 'string',
        'company_cnpj' => 'integer',
        'company_ie' => 'integer',
        'company_service_charge' => 'integer',
        'company_pis' => 'integer',
        'company_irpj' => 'integer',
        'company_csll' => 'integer',
    ];
}
