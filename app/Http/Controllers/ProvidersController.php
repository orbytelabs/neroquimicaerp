<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Providers;
use App\Models\ProviderRates;
use App\Models\Clients;
use App\Http\Requests\UpdateProvider;
use App\Http\Requests\StoreProvider;
use Auth;


class ProvidersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Estoques (possivelmente um datatable)
        $provider = Providers::all();
        return view("providers.index", compact('provider')); // retornar para a index de estoque
    }

    public function list(Request $request){
        $data = Providers::selectRaw('*');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function create()
    {
        // puxar os dados necessarios para retornar junta da tela de cadastro de estoque
        // provavelmente serao dados necessarios nos selects

        return view("providers.create");
    }

    public function store(StoreProvider $request)
    {
        $input = $request->all();
        $input['provider_active'] = isset($input['provider_active']) && $input['provider_active'] == 'on' ? true : false;
        $input['provider_cep'] =  str_replace("-", "", $input['provider_cep']);
        $input['created_by'] = Auth::user()->id_user;

        if($input['provider_address_number'] == "")
            $input['provider_address_number'] = 'NA';

        if($input['provider_ie'] == "")
            $input['provider_ie'] = 'ISENTO';

        if(isset($input['make_client']) && $input['make_client'] == 'on'){
            $client = [
                'client_name' => isset($input['provider_name']) ? $input['provider_name'] : null,
                'client_cnpj' => isset($input['provider_cnpj']) ? $input['provider_cnpj'] : null,
                'client_ibge' => isset($input['provider_ibge']) ? $input['provider_ibge'] : null,
                'client_corporate_name' => isset($input['provider_corporate_name']) ? $input['provider_corporate_name'] : null,
                'client_ie' => isset($input['provider_ie']) ? $input['provider_ie'] : null,
                'client_cep' => isset($input['provider_cep']) ? $input['provider_cep'] : null,
                'client_address_street' => isset($input['provider_address_street']) ? $input['provider_address_street'] : null,
                'client_address_number' => isset($input['provider_address_number']) ? $input['provider_address_number'] : null,
                'client_address_district' => isset($input['provider_address_district']) ? $input['provider_address_district'] : null,
                'client_address_city' => isset($input['provider_address_city']) ? $input['provider_address_city'] : null,
                'client_address_state' => isset($input['provider_address_state']) ? $input['provider_address_state'] : null,
                'client_address_country' => isset($input['provider_address_country']) ? $input['provider_address_country'] : null,
                'client_active' => isset($input['provider_active']) ? $input['provider_active'] : null,
                'created_by' => isset($input['created_by']) ? $input['created_by'] : null,
            ];

            Clients::create($client);
        }

        try{
            $provider = Providers::create($input);
        }
        catch(Exception $e)
        {
            return redirect(route('provider.create', $input));
        }

        return $provider;
    }

    public function edit($provider_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $provider = Providers::find($provider_id);
        $provider_rates = ProviderRates::selectRaw('avg(provider_rate_product) as avg_provider_rate_product, avg(provider_rate_delivery) as avg_provider_rate_delivery, avg(provider_rate_attendance) as avg_provider_rate_attendance')
        ->where('id_provider', $provider_id)->first();

        return view("providers.edit", compact('provider', 'provider_rates'));
    }

    public function update(UpdateProvider $request, $provider_id)
    {
        $input = $request->all();
        $input['provider_active'] = $input['provider_active'] == 'on' ? true : false;
        $input['provider_cep'] =  str_replace("-", "", $input['provider_cep']);

        if($input['provider_address_number'] == "")
            $input['provider_address_number'] = 'NA';

        if($input['provider_ie'] == "")
            $input['provider_ie'] = 'ISENTO';

        $provider = Providers::find($provider_id);

        try{
            $provider->update($input);
        }
        catch(Exception $e){

            return redirect(route("provider.edit", $input));
        }

        $provider_rates = ProviderRates::selectRaw('avg(provider_rate_product) as avg_provider_rate_product, avg(provider_rate_delivery) as avg_provider_rate_delivery, avg(provider_rate_attendance) as avg_provider_rate_attendance')
        ->where('id_provider', $provider_id)->first();
        
        return view("providers.edit", compact('provider', 'provider_rates'));
    }

    public function show($provider_id)
    {
        $provider = Providers::find($provider_id);

        return view("providers.show", compact("provider"));
    }

    public function show2($provider_id)
    {
        $provider = Providers::find($provider_id);

        return $provider;
    }

    public function destroy($provider_id)
    {
        $provider = Providers::find($provider_id);

        try{
            $provider->delete();
        }
        catch(Exception $e){
        }
    }

    public function getProviders(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = Providers::selectRaw('id_provider as id, provider_name as name')
        ->whereRaw('provider_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }

}
