<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clients;
use App\Http\Requests\StoreClient;
use App\Http\Requests\UpdateClient;
use Auth;
use Flash;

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

    public function list(){
        $clients = Clients::all();

        $table = [
            "draw" => 1,
            "recordsTotal" => count($clients),
            "recordsFiltered" => count($clients),
            'data' => $clients,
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
        $input['client_active'] = $input['client_active'] == 'on' ? true : false;
        $input['client_cep'] =  str_replace("-", "", $input['client_cep']);
        $input['created_by'] = Auth::user()->id_user;
        
        try{
            $Client = Clients::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($Client->id, 1);
            Flash::success('Cliente criado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("clients.create", $input));
        }
        

        return view("clients.create");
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
        $client = Clients::find($client_id);

        try{
            $client->update($input);
            // Flash::success('Cliente atualizado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("clients.create", $input));
        }

        return view("clients.edit", compact('client'));
    }

    public function show($client_id){
        $Client = Clients::find($client_id);

        return $Client;
    }

    public function destroy($client_id){
        $Client = Clients::find($client_id);

        try{
            $Client->delete();
            Flash::success('Cliente deletado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return view('clients.index');
        }

        return view("clients.index");
    }
}
