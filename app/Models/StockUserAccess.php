<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockUserAccess extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_stock_user_accesses';

        protected $primaryKey = 'id_stock_user_access';

        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [
            'stock_user_access_permission'
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
            'stock_user_access_permission' => 'integer',
        ];
}
