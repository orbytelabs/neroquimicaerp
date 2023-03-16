<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sped;
use App\Models\Company;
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
use Auth;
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
        list($ano, $mes) = explode("-", $input['mes']);
        
        // $semana = self::weeksOfMonth($mes, $ano);
        // dd($semana);
        // define data inicial e data final
        $data_inicial = new DateTime("$ano-$mes-01");
        $data_final = new DateTime("$ano-$mes-" . $data_inicial->format('t'));

        $data_inicial = $data_inicial->format('Y-m-d');
        $data_final = $data_final->format('Y-m-d');

        $cashbooks = Cashbooks::select("*")
                               ->where('cashbook_date', '>=', $data_inicial)
                               ->where('cashbook_date', '<=', $data_final)
                               ->orderBy('cashbook_date', 'ASC')->get()->toArray();

        $saldo2 = BankAccounts::selectRaw('sum(bt.bank_account_transation_value) as total')
                                ->join('bank_account_transations as bt', 'sys_bank_accounts.id_bank_account', '=', 'bt.id_bank_account')
                                ->where('bt.bank_account_transation_date', '<=', $data_inicial)
                                ->get()->first();


        $num_days = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
        $semana = 0;
        $saldo[$semana]['ant'] = 0;
        $saldo[$semana]['monday'] = $saldo2['total'];
        for ($d = 0; $d < $num_days; $d++) {
            $prox_data = date('Y-m-d H:i:s', strtotime($data_inicial . "+$d day"));
            $dia_da_semana = strtolower(date('l', strtotime($prox_data)));
            if ($dia_da_semana == 'monday' && $d > 0) {
                $semana++;
                $saldo[$semana]['ant'] = 0;
                $saldo[$semana]['monday'] = $saldo[($semana-1)]['sunday'];
            }

            $content[$semana][$dia_da_semana]['entradas'] = '';
            $content[$semana][$dia_da_semana]['saidas'] = '';
            $valor[$semana][$dia_da_semana]['entradas'] = 0;
            $valor[$semana][$dia_da_semana]['saidas'] = 0;
            $dia_da_semana == 'monday' ? '' : $saldo[$semana][$dia_da_semana] = 0;
            $content[$semana][$dia_da_semana]['data'] = date('d/m', strtotime($data_inicial . "+$d day"));
            
            foreach ($cashbooks as $c) {
                if (date('Y-m-d H:i:s', strtotime($c['cashbook_date'])) == $prox_data) {
                    $tipo = $c['cashbook_type'] == 0 ? 'entradas' : 'saidas';
                    $content[$semana][$dia_da_semana][$tipo] .= "<br />" . $c['cashbook_description']. "( R$ ".number_format($c['cashbook_value'],2,',','.').") <hr>";
                    $valor[$semana][$dia_da_semana][$tipo] += $c['cashbook_value'];
                    $dia_da_semana == 'monday' ? '' : $saldo[$semana][$dia_da_semana] = $saldo[$semana]['ant'];
                    $tipo == 'saidas' ? $saldo[$semana][$dia_da_semana] -= $c['cashbook_value'] : $saldo[$semana][$dia_da_semana] += $c['cashbook_value'];
                    $saldo[$semana]['ant'] = $saldo[$semana][$dia_da_semana];

                }else{

                    $saldo[$semana][$dia_da_semana] = $saldo[$semana]['ant'];

                }
            }
            
        }

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_fname);

        $code = Verify::create([
            'verify_token' => $code,
            'created_by' => $user->id_user
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        return view('report.prevision', compact("content", "valor", "saldo","data_inicial","data_final","code"));
                        
    }

    public function viewSales()
    {
        return view('report.form.sales');
    }

    public function sales(Request $request)
    {
        $input = $request->all();

        $sales = Sales::selectRaw('sys_sales.*,si.*,c.*')
                        ->selectRaw('SUM(sp.sale_product_quantity * sp.sale_product_sale_price) as sale_invoice_total')
                        ->selectRaw('CASE sale_payment_method when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
                        ->join('sys_sale_invoice as si', 'si.id_sale', 'sys_sales.id_sale')
                        ->join('sys_sale_products as sp', 'sp.id_sale', 'sys_sales.id_sale')
                        ->join('sys_clients as c', 'c.id_client', 'sys_sales.id_client')
                        ->where('sale_invoice_auth_date', '>=', $input['inicial'])
                        ->where('sale_invoice_auth_date', '<=', $input['final'])
                        // ->where('sale_invoice_status', 'Autorizada')
                        ->groupBy('sys_sales.id_sale','si.id_sale_invoice');
        if(isset($input['id_client'])){
            $sales->where('sys_sales.id_client', $input['id_client']);
        }
        if(!isset($input['canceladas'])){
            $sales->where('sale_invoice_status', 'Autorizada');
        }
          
                   
        // $sales2 = Sales::selectRaw('sys_sales.*,si.*,c.*')
        //                 ->selectRaw('SUM(sp.sale_product_quantity * sp.sale_product_sale_price) as sale_invoice_total')
        //                 ->join('sys_sale_invoice as si', 'si.id_sale', 'sys_sales.id_sale')
        //                 ->join('sys_sale_products as sp', 'sp.id_sale', 'sys_sales.id_sale')
        //                 ->join('sys_clients as c', 'c.id_client', 'sys_sales.id_client')
        //                 ->where('sale_invoice_auth_date', '>=', $input['inicial'])
        //                 ->where('sale_invoice_auth_date', '<=', $input['final'])
        //                 ->where('sale_invoice_status', 'Cancelada')
        //                 ->groupBy('sys_sales.id_sale','si.id_sale_invoice');

        $sales = $sales->get()->toArray();
        $data_inicial = $input['inicial'];
        $data_final = $input['final'];
        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.sales', compact("sales", "data_inicial","data_final", "code"));
       
    }

    public function viewPurchases()
    {
        return view('report.form.purchases');
    }

    public function purchases(Request $request)
    {
        $input = $request->all();

        $purchases = PurchaseInvoice::selectRaw('sys_purchase_invoice.*,pb.*,p.*,pp.*')
                        ->selectRaw('SUM(purchase_invoice_product_total) as total')
                        ->selectRaw('CASE purchase_budget_paymentmethod when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
                        ->join('sys_purchase_orders as po', 'po.id_purchase_order', 'sys_purchase_invoice.id_purchase_order')
                        ->join('sys_purchase_budgets as pb', 'pb.id_purchase_budget', 'po.id_purchase_budget')
                        ->join('sys_purchase_invoice_products as pp', 'pp.id_purchase_invoice', 'sys_purchase_invoice.id_purchase_invoice')
                        ->join('sys_providers as p', 'p.id_provider', 'sys_purchase_invoice.id_provider')
                        ->where('purchase_invoice_emission_date', '>=', $input['inicial'])
                        ->where('purchase_invoice_emission_date', '<=', $input['final'])
                        ->groupBy('sys_purchase_invoice.id_purchase_invoice','id_purchase_invoice_product');
                        
        if(isset($input['id_provider'])){
            $purchases->where('sys_purchase_invoice.id_provider', $input['id_provider']);
        }
                        
        // $sales2 = Sales::selectRaw('sys_sales.*,si.*,c.*')
        //                 ->selectRaw('SUM(sp.sale_product_quantity * sp.sale_product_sale_price) as sale_invoice_total')
        //                 ->join('sys_sale_invoice as si', 'si.id_sale', 'sys_sales.id_sale')
        //                 ->join('sys_sale_products as sp', 'sp.id_sale', 'sys_sales.id_sale')
        //                 ->join('sys_clients as c', 'c.id_client', 'sys_sales.id_client')
        //                 ->where('sale_invoice_auth_date', '>=', $input['inicial'])
        //                 ->where('sale_invoice_auth_date', '<=', $input['final'])
        //                 ->where('sale_invoice_status', 'Cancelada')
        //                 ->groupBy('sys_sales.id_sale','si.id_sale_invoice');

        $purchases = $purchases->get()->toArray();
        $data_inicial = $input['inicial'];
        $data_final = $input['final'];
        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.purchases', compact("purchases", "data_inicial","data_final", "code"));
       
    }

    public function viewNfe()
    {
        return view('report.form.nfe');
    }

    public function nfe(Request $request)
    {
        $input = $request->all();

        $purchases = PurchaseInvoice::selectRaw('sys_purchase_invoice.*,pb.*,p.*,pp.*')
                        ->selectRaw('CASE purchase_budget_paymentmethod when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
                        ->join('sys_purchase_orders as po', 'po.id_purchase_order', 'sys_purchase_invoice.id_purchase_order')
                        ->join('sys_purchase_budgets as pb', 'pb.id_purchase_budget', 'po.id_purchase_budget')
                        ->join('sys_purchase_invoice_products as pp', 'pp.id_purchase_invoice', 'sys_purchase_invoice.id_purchase_invoice')
                        ->join('sys_providers as p', 'p.id_provider', 'sys_purchase_invoice.id_provider')
                        ->where('purchase_invoice_emission_date', '>=', $input['inicial'])
                        ->where('purchase_invoice_emission_date', '<=', $input['final']);
                        
        if(isset($input['id_provider'])){
            $purchases->where('sys_purchase_invoice.id_provider', $input['id_provider']);
        }
                        
        // $sales2 = Sales::selectRaw('sys_sales.*,si.*,c.*')
        //                 ->selectRaw('SUM(sp.sale_product_quantity * sp.sale_product_sale_price) as sale_invoice_total')
        //                 ->join('sys_sale_invoice as si', 'si.id_sale', 'sys_sales.id_sale')
        //                 ->join('sys_sale_products as sp', 'sp.id_sale', 'sys_sales.id_sale')
        //                 ->join('sys_clients as c', 'c.id_client', 'sys_sales.id_client')
        //                 ->where('sale_invoice_auth_date', '>=', $input['inicial'])
        //                 ->where('sale_invoice_auth_date', '<=', $input['final'])
        //                 ->where('sale_invoice_status', 'Cancelada')
        //                 ->groupBy('sys_sales.id_sale','si.id_sale_invoice');

        $purchases = $purchases->get()->toArray();
        $data_inicial = $input['inicial'];
        $data_final = $input['final'];
        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.purchases', compact("purchases", "data_inicial","data_final", "code"));
       
    }

    private static function weeksOfMonth($month, $year) {
        $weeks = [];
        $num_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    
        for ($day = 1; $day <= $num_days; $day++) {
            $date = "$year-$month-$day";
            $week_number = date('W', strtotime($date));
            $week_start = date('Y-m-d', strtotime("{$year}-W{$week_number}-1"));
            $week_end = date('Y-m-d', strtotime("{$year}-W{$week_number}-7"));
            $weeks[$week_number] = ["start" => $week_start, "end" => $week_end];
        }
    
        return $weeks;
    }
}
