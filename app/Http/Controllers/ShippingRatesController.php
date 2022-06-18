<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShippingRates;
use App\Models\Shippings;
use Auth;

class ShippingRatesController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($shipping_id){
        return view('shipping_rates.index', compact('shipping_id'));
    }

    public function list(Request $request, $shipping_id){
        $shippings = ShippingRates::selectRaw('shipping_rates.*, sys_users.user_f_name, sys_users.user_s_name, DATE_FORMAT(shipping_rates.created_at, "%d/%m/%Y") as created_at_format')
                    ->join('sys_users', 'shipping_rates.created_by', '=', 'sys_users.id_user')
                    ->where('id_shipping', $shipping_id)
                    ->get()->toArray();
        
        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($shippings),
            "recordsFiltered" => count($shippings),
            'data' => $shippings,
        ];

        return $table;
    }
}
