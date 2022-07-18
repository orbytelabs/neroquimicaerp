<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreContract;
use App\Http\Requests\UpdateContract;
use App\Models\Contract;
use App\Models\Clients;

class ContractsController extends Controller
{
    public function create(){
        // tela de cadastro
        $clients = Clients::all();
        return view('contracts.create', compact('clients'));
    }
    public function index()
    {
        return view('contracts.index');
    }
    public function billings()
    {
        return view('contracts.billings');

    }
    public function edit($id_contact){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $contracts = Contract::selectRaw('sys_contracts.id_contract,sys_contracts.contract_file,sys_contracts.value_month_contract,sys_contracts.contract_expiration, sys_clients.client_name as name')
        ->join('sys_clients', 'sys_clients.id_client', '=', 'sys_contracts.id_client')
        ->where('id_contract', $id_contact)->first();

        return view("contracts.edit", compact('contracts'));
    }

    public function list(Request $request){

        $contracts = Contract::selectRaw('sys_contracts.id_contract,sys_contracts.value_month_contract,sys_contracts.contract_expiration, sys_clients.client_name as name')
        ->join('sys_clients', 'sys_clients.id_client', '=', 'sys_contracts.id_client')
        ->where('sys_contracts.id_status', 1)
        ->get();



        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($contracts),
            "recordsFiltered" => count($contracts),
            'data' => $contracts,
        ];

        return $table;
    }

    public function closeContract(UpdateContract $request, $id_contract)
    {   
            $contract = Contract::find($id_contract);
            
            try{
                $contract->id_status = 0;
                $contract->update($contract);
            }catch(Exception $e){
                return redirect(route("contracts.index"));
            }

            return view('contracts.index');
    

    }


    public function store(StoreContract $request){

        $contracts = $request->all();
        //verificar se prencheu os campos
        $client = Clients::find($contracts['id_client']);

         // subir imagem do usuario.
        if($request->hasFile('contract_file')){
                $file = $request->file('contract_file');
                $ext= '.' . $file->getClientOriginalExtension();
                $new_name = $client['id_client'].'-'. $this->removeCaracterEspecial($client['client_name']).'-'.$contracts['contract_expiration'].$ext;
                $destinationPath = public_path().'/uploads/contracts' ;
                $file->move($destinationPath, $new_name);
                $contracts['contract_file'] = $new_name;
        }
        
       try{
            $contract = Contract::create($contracts);
        }
        catch(Exception $e){
        }

        return view("contracts.index");
    }   



    public function update(Request $request, $id_contract){

        $contracts = $request->all();
        //verificar se prencheu os campos

        $client = Clients::find($contracts['clients']);

         // subir imagem do usuario.
        if($request->hasFile('contract_file')){
            $files = $request->file('contract_file');
            $arquivos='';
            $virgula='';
            $i=1;
            foreach($files as $file){
                if($i !==1){$virgula=',';}
                $ext= '.' . $file->getClientOriginalExtension();
                $new_name = $client['id_client'].'-'. $this->removeCaracterEspecial($client['client_name']).'-'.$i.'-'.$contracts['contract_expiration'].$ext;
                $destinationPath = public_path().'/uploads/contracts' ;
                $file->move($destinationPath, $new_name);
                $arquivos .= $virgula . $new_name;
                $i++;
            }
            $contracts['contract_file'] = $arquivos;
        }
       // if(empty($contracts['contract_file'])){
       //   echo'Nenhum arquivo enviado!';
       //}
        try{
            $contract->update($contracts);
        }
        catch(Exception $e){
            return false;
        }

        return view("contracts.index");

    }
    
    public function getContract($id){



    }


    private function removeCaracterEspecial($texto='',$minusculo=false,$sub=''){
        $texto=str_replace(",","",$texto);
        //$texto= str_replace(" ",$sub,preg_replace("/&([a-z])[a-z]+;/i", "$1", htmlentities(trim($texto))));
        if($minusculo){
            return strtolower($texto);
        }else{
            return $texto;
        }
    }

    
}
