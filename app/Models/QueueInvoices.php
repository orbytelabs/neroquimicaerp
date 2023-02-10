<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class QueueInvoices extends Model
{
    use HasFactory, SoftDeletes;
    
    public $table = 'sys_queue_invoices';
    
    protected $primaryKey = 'id_queue_invoice';


    protected $fillable = [
        'queue_invoice_id',
        'queue_invoice_status',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_sale',
    ];


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'queue_invoice_id' => 'string',
        'queue_invoice_status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'id_sale' => 'integer',
    ];
}