<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shippings;
use App\Http\Requests\StoreShipping;
use App\Http\Requests\UpdateShipping;
use App\Http\Controllers\Controller;
use App\Models\ShippingRates;
use Auth;

class ShippingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("shippings.index"); // retornar para a index de users
    }

    public function list(Request $request){
        $data = Shippings::selectRaw('id_shipping, shipping_name, shipping_corporate_name, shipping_ie,shipping_cnpj')
                    ->selectRaw('shipping_cep, shipping_address_street, shipping_address_city, shipping_address_state')
                    ->selectRaw('shipping_address_country, if(shipping_active = 1, "Ativo", "Inativo") as custom_active');
        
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

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("shippings.create");
    }

    public function store(StoreShipping $request){
        $input = $request->all();
        $input['shipping_active'] = $input['shipping_active'] == 'on' ? true : false;
        $input['shipping_cep'] =  str_replace("-", "", $input['shipping_cep']);
        $input['created_by'] = Auth::user()->id_user;

        if($input['shipping_address_number'] == "")
            $input['shipping_address_number'] = 'NA';

        if($input['shipping_ie'] == "")
            $input['shipping_ie'] = 'ISENTO';

        try{
            $shippings = Shippings::create($input);
        }
        catch(Exception $e){
            return redirect(route("shippings.create", $input));
        }

        return $shippings;
    }

    public function edit($shipping_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $shipping = Shippings::find($shipping_id);
    $shipping_rates = ShippingRates::selectRaw('avg(shipping_rate_time) as avg_shipping_rate_time, avg(shipping_rate_attendance) as avg_shipping_rate_attendance')
        ->where('id_shipping', $shipping_id)->first();

        return view("shippings.edit", compact('shipping', 'shipping_rates'));
    }

    public function update(UpdateShipping $request, $shipping_id){
        $input = $request->all();
        $shipping = Shippings::find($shipping_id);

        $input['shipping_active'] = $input['shipping_active'] == 'on' ? true : false;
        $input['shipping_cep'] =  str_replace("-", "", $input['shipping_cep']);

        if($input['shipping_address_number'] == "")
            $input['shipping_address_number'] = 'NA';

        if($input['shipping_ie'] == "")
            $input['shipping_ie'] = 'ISENTO';

        try{
            $shipping->update($input);
        }
        catch(Exception $e){
            return redirect(route("shippings.create", $input));
        }

        return view("shippings.edit", compact('shipping'));
    }

    public function show($shipping_id){
        $shippings = Shippings::
        leftJoin('sys_shipping_contacts as sc', 'sc.id_shipping', '=', 'sys_shippings.id_shipping')
        ->where('sys_shippings.id_shipping', $shipping_id)
        ->orderBy('shipping_contact_main', 'desc')->first();

        return $shippings;
    }

    public function destroy($shipping_id){
        $shippings = Shippings::find($shipping_id);

        try{
            $shippings->delete();
        }
        catch(Exception $e){
            return view('shippings.index');
        }

        return view('shippings.index');
    }

    public function getShippings(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = Shippings::selectRaw('id_shipping as id, shipping_name as name')
        ->whereRaw('shipping_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }

}
