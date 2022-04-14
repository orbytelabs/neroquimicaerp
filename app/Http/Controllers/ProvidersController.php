<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Providers;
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

    public function list(){
        $providers = Providers::all();

        $table = [
            "draw" => 1,
            "recordsTotal" => count($providers),
            "recordsFiltered" => count($providers),
            'data' => $providers,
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
        $input['provider_active'] = $input['provider_active'] == 'on' ? true : false;
        $input['provider_cep'] =  str_replace("-", "", $input['provider_cep']);
        $input['created_by'] = Auth::user()->id_user;

        try{
            $provider = Providers::create($input);
        }
        catch(Exception $e)
        {
            return redirect(route('provider.create', $input));
        }

        return view("providers.create");
    }

    public function edit($provider_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $provider = Providers::find($provider_id);

        return view("providers.edit", compact('provider'));
    }

    public function update(UpdateProvider $request, $provider_id)
    {
        $input = $request->all();
        $input['provider_active'] = $input['provider_active'] == 'on' ? true : false;
        $input['provider_cep'] =  str_replace("-", "", $input['provider_cep']);

        $provider = Providers::find($provider_id);

        try{
            $provider->update($input);
        }
        catch(Exception $e){

            return redirect(route("provider.edit", $input));
        }

            return view("providers.edit", compact('provider'));
    }

    public function show($provider_id)
    {
        $provider = Providers::find($provider_id);

        return view("providers.show", compact("provider"));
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

}
