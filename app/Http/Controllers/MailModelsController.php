<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailModels;
use App\Http\Requests\StoreMailModel;
use App\Http\Requests\UpdateMailModel;

class MailModelsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)
        return view("mail_model.idex"); // retornar para a index de users
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("mail_model.create");
    }

    public function store(StoreMailModel $request){
        $input = $request->all();
        
        try{
            $MailModel = MailModel::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
            Flash::success('Modelo criado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("mail_model.create", $input));
        }
        

        return view("mail_model.create");
    }

    public function edit($model_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        return view("mail_model.edit");
    }

    public function update(UpdateMailModel $request, $model_id){
        $input = $request->all();
        $MailModel = MailModel::find($model_id);
        
        try{
            $MailModel = $MailModel::update($input);
            Flash::success('Modelo atualizado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("mail_model.create", $input));
        }
        

        return view("mail_model.create");
    }

    public function show($model_id){
        $MailModel = MailModel::find($model_id);

        return view("mail_model.show", compact('MailModel'));
    }

    public function destroy($model_id){
        $MailModel = MailModel::find($model_id);

        try{
            $MailModel->delete();
            Flash::success('Modelo deletado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return view('mail_model.delete');
        }

        return view('mail_model.delete');
    }
}
