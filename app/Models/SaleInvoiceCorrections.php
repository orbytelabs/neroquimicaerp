<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleInvoiceCorrections extends Model
{
    use HasFactory;

    public $table = 'sys_sale_invoice_correction';

    protected $primaryKey = 'id_sale_invoice_correction';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_invoice_correction_code',
        'sale_invoice_correction_number',
        'sale_invoice_correction_description',
        'id_sale_invoice',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_invoice_correction_code' => 'string',
        'sale_invoice_correction_number' => 'integer',
        'sale_invoice_correction_description' => 'string',
        'id_sale_invoice' => 'integer',
    ];
}
