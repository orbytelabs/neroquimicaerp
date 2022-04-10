<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankAccountTransations;
use App\Http\Requests\StoreBankAccountTransations;
use App\Http\Requests\UpdateBankAccountTransations;

class BankAccountTransationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($bank_account_id){
        // puxar os dados necessarios para retornar junta da tela de contas bancarias (possivelmente um datatable)
        // $accounts = BankAccountTransations::all();
        return view("banks_accounts.index", compact('bank_account_id')); // retornar para a index de BanckAccounts
    }

    public function list($bank_account_id){
        $transations = BankAccountTransations::where('id_bank_account', $bank_account_id)->get()->toArray();

        return $transations;
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("banks_accounts.create");
    }

    public function store(StoreBankAccountTransations $request){
        $input = $request->all();

        try{
            $bankAccountTransations = BankAccountTransations::create($input);
        }
        catch(Exception $e){
            return redirect(route("banks_accounts.create", $input));
        }


        return view("banks_accounts.create");
    }

    public function edit($transation_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $account = BankAccountTransations::find($transation_id);

        return view("banks_accounts.edit", compact('account'));
    }

    public function update(UpdateBankAccountTransations $request, $transation_id){
        $input = $request->all();
        $bankAccountTransations = BankAccountTransations::find($transation_id);

        try{
            $bankAccountTransations->update($input);
        }
        catch(Exception $e){
            return redirect(route("banks_accounts.edit", $input));
        }

        return view("banks_accounts.edit", compact('bankAccountTransations'));
    }

    public function destroy($transation_id){
        $bankAccountTransations = BankAccountTransations::find($transation_id);

        try{
            $bankAccountTransations->delete();
        }
        catch(Exception $e){
            return view('banks_accounts.delete');
        }

        return view('banks_accounts.delete');
    }
}
