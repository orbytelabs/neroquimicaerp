<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clients;
use App\Models\Providers;
use App\Http\Requests\StoreClient;
use App\Http\Requests\UpdateClient;
use Auth;

class ClientsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de Clientes (possivelmente um datatable)
        
        return view("clients.index"); // retornar para a index de clients
    }

    public function list(Request $request){
        
        $data = Clients::selectRaw('sys_clients.*');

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
        return view("clients.create");
    }

    public function store(StoreClient $request){
        $input = $request->all();
        $input['client_active'] = isset($input['client_active']) && $input['client_active'] == 'on' ? true : false;
        $input['client_cep'] =  str_replace("-", "", $input['client_cep']);
        $input['created_by'] = Auth::user()->id_user;

        if(!is_numeric($input['client_address_number']))
            $input['client_address_number'] = null;

        if($input['client_ie'] == "")
            $input['client_ie'] = 'ISENTO';

        if(isset($input['make_provider']) && $input['make_provider'] == 'on'){
            $provider = [
                'provider_name' => isset($input['client_name']) ? $input['client_name'] : null,
                'provider_cnpj' => isset($input['client_cnpj']) ? $input['client_cnpj'] : null,
                'provider_corporate_name' => isset($input['client_corporate_name']) ? $input['client_corporate_name'] : null,
                'provider_ie' => isset($input['client_ie']) ? $input['client_ie'] : null,
                'provider_cep' => isset($input['client_cep']) ? $input['client_cep'] : null,
                'provider_address_street' => isset($input['client_address_street']) ? $input['client_address_street'] : null,
                'provider_address_number' => isset($input['client_address_number']) ? $input['client_address_number'] : null,
                'provider_address_district' => isset($input['client_address_district']) ? $input['client_address_district'] : null,
                'provider_address_city' => isset($input['client_address_city']) ? $input['client_address_city'] : null,
                'provider_address_state' => isset($input['client_address_state']) ? $input['client_address_state'] : null,
                'provider_address_country' => isset($input['client_address_country']) ? $input['client_address_country'] : null,
                'provider_active' => isset($input['client_active']) ? $input['client_active'] : null,
                'created_by' => isset($input['created_by']) ? $input['created_by'] : null,
            ];

            Providers::create($provider);
        }
        
        try{
            $Client = Clients::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($Client->id, 1);
        }
        catch(Exception $e){
            return redirect(route("clients.create", $input));
        }
        

        return $Client;
    }

    public function edit($client_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $client = Clients::find($client_id);

        return view("clients.edit", compact('client'));
    }

    public function update(UpdateClient $request, $client_id){
        $input = $request->all();
        $input['client_active'] = $input['client_active'] == 'on' ? true : false;
        $input['client_cep'] =  str_replace("-", "", $input['client_cep']);

        if($input['client_address_number'] == "")
            $input['client_address_number'] = 'NA';

        if($input['client_ie'] == "")
            $input['client_ie'] = 'ISENTO';

        $client = Clients::find($client_id);

        try{
            $client->update($input);
        }
        catch(Exception $e){
            return redirect(route("clients.create", $input));
        }

        return view("clients.edit", compact('client'));
    }

    public function show($client_id){
        $Client = Clients::leftJoin('sys_client_contacts as cc', 'cc.id_client', '=', 'sys_clients.id_client')
        ->where('sys_clients.id_client', $client_id)
        ->orderBy('client_contact_main', 'desc')->first();

        return $Client;
    }

    public function destroy($client_id){
        $Client = Clients::find($client_id);

        try{
            $Client->delete();
        }
        catch(Exception $e){
            return view('clients.index');
        }

        return view("clients.index");
    }

    public function getClients(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = Clients::selectRaw('id_client as id, client_name as name')
        ->whereRaw('client_name like "%'.$search.'%"')
        ->where('client_active', 1)
        ->get();
        
        return response()->json($data);
    }
}
