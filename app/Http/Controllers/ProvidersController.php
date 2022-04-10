<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Providers;
use App\Request\UpdateProvider;
use App\Request\StoreProvider;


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
        return view("provider.index", compact('provider')); // retornar para a index de estoque
    }

    public function create()
    {
        // puxar os dados necessarios para retornar junta da tela de cadastro de estoque
        // provavelmente serao dados necessarios nos selects

        return view("provider.create");
    }

    public function Store(StoreProvider $request)
    {
        $input = $request->all();

        try{
            $provider = Providers::create($input);
            Flash::success('Estoque criado com sucesso.');
        }
        catch(Exception $e)
        {
            Flash::error('Houve um erro, tente novamente.');
            return redirect(route('provider.create', $input));
        }

        return view("provider.create");
    }

    public function edit($provider_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        return view("provider.edit");
    }

    public function update(UpdateProvider $request, $provider_id)
    {
        $input = $request->all();

        $provider = Providers::find($provider_id);

        try{
            
            $provider = Providers::update($input);
            Flash::success("Estoque editado com sucesso. ");
        }
        catch(Exception $e){

            Flash::error("Houve um erro, tente novamente.");
            return redirect(route("provider.edit", $input));
        }

            return view("provider.edit");
    }

    public function show($provider_id)
    {
        $provider = Providers::find($provider_id);

        return view("provider.show", compact("provider"));
    }

    public function destroy($provider_id)
    {
        $provider = Providers::find($provider_id);

        try{
            $provider->delete();
            Flash::success("Estoque deletado com sucesso.");
        }
        catch(Exception $e){
            Flash::error("Houve um erro, tente novamente.");
        }
    }

}
