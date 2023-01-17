<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashbookRegisters;
use App\Models\Cashbooks;
use App\Models\Billets;
use App\Models\Checks;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\BankAccountTransations;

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

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("cashbook_register.create");
    }

    public function store(Request $request, $id){
        $input = $request->all();
        $input['id_cashbook'] = $id;

        $total = CashbookRegisters::selectRaw('sum(cashbook_register_value) as total')
        ->where('id_cashbook', $id)->first();

        $Cashbooks = Cashbooks::find($id);
        $rest = $Cashbooks->cashbook_value;
        
        if($input['type'] == 'check'){
            $input['id_check'] = $input['id_document'];
            $check = Checks::find($input['id_document']);
            $check->check_status = 1;

            $input['cashbook_register_value'] = $check->check_value;
        }
        else if($input['type'] == 'billet'){
            $input['id_billet'] = $input['id_document'];
            $billet = Billets::find($input['id_document']);
            $billet->billet_status = 1;

            $input['cashbook_register_value'] = $billet->billet_value;
        }
        else{
            if($total->total != null)
                $rest -= $total->total;

            if($rest < $input['cashbook_register_value'])
                $input['cashbook_register_value'] = $rest;
        }
        
        try{
            if($input['cashbook_register_value'] > 0){
                $register = CashbookRegisters::create($input);
                $rest -= $input['cashbook_register_value'];

                BankAccountTransations::create([
                    'bank_account_transation_description' => $Cashbooks->cashbook_description,
                    'bank_account_transation_date' => $input['cashbook_register_paymentday'],
                    'bank_account_transation_value' => ($Cashbooks->cashbook_type == 0 ? $input['cashbook_register_value'] : ($input['cashbook_register_value'] * -1)),
                    'bank_account_transation_type' => $Cashbooks->cashbook_type,
                    'id_bank_account' => $input['id_bank_account'],
                    'id_cashbook_register' => $register->id_cashbook_register,
                ]);

                if($input['type'] == 'check')
                    $check->save();
                else if($input['type'] == 'billet')
                    $billet->save();

                if($rest <= 0 && $Cashbooks->id_purchase_order){ // caso o pagamento tenha sido finalizado, passa a etapa da compra de produto.
                    $PurchaseOrder = PurchaseOrder::find($Cashbooks->id_purchase_order);
                    $PurchaseRequest = PurchaseRequest::find($PurchaseOrder->id_purchase_request);

                    if($PurchaseRequest->purchase_request_status < 5){
                        $PurchaseRequest->purchase_request_status = 5;
                        $PurchaseRequest->save();
                    }
                }
            }
        }
        catch(Exception $e){
            return false;
        }
    }

    public function destroy($register_id){
        $register = CashbookRegisters::find($register_id);
        $Cashbooks = Cashbooks::find($register->id_cashbook);

        if($Cashbooks->id_purchase_order){
            $PurchaseOrder = PurchaseOrder::find($Cashbooks->id_purchase_order);
            $PurchaseRequest = PurchaseRequest::find($PurchaseOrder->id_purchase_request);
            
            if($PurchaseRequest->purchase_request_status == 5){
                $total = CashbookRegisters::selectRaw('sum(cashbook_register_value) as total')
                ->where('id_cashbook', $register->id_cashbook)->first();
    
                $rest = $Cashbooks->cashbook_value - $total->total;
                $rest += $register->cashbook_register_value;
    
                if($rest > 0){
                    $PurchaseRequest->purchase_request_status = 4;
                    $PurchaseRequest->save();
                }
            }
        }

        try{
            BankAccountTransations::where('id_cashbook_register', $register->id_cashbook_register)->delete();
            $Check = Checks::find($register->id_check);
            $billet = Billets::find($register->id_billet);
            if($Check){
                $Check->check_status = 0;
                $Check->save();
            }
            if($billet){
                $billet->billet_status = 0;
                $billet->save();
            }
            $register->delete();
        }
        catch(Exception $e){
            return false;
        }
    }

}
