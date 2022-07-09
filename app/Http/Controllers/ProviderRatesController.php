<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProviderRates;
use App\Models\Providers;
use Auth;

class ProviderRatesController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($provider_id){
        return view('provider_rates.index', compact('provider_id'));
    }

    public function list(Request $request, $provider_id){
        $data = ProviderRates::selectRaw('provider_rates.*, sys_users.user_f_name, sys_users.user_s_name, DATE_FORMAT(provider_rates.created_at, "%d/%m/%Y") as created_at_format')
                    ->join('sys_users', 'provider_rates.created_by', '=', 'sys_users.id_user')
                    ->where('id_provider', $provider_id);
        
        $pre_data = $data->get()->toArray();
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];

        return $table;
    }
}
