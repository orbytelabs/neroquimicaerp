<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Auth;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $company = Company::find(1);
        return view('system_config.index', compact('company'));
    }

    public function update(Request $request, $id){
        $company = Company::find($id);
        $input = $request->all();
        //$input['client_cep'] =  str_replace("-", "", $input['client_cep']);

        
        try{
            $company->update($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($Client->id, 1);
        }
        catch(Exception $e){

        }
        

        return view('system_config.index', compact('company'));
    }
}
