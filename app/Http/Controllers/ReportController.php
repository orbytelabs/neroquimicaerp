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
use App\Models\InvoiceServices;
use App\Models\Checks;
use App\Models\Quotations;
use App\Models\ProductBatches;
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
        $total_relatorio = 0;

        $total_semana[$semana]['entradas'] = 0;
        $total_semana[$semana]['saidas'] = 0;
        $total_semana[$semana]['total'] = 0;

        for ($d = 0; $d < $num_days; $d++) {
            $prox_data = date('Y-m-d H:i:s', strtotime($data_inicial . "+$d day"));
            $dia_da_semana = strtolower(date('l', strtotime($prox_data)));
            if ($dia_da_semana == 'monday' && $d > 0) {
                $semana++;
                $saldo[$semana]['ant'] = 0;
                $saldo[$semana]['monday'] = $saldo[($semana-1)]['sunday'];
                $total_semana[$semana]['entradas'] = 0;
                $total_semana[$semana]['saidas'] = 0;
                $total_semana[$semana-1]['total'] = $total_semana[$semana-1]['entradas'] - $total_semana[$semana-1]['saidas'];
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

            $total_relatorio += $valor[$semana][$dia_da_semana]['entradas'] - $valor[$semana][$dia_da_semana]['saidas'];
            $valor[$semana][$dia_da_semana]['total'] = $total_relatorio;

            $total_semana[$semana]['entradas'] += $valor[$semana][$dia_da_semana]['entradas'];
            $total_semana[$semana]['saidas'] += $valor[$semana][$dia_da_semana]['saidas']; 
        }

        $total_semana[$semana]['total'] = $total_semana[$semana]['entradas'] - $total_semana[$semana]['saidas'];
    
        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_fname);

        $code = Verify::create([
            'verify_token' => $code,
            'created_by' => $user->id_user
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        return view('report.prevision', compact("content", "valor", "saldo","data_inicial","data_final","code", "total_semana"));
                        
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
        
        if(isset($input['canceladas'])){
            $sales->where('sale_invoice_status', 'Autorizada');
        }
          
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

        $purchases = PurchaseInvoice::selectRaw('sys_purchase_invoice.*,pb.*,p.*')
                        // ->selectRaw('SUM(purchase_invoice_product_total) as total')
                        ->selectRaw('CASE purchase_budget_paymentmethod when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
                        ->join('sys_purchase_orders as po', 'po.id_purchase_order', 'sys_purchase_invoice.id_purchase_order')
                        ->join('sys_purchase_budgets as pb', 'pb.id_purchase_budget', 'po.id_purchase_budget')
                        ->join('sys_purchase_invoice_products as pp', 'pp.id_purchase_invoice', 'sys_purchase_invoice.id_purchase_invoice')
                        ->join('sys_providers as p', 'p.id_provider', 'sys_purchase_invoice.id_provider')
                        ->where('purchase_invoice_emission_date', '>=', $input['inicial'])
                        ->where('purchase_invoice_emission_date', '<=', $input['final'])
                        ->groupBy('sys_purchase_invoice.id_purchase_invoice');

        if(isset($input['id_provider'])){
            $purchases->where('sys_purchase_invoice.id_provider', $input['id_provider']);
        }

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

        $purchases = PurchaseInvoice::selectRaw('sys_purchase_invoice.id_purchase_order as code, purchase_invoice_number as number, provider_corporate_name as corporate_name,
                        provider_cnpj as cnpj ,purchase_invoice_emission_date as date, purchase_invoice_total as total,
                        purchase_budget_paymentterm as term, "COMPRA" as type')
                        ->selectRaw('CASE purchase_budget_paymentmethod when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
                        ->join('sys_purchase_orders as po', 'po.id_purchase_order', 'sys_purchase_invoice.id_purchase_order')
                        ->join('sys_purchase_budgets as pb', 'pb.id_purchase_budget', 'po.id_purchase_budget')
                        ->join('sys_purchase_invoice_products as pp', 'pp.id_purchase_invoice', 'sys_purchase_invoice.id_purchase_invoice')
                        ->join('sys_providers as p', 'p.id_provider', 'sys_purchase_invoice.id_provider')
                        ->where('purchase_invoice_emission_date', '>=', $input['inicial'])
                        ->where('purchase_invoice_emission_date', '<=', $input['final'])
                        ->groupBy('sys_purchase_invoice.id_purchase_invoice')->get()->toArray();
                             
        $sales = Sales::selectRaw('sale_code as code, sale_invoice_number as number, client_corporate_name as corporate_name,
                        client_cnpj as cnpj, sale_invoice_auth_date as date, sale_payment_terms as term')
                        ->selectRaw('SUM(sp.sale_product_quantity * sp.sale_product_sale_price) as total, "VENDA" as type')
                        ->selectRaw('CASE sale_payment_method when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
                        ->join('sys_sale_invoice as si', 'si.id_sale', 'sys_sales.id_sale')
                        ->join('sys_sale_products as sp', 'sp.id_sale', 'sys_sales.id_sale')
                        ->join('sys_clients as c', 'c.id_client', 'sys_sales.id_client')
                        ->where('sale_invoice_auth_date', '>=', $input['inicial'])
                        ->where('sale_invoice_auth_date', '<=', $input['final'])
                        // ->where('sale_invoice_status', 'Autorizada')
                        ->groupBy('sys_sales.id_sale','si.id_sale_invoice')->get()->toArray();

        $service = InvoiceServices::selectRaw('invoice_service_code as code, invoice_service_number as number, sys_invoice_service.created_at as date,
        provider_corporate_name as corporate_name, provider_cnpj as cnpj, invoice_service_payment_condition as term')
        ->selectRaw('SUM(sis.invoice_service_product_total_price) as total, "SERVIÇO" as type')
        ->selectRaw('CASE invoice_service_payment_method when 1 then "Cartão" when 2 then "Boleto" when 3 then "Dinheiro" when 4 then "Pix" when 5 then "TED" when 6 then "Cheque" END as pagamento')
        ->join('sys_invoice_service_products as sis', 'sys_invoice_service.id_invoice_service', '=', 'sis.id_invoice_service')
        ->join('sys_providers as p', 'p.id_provider', 'sys_invoice_service.id_provider')
        ->groupBy('sys_invoice_service.id_invoice_service')->get()->toArray();

        $nfes = array_merge($service, $sales, $purchases);

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];
        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.nfe', compact("nfes", "data_inicial","data_final", "code"));
       
    }

    public function viewToRecive(){
        return view('report.form.to_recive');
    }

    public function toRecive(Request $request){
        $input = $request->all();

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;

        $cashbooks = Cashbooks::selectRaw('sys_cashbooks.*, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_cashbooks.created_at, "%d/%m/%Y") as date_format_create, (NOW()-sys_cashbooks.cashbook_date) as diff' )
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
                ELSE null
            END as nf_pdf
        ')
        ->leftJoin('sys_sale_invoice as ssi', 'sys_cashbooks.id_sale', '=', 'ssi.id_sale')
        ->leftJoin('sys_purchase_invoice as spi', 'sys_cashbooks.id_purchase_order', '=', 'spi.id_purchase_order')
        ->leftJoin('sys_invoice_service as sis', 'sys_cashbooks.id_invoice_service', '=', 'sis.id_invoice_service')
        ->where('cashbook_date', '>=', $input['inicial'])
        ->where('cashbook_date', '<=', $input['final'])
        ->where('cashbook_type', 0)
        ->orderBy('cashbook_date', 'ASC')->get()->toArray();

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

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];

        return view('report.to_recive', compact("cashbooks", "data_inicial","data_final", "code"));
    }

    public function viewToPay(){
        return view('report.form.to_pay');
    }

    public function toPay(Request $request){
        $input = $request->all();

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;

        $cashbooks = Cashbooks::selectRaw('sys_cashbooks.*, DATE_FORMAT(sys_cashbooks.cashbook_date, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_cashbooks.created_at, "%d/%m/%Y") as date_format_create, (NOW()-sys_cashbooks.cashbook_date) as diff' )
        ->where('cashbook_date', '>=', $input['inicial'])
        ->where('cashbook_date', '<=', $input['final'])
        ->where('cashbook_type', 1)
        ->whereNull('deleted_at')
        ->orderBy('cashbook_date', 'ASC')->get()->toArray();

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

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];

        return view('report.to_pay', compact("cashbooks", "data_inicial","data_final", "code"));
    }

    public function viewBankAccounts(){
        $banks = BankAccounts::whereNull('deleted_at')->get()->toArray();

        return view('report.form.bank_accounts', compact('banks'));
    }

    public function bankAccounts(Request $request){
        $input = $request->all();

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];

        $contas = BankAccounts::selectRaw('sys_bank_accounts.*, bt.*')
        ->selectRaw('CASE bank_account_transation_type when 0 then "Entrada" when 1 then "Saída" when 2 then "Estorno" END as pagamento')
        ->selectRaw('
            CASE
                WHEN sc.id_sale is not null then ssi.sale_invoice_number
                WHEN sc.id_purchase_order is not null then spi.purchase_invoice_number
                WHEN sc.id_invoice_service is not null then sis.invoice_service_number
                ELSE ""
            END as nf_id
        ')
        ->selectRaw('
            CASE
                WHEN sc.id_sale is not null then ssi.sale_invoice_pdf
                ELSE null
            END as nf_pdf
        ')
        ->join('bank_account_transations as bt', 'sys_bank_accounts.id_bank_account', '=', 'bt.id_bank_account')
        ->leftJoin('sys_cashbook_registers as scr', 'bt.id_cashbook_register', '=', 'scr.id_cashbook_register')
        ->leftJoin('sys_cashbooks as sc', 'scr.id_cashbook', '=', 'sc.id_cashbook')
        ->leftJoin('sys_sale_invoice as ssi', 'sc.id_sale', '=', 'ssi.id_sale')
        ->leftJoin('sys_purchase_invoice as spi', 'sc.id_purchase_order', '=', 'spi.id_purchase_order')
        ->leftJoin('sys_invoice_service as sis', 'sc.id_invoice_service', '=', 'sis.id_invoice_service')
        ->where('bt.bank_account_transation_date', '>=', $data_inicial)
        ->where('bt.bank_account_transation_date', '<=', $data_final)
        ->where('bt.deleted_at', '=',NULL);

        if($input['id_bank'] != 'todas'){
            $contas = $contas->where('sys_bank_accounts.id_bank_account', $input['id_bank']);
        }

        $contas = $contas->orderBy('bank_account_transation_date')
        ->get();

        $total_geral = BankAccounts::selectRaw('sum(bt.bank_account_transation_value) as total')
        ->leftJoin('bank_account_transations as bt', 'sys_bank_accounts.id_bank_account', '=', 'bt.id_bank_account')
        ->where('bt.deleted_at', '=',NULL);

        if($input['id_bank'] != 'todas'){
            $total_geral = $total_geral->where('sys_bank_accounts.id_bank_account', $input['id_bank']);
        }

        $total_geral = $total_geral->first();

        return view('report.bank_accounts', compact("contas", "data_inicial","data_final", "code", 'total_geral'));
    }

    public function viewChecks(){
        return view('report.form.checks');
    }

    public function checks(Request $request){
        $input = $request->all();

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];

        $checks = Checks::
        selectRaw('sys_checks.*, DATE_FORMAT(sys_checks.check_maxdate, "%d/%m/%Y") as date_format, DATE_FORMAT(sys_checks.created_at, "%d/%m/%Y") as date_format_create, DATE_FORMAT(sys_checks.updated_at, "%d/%m/%Y") as date_format_updated')
        ->where('check_maxdate', '>=', $data_inicial)
        ->where('check_maxdate', '<=', $data_final)
        ->whereNull('deleted_at');

        if($input['status'] != 'todos'){
            $checks = $checks->where('check_status', $input['status']);
        }

        $checks = $checks->orderBy('check_maxdate')
        ->get()->toArray();
        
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
            $checks[$index]['vinculos'] .= '<a target="_blank" href="/financial/cashbooks/'.$c['id_cashbook'].'/edit">Lançamento: '.$c['id_cashbook'].' </a><br />';
        }

        return view('report.checks', compact("checks", "data_inicial","data_final", "code"));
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

    public function viewStock()
    {
        return view('report.form.stock');
    }

    public function stock(Request $request)
    {
        $input = $request->all();

        $batches = ProductBatches::selectRaw('sys_product_batches.*,p.*')
                                 ->join('sys_products as p', 'p.id_product','sys_product_batches.id_product')
                                 ->join('sys_stock as st', 'st.id_stock', 'sys_product_batches.id_stock')
                                 ->whereNotIn('sys_product_batches.id_stock', [1,2,3])
                                 ->orderBy('sys_product_batches.id_product');
                                //  ->orderBy('p.id_product_type');

        // if($input['mes']){
        //     list($ano, $mes) = explode("-", $input['mes']);

        //     // define data inicial e data final
        //     $data_inicial = new DateTime("$ano-$mes-01");
        //     $data_final = new DateTime("$ano-$mes-" . $data_inicial->format('t'));
    
        //     $data_inicial = $data_inicial->format('Y-m-d');
        //     $data_final = $data_final->format('Y-m-d');

        //     $batches->
        // }

        if(isset($input['by_type']) && isset($input['id_product_type'])){
            $batches->where('p.id_product_type', $input['id_product_type']);
        }

        if(isset($input['id_product']) && isset($input['by_client'])){
            $batches->whereIn('sys_product_batches.id_product', $input['id_product']);
        }

        if(!isset($input['zerados'])){
            $batches->where('sys_product_batches.product_batch_act_qty', '>', 0);
        }

        $batches = $batches->get()->toArray();
        $id = 0;
        $lotes = [];

        foreach($batches as $i => $v){
            if($id != $v['id_product']){
                $lotes[$v['id_product']] = [$v];
            }else{
                array_push($lotes[$v['id_product']], $v); 
            }
            $id= $v['id_product'];

        }

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.stock', compact("lotes", "code"));
    }

    public function viewQuotations(){
        return view('report.form.quotations');
    }

    public function quotations(Request $request)
    {
        $input = $request->all();

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];

        $quotations = Quotations::
        selectRaw('sys_quotations.*, sqp.*, sp.product_name, sp.product_sku')
        ->where('id_client', $input['id_client'])->limit(6)
        ->join('sys_quotation_products as sqp', 'sys_quotations.id_quotation', '=', 'sqp.id_quotation')
        ->join('sys_products as sp', 'sqp.id_product', '=', 'sp.id_product')
        ->where('quotation_date', '>=', $data_inicial)
        ->where('quotation_date', '<=', $data_final)
        ->orderBy('quotation_date')
        ->get()->toArray();
        
        $id = 0;

        foreach($quotations as $i => $v){
            if($id != $v['id_product']){
                $lotes[$v['id_product']] = [$v];
            }else{
                array_push($lotes[$v['id_product']], $v); 
            }

            $id = $v['id_product'];
        }

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.quotations', compact("lotes", "code"));
    }

    public function viewSpecificProfit(){
        return view('report.form.specific_profit');
    }

    public function specificProfit(Request $request){
        $input = $request->all();

        $data_inicial = $input['inicial'];
        $data_final = $input['final'];

        $sales = Sales::selectRaw('sys_sales.id_client,client_name,client_corporate_name,product_name,product_sku,
            sale_product_quantity,sale_product_total_price,sale_product_sale_price,sale_product_quantity,
            sale_product_profit,sale_product_profit_percentage,sale_date'
        )
        ->join('sys_sale_invoice as ssi', 'sys_sales.id_sale', '=', 'ssi.id_sale')
        ->join('sys_sale_products as ssp', 'sys_sales.id_sale', '=', 'ssp.id_sale')
        ->join('sys_clients as sc', 'sys_sales.id_client', '=', 'sc.id_client')
        ->join('sys_products as sp', 'ssp.id_product', '=', 'sp.id_product')
        ->where('sale_date', '>=', $data_inicial)
        ->where('sale_date', '<=', $data_final)
        ->where('sale_invoice_status', '!=', 'Cancelada')
        ->whereNull('sale_invoice_cancel_date')
        ->whereNull('sale_invoice_cancel_code')
        ->orderBy('sale_date')
        ->groupBy('sys_sales.id_sale')
        ->get()->toArray();

        foreach($sales as $i => $v){
            if(!isset($vendas[$v['id_client']])){
                $vendas[$v['id_client']] = [$v];
            }else{
                array_push($vendas[$v['id_client']], $v); 
            }
        }

        $user = User::find(Auth::user()->id_user);
        $code = md5(date('d/m/Y H:i:s') . $user->user_f_name);

        $code = Verify::create([
            'verify_token' => $code
        ]);
        $code = $code->toArray();
        $code['user_name'] = $user->user_f_name . ' ' . $user->user_s_name;
        
        return view('report.specific_profit', compact("vendas", "code"));
    }
}
