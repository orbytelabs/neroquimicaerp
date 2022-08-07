<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cashbooks;
use App\Models\CashbookRegisters;
use Auth;
use DB;

class FinancialController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        return view("financial.calendar"); // retornar para a index de users
    }

    public function getEvents(Request $request){
        $Cashbooks = Cashbooks::all();
        $Events = [];

        foreach($Cashbooks as $index => $cashbook){
            $CashbookRegisters = null;
            $event = array(
                'title' => $cashbook->cashbook_title,
                'start' => date('c', strtotime($cashbook->cashbook_date)),
                'className' => $cashbook->cashbook_type == 0 ? 'bg-succes' : 'bg-danger'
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
}
