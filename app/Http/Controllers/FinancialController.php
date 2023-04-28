<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cashbooks;
use App\Models\Billets;
use App\Models\Checks;
use App\Models\Sales;
use App\Models\PurchaseOrder;
use App\Models\CashbookRegisters;
use App\Models\BankAccountTransations;
use Auth;
use URL;
use DB;

class FinancialController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        return view("financial.index"); // retornar para a index de users
    }

    public function calendar(){
        return view("financial.calendar"); // retornar para a index de users
    }

    public function editCashbook($id){
        $financial = Cashbooks::selectRaw('sys_cashbooks.*, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as cashbook_date_f')
        ->where('id_cashbook', $id)->first();

        if($financial->id_sale){
            $sales = Sales::selectRaw('client_name, sale_code')
            ->join('sys_clients as c', 'sys_sales.id_client', '=', 'c.id_client')
            ->where('id_sale', $financial->id_sale)->first();

            $financial->client_name = $sales->client_name;
            $financial->sale_code = $sales->sale_code;
        }
        else if($financial->id_purchase_order){
            $purchase = PurchaseOrder::selectRaw('p.provider_corporate_name')
            ->join('sys_purchase_budgets as pb', 'sys_purchase_orders.id_purchase_budget', '=', 'pb.id_purchase_budget')
            ->join('sys_providers as p', 'pb.id_provider', '=', 'p.id_provider')
            ->where('id_purchase_order', $financial->id_purchase_order)
            ->first();

            $financial->provider_name = $purchase->provider_corporate_name;
        }
        
        $checks = Checks::selectRaw('sys_checks.*, DATE_FORMAT(check_maxdate, "%d/%m/%Y") as check_maxdate_f')
        ->where('id_cashbook', $id)->get()->toArray();

        $billets = Billets::selectRaw('sys_billets.*, DATE_FORMAT(billet_maxdate, "%d/%m/%Y") as billet_maxdate_f')
        ->where('id_cashbook', $id)->get()->toArray();

        $total = CashbookRegisters::selectRaw('sum(cashbook_register_value) as total')
        ->where('id_cashbook', $id)->first();
        $financial->cashbook_value_rest = $financial->cashbook_value;
        if($total->total != null)
            $financial->cashbook_value_rest =  $financial->cashbook_value - $total->total;

        return view('financial.edit', compact('financial', 'checks', 'billets'));
    }

    public function checks(Request $request){
        return view("financial.checks"); // retornar para a index de users
    }

    public function editCashbookStore(Request $request){
        $input = $request->all();

        $Cashbook = Cashbooks::find($input['id_cashbook']);

        $Cashbook->cashbook_description = $input['cashbook_description'];
        $Cashbook->cashbook_value = str_replace(',','.',str_replace('.','',str_replace('-','',str_replace('R$', '', $input['cashbook_value']))));
        $Cashbook->cashbook_date = $input['cashbook_date'];

        $Cashbook->save();

        return true;
    }

    public function list(Request $request){
        $cashbooks = Cashbooks::
        selectRaw('sys_cashbooks.*, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_cashbooks.created_at, "%d/%m/%Y") as date_format_create, (NOW()-sys_cashbooks.cashbook_date) as diff' )
        ->selectRaw('
            CASE
                WHEN sys_cashbooks.id_sale is not null then ssi.sale_invoice_number
                WHEN sys_cashbooks.id_purchase_order is not null then spi.purchase_invoice_number
                WHEN sys_cashbooks.id_invoice_service is not null then sis.invoice_service_number
                ELSE ""
            END as nf_id
        ')
        ->selectRaw('
            CASE
                WHEN sys_cashbooks.id_sale is not null then ssi.sale_invoice_pdf
                ELSE ""
            END as nf_pdf
        ')
        ->leftJoin('sys_sale_invoice as ssi', 'sys_cashbooks.id_sale', '=', 'ssi.id_sale')
        ->leftJoin('sys_purchase_invoice as spi', 'sys_cashbooks.id_purchase_order', '=', 'spi.id_purchase_order')
        ->leftJoin('sys_invoice_service as sis', 'sys_cashbooks.id_invoice_service', '=', 'sis.id_invoice_service')
        ->groupBy('sys_cashbooks.id_cashbook')
        ->orderBy('diff', 'ASC')->get()->toArray();
        foreach($cashbooks as $index => $r){
            $CashbookRegisters = CashbookRegisters::selectRaw('SUM(cashbook_register_value) as total')->where('id_cashbook', $r['id_cashbook'])->first();
            if($CashbookRegisters->total >= $r['cashbook_value'] && $r['cashbook_value'] != 0){
                $CashbookRegistersD = CashbookRegisters::selectRaw('DATE_FORMAT(cashbook_register_paymentday, "%d/%m/%Y") as paymentdate')->where('id_cashbook', $r['id_cashbook'])->orderBy('cashbook_register_paymentday', 'desc')->first()->toArray();
                $cashbooks[$index]['data_quitacao'] = $CashbookRegistersD['paymentdate'];
                $cashbooks[$index]['status'] = 'Quitado';
            }
            elseif($r['cashbook_value'] == 0){
                $cashbooks[$index]['data_quitacao'] = $cashbooks[$index]['date_format'];
                $cashbooks[$index]['status'] = 'Quitado';
            }
            elseif($CashbookRegisters->total > 0 && $CashbookRegisters->total < $r['cashbook_value']){
                $cashbooks[$index]['data_quitacao'] = null;
                $cashbooks[$index]['status'] = 'Quitação parcial';

                if(date('Y-m-d', strtotime($r['cashbook_date'])) < date('Y-m-d')){
                    $cashbooks[$index]['status'] = 'Quitação parcialA';
                }

            }
            else{
                $cashbooks[$index]['data_quitacao'] = null;
                $cashbooks[$index]['status'] = 'Em aberto';

                if(date('Y-m-d', strtotime($r['cashbook_date'])) < date('Y-m-d')){
                    $cashbooks[$index]['status'] = 'Em abertoA';
                }
            }
       }
        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($cashbooks),
            "recordsFiltered" => count($cashbooks),
            'data' => $cashbooks,
        ];

        return $table; // retornar para a list
    }


    public function listChecks(Request $request){
        $checks = Checks::selectRaw('sys_checks.*, DATE_FORMAT(sys_checks.check_maxdate, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_checks.created_at, "%d/%m/%Y") as date_format_create, DATE_FORMAT(sys_checks.updated_at, "%d/%m/%Y") as date_format_updated')->get()->toArray();
        
        foreach($checks as $index => $c){
            $checks[$index]['vinculos'] = null;
            $registers = CashbookRegisters::selectRaw('DATE_FORMAT(cashbook_register_paymentday, "%d/%m/%Y") as data_baixa')->where('id_check', $c['id_check'])->first();
            if(isset($registers)){
                $registers->toArray();
                $checks[$index]['data_baixa'] = $registers['data_baixa'];
            }else{
                $checks[$index]['data_baixa'] = null;
            }

            if(isset($c['id_purchase_order'])){
                $checks[$index]['vinculos'] .= 'OC:'.$c['id_purchase_order'].' <br />';
            }
            if(isset($c['id_sale'])){
                $checks[$index]['vinculos'] .= 'OC:'.$c['id_sale'].' <br />';
            }
            $checks[$index]['vinculos'] .= '<a href="/financial/cashbooks/'.$c['id_cashbook'].'/edit">Lançamento: '.$c['id_cashbook'].' </a><br />';
        }

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($checks),
            "recordsFiltered" => count($checks),
            'data' => $checks,
        ];

        return $table; // retornar para a list
    }

    public function getEvents(Request $request){
        $Cashbooks = Cashbooks::all();
        $Events = [];

        foreach($Cashbooks as $index => $cashbook){
            $CashbookRegisters = null;
            $event = array(
                'title' => $cashbook->cashbook_title,
                'start' => date('c', strtotime($cashbook->cashbook_date)),
                'url' => 'cashbooks/'.$cashbook->id_cashbook.'/edit',
                'className' => $cashbook->cashbook_type == 0 ? 'bg-success' : 'bg-danger'
            );  

            //Pega pagamentos
            $CashbookRegisters = CashbookRegisters::selectRaw('SUM(cashbook_register_value) as total')->where('id_cashbook', $cashbook->id_cashbook)->first();
            
            if(isset($CashbookRegisters->total)){
                if($CashbookRegisters->total >= $cashbook->cashbook_value){
                    $event['className'] = 'bg-info';
                }
                if($CashbookRegisters->total < $cashbook->cashbook_value){
                    $cashbook->cashbook_type == 0 ? $event['className'] = 'bg-primary' : $event['className'] = 'bg-warning' ;
                }
            }
            
            array_push($Events, $event);
        }
        
        return $Events;
    }

    public function storeCashbook(Request $request){
        $input = $request->all();
        if(isset($input['cashbook_paymentinfotype']) ){
            $input['cashbook_paymentinfo'] = 1;
        }else{
            $input['cashbook_paymentinfo'] = 0;
        }

        if(isset($input['cashbook_type']) == 0 ){
            $input['cashbook_title'] = 'R$ '.number_format($input['cashbook_value'],2,',','.'). ' MANUAL';
        }else{
            $input['cashbook_title'] = '-R$ '.number_format($input['cashbook_value'],2,',','.'). ' MANUAL';
        }

        if(isset($input['cashbook_recurrencetime']) ){
            $input['cashbook_recurrence'] = 1;
            $rest = $input['cashbook_recurrencetime']-1;
            $count = $input['cashbook_recurrencetime'];
            $date = $input['cashbook_date'];
            
            for($a = 0; $a < $count; $a++){
                $input['cashbook_date'] = date('Y-m-d H:i:s', strtotime($date.' + '.$rest.' months'));
                $rest = $rest - 1;

                Cashbooks::create($input) ;
            }
        }else{
            $input['cashbook_recurrence'] = 0;
            Cashbooks::create($input) ;
        }
        
        return true;
    }

    public function getCashbook(Request $request){
        $input = $request->all();

        $cashbook = Cashbooks::find($input['id_cashbook'])->toArray();
        $cashbook['cashbook_date'] = date('Y-m-d', strtotime($cashbook['cashbook_date']));
        return $cashbook;
    }

    public function getAllCashbook(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';
    
        $data = Cashbooks::selectRaw('id_cashbook as id, cashbook_title as name, cashbook_description as description, cashbook_type as type')
        ->whereRaw('cashbook_title like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }

    public function removeCashbook(Request $request, $id){
        $input = $request->all();

        Cashbooks::find($id)->delete();
        Checks::where('id_cashbook',$id)->delete();
        Billets::where('id_cashbook',$id)->delete();
        CashbookRegisters::where('id_cashbook',$id)->delete();

        return true;
    }

    public function removeChecks(Request $request, $id){
        $input = $request->all();

        $check = Checks::find($id);
        
        $cashbookRegister = CashbookRegisters::where('id_check',$id)->get();

        $cashbook = Cashbooks::where('id_cashbook', $check->id_cashbook)->first();
        

        if($cashbook->cashbook_type == 0){
            foreach($cashbookRegister as $key => $value){
                BankAccountTransations::create([
                    'bank_account_transation_description' => 'Estorno referente ao cancelamento do cheque numero: '.$check->check_number,
                    'bank_account_transation_date' => date('Y-m-d H:i:s'),
                    'bank_account_transation_value' => (-1 * $check->check_value),
                    'bank_account_transation_type' => 1,
                    'id_bank_account' => $value->id_bank_account,
                ]);
                $value->delete();
            }
           
        }elseif($cashbook->cashbook_type == 1){
            foreach($cashbookRegister as $key => $value){
                BankAccountTransations::create([
                    'bank_account_transation_description' => 'Estorno referente ao cancelamento do cheque numero: '.$check->check_number,
                    'bank_account_transation_date' => date('Y-m-d H:i:s'),
                    'bank_account_transation_value' =>  $check->check_value,
                    'bank_account_transation_type' => 2,
                    'id_bank_account' => $value->id_bank_account,
                ]);
                $value->delete();
            }
        }
        $check->delete();
        $cashbook->delete(); 
        return true;
    }

    public function StoreCheck(Request $request){
        $input = $request->all();
        
        $check = [
            'check_number' => $input['check_number'],
            'check_value' => $input['check_value'],
            'check_crossed' => isset($input['check_crossed'])? $input['check_crossed'] : 0,
            'check_nominal' => isset($input['check_nominal'])? $input['check_nominal'] : 0,
            'check_person_name' => isset($input['check_person_name'])? $input['check_person_name'] : null,
            'check_maxdate' => $input['check_maxdate'],
            'check_status' =>  0,
            'id_cashbook' => $input['id_cashbook']
        ];
        
        if(isset($input['check_status'])){
            $check['check_status'] =  1;
        }

        if(!isset($input['id_cashbook'])){
            $cashbook = [
                'cashbook_title' => ($input['cashbook_type'] == 0)? 'R$ '. $input['check_value']. ' CHECK MANUAL': '-R$ '. $input['check_value']. ' CHECK MANUAL',
                'cashbook_description' => 'Movimentação do check número: '.$input['check_number'],
                'cashbook_type' => $input['cashbook_type'],
                'cashbook_date' => $input['check_maxdate'],
                'cashbook_value' => $input['check_value'],
                'cashbook_recurrence' => 0,
                'cashbook_recurrencetime' => null,
                'cashbook_paymentinfo' => 0,
                'cashbook_paymentinfotype' => null,
                'cashbook_pixkey' => null,
                'cashbook_pibank' => null,
            ];
            $cashbookNew = Cashbooks::create($cashbook);
            $check['id_cashbook'] = $cashbookNew->id_cashbook;
        }
        Checks::create($check);
        
    }

    public function editChecks($id){
        return Checks::find($id);
    }

    public function editCheckStore(Request $request,$id){
        $input = $request->all();

        $check = checks::find($id);
        $check->check_number = $input['check_number'];
        $check->check_maxdate = $input['check_maxdate'];
        $check->check_value = $input['check_value'];
        
        if(isset($input['check_crossed'])){
            $check->check_crossed = 1;
        }else{
            $check->check_crossed = 0;
        }
        if(isset($input['check_nominal'])){
            $check->check_nominal = 1;
            $check->check_person_name = $input['check_person_name'];
        }else{
            $check->check_nominal = 0;
            $check->check_person_name = "";
        }

        $check->save();
    }

    public function billets(Request $request){
        return view("financial.billets"); // retornar para a index de users
    }

    public function listBillets(Request $request){
        $billets = Billets::selectRaw('sys_billets.*, DATE_FORMAT(sys_billets.billet_maxdate, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_billets.created_at, "%d/%m/%Y") as date_format_create, DATE_FORMAT(sys_billets.updated_at, "%d/%m/%Y") as date_format_updated')->get()->toArray();
        
        foreach($billets as $index => $c){
            $billets[$index]['vinculos'] = null;
            $registers = CashbookRegisters::selectRaw('DATE_FORMAT(cashbook_register_paymentday, "%d/%m/%Y") as data_baixa')->where('id_billet', $c['id_billet'])->first();
            if(isset($registers)){
                $registers->toArray();
                $billets[$index]['data_baixa'] = $registers['data_baixa'];
            }else{
                $billets[$index]['data_baixa'] = null;
            }

            if(isset($c['id_purchase_order'])){
                $billets[$index]['vinculos'] .= 'OC:'.$c['id_purchase_order'].' <br />';
            }
            if(isset($c['id_sale'])){
                $billets[$index]['vinculos'] .= 'OC:'.$c['id_sale'].' <br />';
            }
            $billets[$index]['vinculos'] .= '<a href="/financial/cashbooks/'.$c['id_cashbook'].'/edit">Lançamento: '.$c['id_cashbook'].' </a><br />';
        }

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($billets),
            "recordsFiltered" => count($billets),
            'data' => $billets,
        ];

        return $table; // retornar para a list
    }

    public function removeBillets(Request $request, $id){
        $input = $request->all();

        $billet = Billets::find($id);
        
        $cashbookRegister = CashbookRegisters::where('id_billet',$id)->get();

        $cashbook = Cashbooks::where('id_cashbook', $billet->id_cashbook)->first();

        if($cashbook->cashbook_type == 0){
            foreach($cashbookRegister as $key => $value){
                BankAccountTransations::create([
                    'bank_account_transation_description' => 'Estorno referente ao cancelamento do cheque numero: '.$billet->billet_number,
                    'bank_account_transation_date' => date('Y-m-d H:i:s'),
                    'bank_account_transation_value' => (-1 * $billet->billet_value),
                    'bank_account_transation_type' => 1,
                    'id_bank_account' => $value->id_bank_account,
                ]);
                $value->delete();
            }
           
        }elseif($cashbook->cashbook_type == 1){
            foreach($cashbookRegister as $key => $value){
                BankAccountTransations::create([
                    'bank_account_transation_description' => 'Estorno referente ao cancelamento do cheque numero: '.$billet->billet_number,
                    'bank_account_transation_date' => date('Y-m-d H:i:s'),
                    'bank_account_transation_value' =>  $billet->billet_value,
                    'bank_account_transation_type' => 2,
                    'id_bank_account' => $value->id_bank_account,
                ]);
                $value->delete();
            }
        }
        $billet->delete();
        $cashbook->delete(); 
        return true;
    }

    public function editBillets($id){
        return Billets::find($id);
    }

    public function editBilletStore(Request $request,$id){
        $input = $request->all();

        $billet = Billets::find($id);
        $billet->billet_number = $input['billet_number'];
        $billet->billet_maxdate = $input['billet_maxdate'];
        $billet->billet_value = $input['billet_value'];
        $billet->billet_payer = $input['billet_payer'];
        $billet->billet_number_barcode = $input['billet_number_barcode'];
        $billet->billet_recipient = $input['billet_recipient'];
        
        $billet->save();
    }

    public function StoreBillet(Request $request){
        $input = $request->all();
        
        $billet = [
            'billet_number' => $input['billet_number'],
            'billet_value' => $input['billet_value'],
            'billet_payer' => $input['billet_payer'],
            'billet_recipient' => $input['billet_recipient'],
            'billet_number_barcode' => $input['billet_number_barcode'],
            'billet_maxdate' => $input['billet_maxdate'],
            'billet_status' =>  0,
            'id_cashbook' => $input['id_cashbook']
        ];
        
        if(isset($input['billet_status'])){
            $billet['billet_status'] =  1;
        }

        if(!isset($input['id_cashbook'])){
            $cashbook = [
                'cashbook_title' => ($input['cashbook_type'] == 0)? 'R$ '. $input['billet_value']. ' BOLETO MANUAL': '-R$ '. $input['billet_value']. ' BOLETO MANUAL',
                'cashbook_description' => 'Movimentação do Boleto número: '.$input['billet_number'],
                'cashbook_type' => $input['cashbook_type'],
                'cashbook_date' => $input['billet_maxdate'],
                'cashbook_value' => $input['billet_value'],
                'cashbook_recurrence' => 0,
                'cashbook_recurrencetime' => null,
                'cashbook_paymentinfo' => 0,
                'cashbook_paymentinfotype' => null,
                'cashbook_pixkey' => null,
                'cashbook_pibank' => null,
            ];
            $cashbookNew = Cashbooks::create($cashbook);
            $billet['id_cashbook'] = $cashbookNew->id_cashbook;
        }
        billets::create($billet);
        
    }
}
