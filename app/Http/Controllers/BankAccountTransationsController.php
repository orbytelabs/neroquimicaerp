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
        return view("transations.index", compact('bank_account_id')); // retornar para a index de BanckAccounts
    }

    public function list(Request $request, $bank_account_id){
        $transations = BankAccountTransations::
        selectRaw('id_bank_account_transation, DATE_FORMAT(bank_account_transation_date, "%d/%m/%Y") as custom_date')
        ->selectRaw('bank_account_transation_description, bank_account_transation_value, bank_account_transation_type')
        ->where('id_bank_account', $bank_account_id);

        $pre_data = $transations->get()->toArray();
        $data = $transations->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];

        return $table;
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("transations.create");
    }

    public function store(StoreBankAccountTransations $request){
        $input = $request->all();

        try{
            $bankAccountTransations = BankAccountTransations::create($input);
        }
        catch(Exception $e){
            return redirect(route("transations.create", $input));
        }


        return view("transations.create");
    }

    public function edit($transation_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $account = BankAccountTransations::find($transation_id);

        return view("transations.edit", compact('account'));
    }

    public function update(UpdateBankAccountTransations $request, $transation_id){
        $input = $request->all();
        $bankAccountTransations = BankAccountTransations::find($transation_id);

        try{
            $bankAccountTransations->update($input);
        }
        catch(Exception $e){
            return redirect(route("transations.edit", $input));
        }

        return view("transations.edit", compact('bankAccountTransations'));
    }

    public function destroy($transation_id){
        $bankAccountTransations = BankAccountTransations::find($transation_id);

        try{
            $bankAccountTransations->delete();
        }
        catch(Exception $e){
            return view('transations.delete');
        }

        return view('transations.delete');
    }
}
