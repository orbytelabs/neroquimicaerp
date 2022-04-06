<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankAccounts;
use App\Requests\StoreBankAccounts;
use App\Requests\UpdateBankAccounts;

class BankAccountsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de contas bancarias (possivelmente um datatable)
        $accounts = BankAccounts::all();
        return view("banks-accounts.index", compact('accounts')); // retornar para a index de BanckAccounts
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("banks_accounts.create");
    }

    public function store(StoreBankAccount $request){
        $input = $request->all();
        
        try{
            $bankAccounts = BankAccounts::create($input);
            Flash::success('Conta bancaria criada com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("banks_accounts.create", $input));
        }
        

        return view("banks_accounts.create");
    }

    public function edit($bank_account_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        return view("banks_accounts.edit");
    }

    public function update(UpdateBankAccount $request, $bank_account_id){
        $input = $request->all();
        $bankAccounts = BankAccounts::find($bank_account_id);
        
        try{
            $bankAccounts = $bankAccounts::update($input);
            Flash::success('Conta bancaria atualizada com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("banks_accounts.edit", $input));
        }

        return view("banks_accounts.edit");
    }

    public function show($bank_account_id){
        $account = BankAccounts::find($bank_account_id);

        return view("banks_accounts.show", compact('account'));
    }

    public function destroy($bank_account_id){
        $bankAccounts = BankAccounts::find($bank_account_id);

        try{
            $bankAccounts->delete();
            Flash::success('Conta bancaria deletada com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return view('banks_accounts.delete');
        }

        return view('banks_accounts.delete');
    }
}
