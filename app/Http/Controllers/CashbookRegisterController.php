<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashbookRegisters;


class CashbookRegisterController extends Controller
{
    //

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de centro de custo (possivelmente um datatable)
        return view("cashbook_register.index"); // retornar para a index de users
    }

    public function list(Request $request, $id){
        $data = CashbookRegisters::selectRaw("sys_cashbook_registers.*, DATE_FORMAT(cashbook_register_paymentday, '%d/%m/%Y') as paymentday")
                                    ->selectRaw('cashbook_title, bank_account_name')
                                    ->join('sys_bank_accounts as ba', 'sys_cashbook_registers.id_bank_account', '=', 'ba.id_bank_account')
                                    ->join('sys_cashbooks as c', 'sys_cashbook_registers.id_cashbook', '=', 'c.id_cashbook')
                                    ->where('c.id_cashbook', $id);

        $pre_data = $data->get()->toArray();
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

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
        return view("cashbook_register.create");
    }

    public function store(Request $request){
        $input = $request->all();
        
        try{
            $register = CashbookRegisters::create($input);
        }
        catch(Exception $e){
            return false;
        }
    }

    public function destroy($cost_center_id){
        $register = CashbookRegisters::find($cost_center_id);

        try{
            $register->delete();
        }
        catch(Exception $e){
            return false;
        }
    }

}
