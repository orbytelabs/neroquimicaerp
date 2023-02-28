<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sped;
use App\Models\Company;
use Auth;
use App\Models\SaleInvoice;
use App\Models\Sales;
use App\Models\Cashbooks;
use App\Models\CashbookRegisters;
use App\Models\User;
use App\Models\BankAccounts;
use App\Models\PurchaseInvoice;
use App\Models\Products;
use App\Models\ProductionComposition;
use App\Models\InvoiceSingle;
use App\Models\InvoiceSingleProducts;
use App\Models\Verify;
use File;
use Response;
use DateTime;

class ReportController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewPrevision()
    {
        return view('report.form.prevision');
    }

    public function prevision(Request $request)
    {
        $input = $request->all();
        list($ano, $num_semana) = explode("-W", $input['semana']);
        $data = new DateTime();
        $data->setISODate($ano, $num_semana);

        $data_inicial = clone $data;
        $data_final = clone $data;

        $data_inicial->modify('Monday this week');
        $data_final->modify('Sunday this week');

        $data_inicial = $data_inicial->format('Y-m-d H:i:s');
        $data_final = $data_final->format('Y-m-d H:i:s');

        $cashbooks = Cashbooks::select("*")
                               ->where('cashbook_date', '>=', $data_inicial)
                               ->where('cashbook_date', '<=', $data_final)
                               ->orderBy('cashbook_date', 'ASC')->get()->toArray();

        $saldo = BankAccounts::selectRaw('sum(bt.bank_account_transation_value) as total')
                                ->join('bank_account_transations as bt', 'sys_bank_accounts.id_bank_account', '=', 'bt.id_bank_account')
                                ->where('bt.bank_account_transation_date', '<=', $data_final)
                                ->get()->first();


        $saldo['ant'] = 0;
        $saldo['monday'] = $saldo['total'];
        for ($d = 0; $d < 7; $d++) {
            $prox_data = date('Y-m-d H:i:s', strtotime($data_inicial . "+$d day"));
            $dia_da_semana = strtolower(date('l', strtotime($prox_data)));
        
            $content[$dia_da_semana]['entradas'] = '';
            $content[$dia_da_semana]['saidas'] = '';
            $valor[$dia_da_semana]['entradas'] = 0;
            $valor[$dia_da_semana]['saidas'] = 0;
            $dia_da_semana == 'monday' ? '' : $saldo[$dia_da_semana] = 0;
        
            foreach ($cashbooks as $c) {
                if (date('Y-m-d H:i:s', strtotime($c['cashbook_date'])) == $prox_data) {
                    $tipo = $c['cashbook_type'] == 0 ? 'entradas' : 'saidas';
                    $content[$dia_da_semana][$tipo] .= "<br />" . $c['cashbook_description']. "( R$ ".number_format($c['cashbook_value'],2,',','.').") <hr>";
                    $valor[$dia_da_semana][$tipo] += $c['cashbook_value'];
                    $dia_da_semana == 'monday' ? '' : $saldo[$dia_da_semana] = $saldo['ant'];
                    $tipo == 'saidas' ? $saldo[$dia_da_semana] -= $c['cashbook_value'] : $saldo[$dia_da_semana] += $c['cashbook_value'];
                    $saldo['ant'] = $saldo[$dia_da_semana];

                }else{

                    $saldo[$dia_da_semana] = $saldo['ant'];

                }
            }
        }

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_fname);

        $code = Verify::create([
            'verify_token' => $code
        ]);

        return view('report.prevision', compact("content", "valor", "saldo","data_inicial","data_final","code"));
                        
    }
}
