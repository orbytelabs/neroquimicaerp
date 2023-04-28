<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankAccounts;
use App\Http\Requests\StoreBankAccounts;
use App\Http\Requests\UpdateBankAccounts;
use App\Models\BankAccountTransations;

class BankAccountsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de contas bancarias (possivelmente um datatable)
        $accounts = BankAccounts::selectRaw('sys_bank_accounts.*, sum(bt.bank_account_transation_value) as total')
        ->leftJoin('bank_account_transations as bt', 'sys_bank_accounts.id_bank_account', '=', 'bt.id_bank_account')
	->where('bt.deleted_at', '=',NULL)
        ->groupBy('sys_bank_accounts.id_bank_account')
        ->groupBy('sys_bank_accounts.bank_account_number')
        ->groupBy('sys_bank_accounts.bank_account_agency')
        ->groupBy('sys_bank_accounts.bank_account_desc')
        ->groupBy('sys_bank_accounts.bank_account_name')
        ->groupBy('sys_bank_accounts.bank_account_transfertax')
        ->groupBy('sys_bank_accounts.bank_account_withdrawtax')
        ->groupBy('sys_bank_accounts.bank_account_maintenance')
        ->groupBy('sys_bank_accounts.bank_account_wallet')
        ->groupBy('sys_bank_accounts.bank_account_code')
        ->groupBy('sys_bank_accounts.created_at')
        ->groupBy('sys_bank_accounts.updated_at')
        ->groupBy('sys_bank_accounts.deleted_at')
        ->get()->toArray();
        
        return view("banks_accounts.index", compact('accounts')); // retornar para a index de BankAccounts
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("banks_accounts.create");
    }

    public function store(StoreBankAccounts $request){
        $input = $request->all();

        try{
            $bankAccounts = BankAccounts::create($input);
        }
        catch(Exception $e){
            return redirect(route("banks_accounts.create", $input));
        }


        return view("banks_accounts.create");
    }

    public function edit($bank_account_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $account = BankAccounts::find($bank_account_id);

        return view("banks_accounts.edit", compact('account'));
    }

    public function update(UpdateBankAccounts $request, $bank_account_id){
        $input = $request->all();
        $account = BankAccounts::find($bank_account_id);

        try{
            $account->update($input);
        }
        catch(Exception $e){
            return redirect(route("banks_accounts.edit", $input));
        }

        return view("banks_accounts.edit", compact('account'));
    }

    public function destroy($bank_account_id){
        $bankAccounts = BankAccounts::find($bank_account_id);

        try{
            $bankAccounts->delete();
        }
        catch(Exception $e){
            //return view('banks_accounts.delete');
        }

        //return view('banks_accounts.delete');
    }

    public function getBank(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = BankAccounts::selectRaw('id_bank_account as id, bank_account_name as name')
        ->whereRaw('bank_account_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }

    public function show($id){
        return BankAccounts::find($id);
    }

    public function newTransfer(Request $request){
        $input = $request->all();

        $description = 'Transferencia entre contas';

        if($input['transfer_description'])
            $description = $input['transfer_description'];

        BankAccountTransations::create([
            'bank_account_transation_description' => $description,
            'bank_account_transation_date' => date('Y-m-d H:i:s'),
            'bank_account_transation_value' => (-1 * $input['transfer_value']),
            'bank_account_transation_type' => 2,
            'id_bank_account' => $input['transfer_origen'],
        ]);

        BankAccountTransations::create([
            'bank_account_transation_description' => $description,
            'bank_account_transation_date' => date('Y-m-d H:i:s'),
            'bank_account_transation_value' => $input['transfer_value'],
            'bank_account_transation_type' => 1,
            'id_bank_account' => $input['transfer_destiny'],
        ]);
    }
}
