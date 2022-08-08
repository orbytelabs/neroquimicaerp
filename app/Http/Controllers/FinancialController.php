<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cashbooks;
use App\Models\Billets;
use App\Models\Checks;
use App\Models\CashbookRegisters;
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

    public function editCashbook(){
        return true; // retornar para a index de users
    }

    public function checks(Request $request){
        return view("financial.checks"); // retornar para a index de users
    }

    public function list(Request $request){
        $cashbooks = Cashbooks::selectRaw('sys_cashbooks.*, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_cashbooks.created_at, "%d/%m/%Y") as date_format_create')->get()->toArray();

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

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($checks),
            "recordsFiltered" => count($checks),
            'data' => $checks,
        ];

        return $table; // retornar para a list
    }

    public function listBillets(Request $request){
        $cashbooks = Cashbooks::selectRaw('sys_cashbooks.*, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as date_format_create')->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($cashbooks),
            "recordsFiltered" => count($cashbooks),
            'data' => $cashbooks,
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
                'url' => $cashbook->id_cashbook,
                'className' => $cashbook->cashbook_type == 0 ? 'bg-info' : 'bg-danger'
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

        if(isset($input['cashbook_type_r']) ){
            $input['cashbook_type'] = 0;
            $input['cashbook_title'] = 'R$ '.number_format($input['cashbook_value'],2,',','.'). ' MANUAL';
        }else{
            $input['cashbook_type'] = 1;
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

    public function removeCashbook(Request $request, $id){
        $input = $request->all();

        Cashbooks::find($id)->delete();
        Checks::where('id_cashbook',$id)->delete();
        Billets::where('id_cashbook',$id)->delete();
        CashbookRegisters::where('id_cashbook',$id)->delete();

        return true;
    }

}
