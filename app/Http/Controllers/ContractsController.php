<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreContract;
use App\Http\Requests\UpdateContract;
use App\Models\Contract;
use App\Models\ContractFile;
use App\Models\ContractExpense;
use App\Models\Clients;
use DateTime;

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
    public function billings($id_contract)
    {
        $contracts = Contract::selectRaw('sys_contracts.id_contract,sys_contracts.value_month_contract,sys_contracts.contract_expiration, sys_clients.client_name as name')
        ->join('sys_clients', 'sys_clients.id_client', '=', 'sys_contracts.id_client')
        ->where('id_contract', $id_contract)->first();


        $input = DateTime::createFromFormat('Y-m-d H:i:s', $contracts->contract_expiration);
        $out = new DateTime();
        $qty_months = $input->diff($out)->m;

        $expenses = ContractExpense::where('id_contract', $contracts->id_contract)->get()->toArray();

        return view('contracts.billings',  compact('contracts', 'qty_months', 'expenses'));

    }
    public function edit($id_contract){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $contracts = Contract::selectRaw('sys_contracts.id_contract, sys_contracts.value_month_contract, sys_contracts.contract_expiration, sys_clients.client_name as name')
        ->join('sys_clients', 'sys_clients.id_client', '=', 'sys_contracts.id_client')
        ->where('sys_contracts.id_contract', $id_contract)->first();

        $files = ContractFile::where('id_contract', $id_contract)->get()->toArray();

        return view("contracts.edit", compact('contracts', 'files'));
    }

    public function list(Request $request){

        $contracts = Contract::selectRaw('sys_contracts.id_contract, sys_contracts.id_status, sys_contracts.value_month_contract, DATE_FORMAT(sys_contracts.contract_expiration, "%d/%m/%Y") as expiration_date, sys_clients.client_name as name')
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

    public function closeContract(Request $request, $id_contract)
    {   
        $contract = Contract::find($id_contract);
            
        try{
            $contract->delete();
        }catch(Exception $e){
            return redirect(route("contracts.index"));
        }

        return view('contracts.index');
    }

    public function closeDocument(Request $request, $id_document)
    {   
        $documents = ContractFile::find($id_document);
        $id_contract = $documents->id_contract;
        
        try{
            if(unlink(public_path().'/uploads/contracts/'.$documents->contract_file)){
                $documents->delete();
            }
        }catch(Exception $e){
            return redirect(route("contracts.index"));
        }
    }


    public function store(Request $request){

        $contracts = $request->all();
        //verificar se prencheu os campos
        $client = Clients::find($contracts['id_client']);
         //Data de contrato
         $contracts['contract_expiration'] = date('Y-m-d H:i:s', strtotime("+".$contracts['contract_expiration']." months",strtotime(date('Y-m-d H:i:s'))));
         // subir contrato
         if($request->hasFile('contract_file')){
            $file = $request->file('contract_file');
            $new_name = $client['id_client'].'-'. $this->removeCaracterEspecial($client['client_name']).'-'.date('d-m-Y',strtotime($contracts['contract_expiration'])).'-'.substr(md5(date('Y-m-d H:i:s')), 0, 5).'.pdf';
            str_replace(' ', '', $new_name); 
            $destinationPath = public_path()."/uploads/contracts/";
            $file->move($destinationPath, $new_name);
            // $upload = $request->contract_file->storeAs('/uploads/contracts', $new_name);
            // dd($upload);
        }
        
        try{
            if($request->hasFile('contract_file')){
                // dd($contracts);
                $contract = Contract::create($contracts);

                ContractFile::create([
                    'id_contract' => $contract->id_contract,
                    'contract_file' => $new_name,
                    'status' => 1,
                ]);
            }
        }
        catch(Exception $e){
        }

        return view("contracts.index");
    }   

    public function update(Request $request, $id_contract){
        $contracts = $request->all();
        $contract = Contract::find($id_contract);
        
            try{
                $contract->update($contracts);
             }
            catch(Exception $e){
                return false;
            }

        return view("contracts.index");
    }
    
    public function renewContract(Request $request, $id_contract){

        $contracts = $request->all();
        $contract = Contract::find($id_contract);
        $client  = Clients::find($contract->id_client);
        $mouth_value = $contract->value_month_contract;



        if($request->hasFile('contract_file')){
            $file = $request->file('contract_file');
            $new_name = $client['id_client'].'-'. $this->removeCaracterEspecial($client['client_name']).'-'.$contracts['contract_expiration'].'-'.substr(md5(date('Y-m-d H:i:s')), 0, 5).'.pdf';
            $destinationPath = public_path().'/uploads/contracts';
            $file->move($destinationPath, $new_name);
        }
            try{

                if($request->hasFile('contract_file')){
                    ContractFile::create([
                        'id_contract' => $contract->id_contract,
                        'contract_file' => $new_name,
                        'status' => 1,
                    ]);
                }
                if($contracts['value_month_contract']){

                    $contracts['value_month_contract'] = $mouth_value;
                }
                if($contracts['contract_expiration']){
                    
                    $contracts['contract_expiration'] = date('Y-m-d H:i:s', strtotime("+".$contracts['contract_expiration']." months",strtotime($contract->contract_expiration)));
                }
                $contract->update($contracts);
            }
            catch(Exception $e){
                return false;
            }

        return view("contracts.index");
    }

    public function billingsStore(Request $request, $id_contract)
    {
        $Contract = Contract::find($id_contract);
        $expenses = $request->all();
        try{

            if(isset($expenses['name_expense_service'])){

                foreach($expenses['name_expense_service'] as $index => $data){
              
                        ContractExpense::create([
                        'id_contract' => $Contract->id_contract,
                        'name_expense_service' => $expenses['name_expense_service'][$index],
                        'value_expense' =>  $expenses['value'][$index],
                        'date_expense' =>  $expenses['date_expense'][$index],
                        ]);
                }
            } 
            if(isset($expenses['name_expense_product'])){
                foreach($expenses['name_expense_product'] as $index => $data){
              
                    ContractExpense::create([
                    'id_contract' => $Contract->id_contract,
                    'name_expense_service' => $expenses['name_expense_product'][$index],
                    'value_expense' =>  $expenses['value'][$index],
                    'date_expense' =>  $expenses['date_expense'][$index],
                    ]);
                }
            }
            

        
        } catch(Exception $e){
            DB::rollback();
        }
    }

    public function newFile(Request $request, $id){

        $Contract = Contract::find($id);
        $client = Clients::find($Contract->id_client);
        $contracts = $request->all();

        // subir contrato
        if($request->hasFile('contract_file')){
            $file = $request->file('contract_file');
            $new_name = $client['id_client'].'-'. $this->removeCaracterEspecial($client['client_name']).'-'.$contracts['contract_expiration'].'-'.substr(md5(date('Y-m-d H:i:s')), 0, 5).'.pdf';
            $destinationPath = public_path().'/uploads/contracts';
            $file->move($destinationPath, $new_name);

            try{
                $contractFile = ContractFile::create([
                    'id_contract' => $Contract->id_contract,
                    'contract_file' => $new_name,
                    'status' => 0,
                ]);

                return $contractFile->id_contract_file;
            } catch(Exception $e){
                DB::rollback();
            }
        }
    }

    public function changeMainFile(Request $request, $id){
        ContractFile::where('id_contract', $id)->update(['status' => 0]);
        $file = ContractFile::find($request->input('file_id'))->update(['status' => 1]);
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
