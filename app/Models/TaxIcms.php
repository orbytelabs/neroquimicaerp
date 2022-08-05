<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaxIcms extends Model
{
    use HasFactory;

    public $table = 'sys_tax_icms';

    protected $primaryKey = 'id_tax_icms';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'tax_icms_state',
        'tax_icms_aliquot',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'tax_icms_state' => 'string',
        'tax_icms_aliquot' => 'float',
    ];
}
