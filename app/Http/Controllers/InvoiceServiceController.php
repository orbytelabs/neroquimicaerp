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
use App\Models\SaleInvoice;
use App\Models\PurshaseInvoice;
use App\Models\InvoiceServices;
use App\Models\InvoiceServiceProducts;
use Auth;
use URL;
use DB;

class InvoiceService extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

        return view("invoices.service_invoice"); // retornar para a index de invoices

    }

    public function store(Request $request){
        $input = $request->all();
        $Provider = Providers::find($input['id_provider']);
        $Company = Company::find(1);

        $invoice = InvoiceServices::Create([
            'invoice_service_code' => $input['invoice_service_code'],
            'invoice_service_payment_condition' => $input['invoice_service_payment_condition'],
            'invoice_service_payment_method' => $input['invoice_service_payment_method'],
            'invoice_service_number' => $input['invoice_service_number'],
            'invoice_service_serie' => $input['invoice_service_serie'],
            'invoice_service_access_key' => $input['invoice_service_access_key'],
            'invoice_service_volume' => $input['invoice_service_volume'],
            'invoice_service_shipping_price' => $input['invoice_service_shipping_price'],
            'invoice_service_species' => $input['invoice_service_species'],
            'invoice_service_brand' => $input['invoice_service_brand'],
            'invoice_service_numeration' => $input['invoice_service_numeration'],
            'invoice_service_liquid' => $input['invoice_service_liquid'],
            'invoice_service_brute' => $input['invoice_service_brute'],
            'id_shipping' => $input['id_shipping'],
            'id_provider' => $input['id_provider'],
        ]);

        $totalervice = $input['invoice_service_shipping_price'];

        foreach($input['itens'] as $item) {
            InvoiceServiceProducts::Create([
                'id_product' => $item['codigo'],
                'invoice_service_product_quantity' => $item['quantidade'],
                'invoice_service_product_purchase_price' => $item['valorUnitario'],
                'invoice_service_product_total_price' => ($item['quantidade']*$item['valorUnitario']),
                'invoice_service_product_cfop' => $item['cfop'],
                'invoice_service_product_cst' => $item['impostos']['icms']['situacaoTributaria'],
                'invoice_service_product_icms' => $item['impostos']['icms']['aliquota'],
                'invoice_service_product_ipi' => $item['impostos']['ipi']['porAliquota']['aliquota'],
                'id_invoice_service' => $invoice->id_invoice_service
            ]);
            $totalervice += ($item['quantidade']*$item['valorUnitario']);
        }

        //Financeiro
        $dias = explode('/',$input['condicaoPagamento']);
        foreach($dias as $v => $dia){
            $newCashbook = Cashbooks::create([
                'cashbook_title' => '-R$ '.number_format($totalervice,2,',','.').' / OCS:'.$invoice->id_invoice_service,
                'cashbook_description' => 'PAGAMENTO DA ORDEM DE COMPRA DE SERVIÇO '.$invoice['id_invoice_service']. ' DESTINADO AO FORNECEDOR '.$Provider->provider_name,
                'cashbook_type' => 1,
                'cashbook_date' => date('Y-m-d', strtorime('+'.$dia.' days')),
                'cashbook_value' => ($totalervice/count($dias)),
                'cashbook_recurrence' => count($dias),
                'cashbook_paymentinfo' => 1,
                'cashbook_paymentinfotype' => $input['formasTipo'],
                'cashbook_pixkey' => isset($input['invoice_service_pix_key']) ? $input['invoice_service_pix_key'] : null,
                'cashbook_pibank' => isset($input['invoice_service_paymentbank']) ? $input['invoice_service_paymentbank'] : null,
                'cashbook_piagency' => isset($input['invoice_service_paymentagency']) ? $input['invoice_service_paymentagency'] : null,
                'cashbook_piaccount' => isset($input['invoice_service_paymentaccount']) ? $input['invoice_service_paymentaccount'] : null,
                'id_invoice_service' => $invoice->id_invoice_service
            ]);

            if($input['formasTipo'] == 2){
                Billets::create([
                    'billet_number' => (isset($input['billets']))? $input['billets'][$v]['billet_number'] : null,
                    'billet_recipient' => $Provider->provider_corporate_name,
                    'billet_payer' => $Company->company_name,
                    'billet_number_barcode' => (isset($input['billets']))? $input['billets'][$v]['billet_number_barcode'] : null,
                    'billet_value' => ($totalervice/count($dias)),
                    'billet_maxdate' => date('Y-m-d', strtorime('+'.$dia.' days')),
                    'billet_status' => 0,
                    'id_cashbook' => $newCashbook->id_cashbook
                ]);
            }
            if($input['formasTipo'] == 6){
                Checks::create([
                    'check_number' => (isset($input['checks']))? $input['checks'][$v]['check_number'] : null,
                    'check_value' => ($totalervice/count($dias)),
                    'check_crossed' => 1,
                    'check_nominal' => 1,
                    'check_person_name' => $Provider->provider_corporate_name,
                    'check_maxdate' => date('Y-m-d', strtorime('+'.$dia.' days')),
                    'check_status' => 0,
                    'id_purchase_order' => $id,
                    'id_cashbook' => $newCashbook->id_cashbook
                ]);
            }
        }
    }

    public function remove(Request $request, $id){

        $Cashbooks = Cashbooks::where('id_invoice_service',$id)->get();
        foreach($Cashbooks as $cashbook){

            Checks::where('id_cashbook',$cashbook->id_cashbook)->delete();
            Billets::where('id_cashbook',$cashbook->id_cashbook)->delete();
            CashbookRegisters::where('id_cashbook',$cashbook->id_cashbook)->delete();

        }
        Cashbooks::where('id_invoice_service',$id)->delete();
        InvoiceServiceProducts::where('id_invoice_service', $id)->delete();
        InvoiceServices::find($id)->delete();

        return response()->json(['success' => 'Nota fiscal de serviço removida com sucesso!']);
    }
}
