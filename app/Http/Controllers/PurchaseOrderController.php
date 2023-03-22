<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\ProviderContacts;
use App\Models\PurchaseBudgets;
use App\Models\PurchaseRequest;
use App\Models\PurchaseBudgetProducts;
use App\Models\Company;
use App\Models\Providers;
use App\Models\Shippings;
use App\Models\ProductBatches;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceProducts;
use App\Models\PurchaseOrderPayments;
use App\Models\Cashbooks;
use App\Models\CashbookRegisters;
use App\Models\Billets;
use App\Models\Checks;
use Auth;
use DB;

class PurchaseOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("purchase_order.index"); // retornar para a index de users
    }

    public function list(Request $request){
        $data = PurchaseOrder::selectRaw('id_purchase_order, purchase_request_status, provider_name, DATE_FORMAT(purchase_budget_maxdate, "%d/%m/%Y") as custom_maxdate, purchase_budget_deliverytime')
                ->selectRaw('purchase_budget_shippingprice, purchase_budget_paymentterm, purchase_budget_paymentmethod')
                ->selectRaw('purchase_budget_paymentbank, CONCAT(sys_users.user_f_name, " ", sys_users.user_s_name) as buyer_name')
                ->selectRaw('sum(budget_product_price * budget_product_qty) as budget_product_total')
                ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
                ->leftJoin('sys_purchase_requests as spr', 'sys_purchase_orders.id_purchase_request', '=', 'spr.id_purchase_request')
                ->leftJoin('sys_users', 'purchase_request_buyer', '=', 'sys_users.id_user')
                ->leftJoin('sys_providers', 'spb.id_provider', '=', 'sys_providers.id_provider')
                ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
                ->where('sys_purchase_orders.id_status', 4)
                ->where('purchase_request_approved', 1)
                ->groupBy('spb.id_purchase_budget', 'id_purchase_order');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
                        
    }

    public function conciliate($id_order){
        $order = PurchaseOrder::selectRaw('id_purchase_order, purchase_order_discount, provider_name, purchase_budget_maxdate, DATE_FORMAT(purchase_budget_maxdate, "%d/%m/%Y") as custom_maxdate, purchase_budget_deliverytime')
        ->selectRaw('purchase_budget_shippingprice, purchase_budget_paymentterm, purchase_budget_paymentmethod')
        ->selectRaw('purchase_budget_paymentbank, purchase_budget_paymentagency, purchase_budget_paymentaccount')
        ->selectRaw('sum(budget_product_price * budget_product_qty) as budget_product_total')
        ->selectRaw('provider_corporate_name, provider_cep, provider_address_state, spb.id_provider, purchase_budget_pix_key')
        ->selectRaw('shipping_corporate_name, shipping_name, shipping_cep, shipping_address_state')
        ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
        ->leftJoin('sys_purchase_requests as spr', 'sys_purchase_orders.id_purchase_request', '=', 'spr.id_purchase_request')
        ->leftJoin('sys_users', 'purchase_request_buyer', '=', 'sys_users.id_user')
        ->leftJoin('sys_providers', 'spb.id_provider', '=', 'sys_providers.id_provider')
        ->leftJoin('sys_shippings as s', 'spb.id_shipping', '=', 's.id_shipping')
        ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
        ->where('id_purchase_order', $id_order)
        ->groupBy('spb.id_purchase_budget', 'id_purchase_order')
        ->first();
        
        $provider_contacts = ProviderContacts::where('id_provider', $order->id_provider)->get()->toArray();

        $array = explode("/", $order->purchase_budget_paymentterm);
        $date = $order->purchase_budget_maxdate;

        $order_payments = PurchaseOrderPayments::selectRaw('id_purchase_order_payment as id, purchase_order_payment_number as number')
        ->selectRaw('purchase_order_payment_value as value, purchase_order_payment_type as type, purchase_order_payment_user_name as user')
        ->selectRaw('DATE_FORMAT(purchase_order_payment_date, "%d/%m/%Y") as date')
        ->where('id_purchase_order', $id_order)->get()->toArray();
        
        if(count($order_payments) > 0){
            $payments = $order_payments;
        }
        else{
            foreach($array as $index => $data){
                $payments[] = [
                    'date' => date('d/m/Y', strtotime($date.' +'.$data.' day')),
                    'value' => $order->budget_product_total / count($array),
                    'number' => null,
                    'type' => null,
                    'user' => null,
                ];
            }
        }
        
        return view("purchase_order.conciliate", compact('order', 'provider_contacts', 'payments'));
    }

    public function savePaymentOrder(Request $request, $id){
        $input = $request->all();

        $PurchaseOrder = PurchaseOrder::find($id);
        $PurchaseBudget = PurchaseBudgets::find($PurchaseOrder->id_purchase_budget);
        $PurchaseRequest = PurchaseRequest::find($PurchaseOrder->id_purchase_request);
        $Provider = Providers::find($PurchaseBudget->id_provider);
        $Cashbooks = Cashbooks::where('id_purchase_order', $PurchaseOrder->id_purchase_order)->get();
        $Billets = Billets::where('id_purchase_order', $PurchaseOrder->id_purchase_order)->get();
        $Checks = Checks::where('id_purchase_order', $PurchaseOrder->id_purchase_order)->get();
        $Company = Company::find(1);

        try{
            if($input['purchase_budget_paymentterm'] == "0")
                $status = 4;
            else
                $status = 5;

            $PurchaseRequest->update([
                'purchase_request_status' => $status,
            ]);
            
            $PurchaseOrder->update([
                //'id_status' => 5,
                'purchase_order_discount' => $input['purchase_order_discount'],
            ]);

            $PurchaseBudget->update([
                'purchase_budget_paymentterm' => $input['purchase_budget_paymentterm'],
                'purchase_budget_paymentmethod' => $input['purchase_budget_paymentmethod'],
                'purchase_budget_pix_key' => isset($input['purchase_budget_pix_key']) ? $input['purchase_budget_pix_key'] : null,
                'purchase_budget_paymentbank' => isset($input['purchase_budget_paymentbank']) ? $input['purchase_budget_paymentbank'] : null,
                'purchase_budget_paymentagency' => isset($input['purchase_budget_paymentagency']) ? $input['purchase_budget_paymentagency'] : null,
                'purchase_budget_paymentaccount' => isset($input['purchase_budget_paymentaccount']) ? $input['purchase_budget_paymentaccount'] : null,
            ]);

            PurchaseOrderPayments::where('id_purchase_order', $id)->delete();

            foreach($input['value'] as $index => $data){
                $date = str_replace('/', '-', $input['date'][$index]);
                $custom_date = date('Y-m-d H:i:s', strtotime($date));

                PurchaseOrderPayments::updateOrCreate(
                    [
                        'id_purchase_order_payment' => isset($input['id']) && isset($input['id'][$index]) ? $input['id'][$index] : null,
                    ],
                    [
                        'id_purchase_order' => $id,
                        'purchase_order_payment_number' => isset($input['value'][$index]) && $input['value'][$index] ? $input['value'][$index] : null,
                        'purchase_order_payment_value' => $data,
                        'purchase_order_payment_type' => isset($input['type']) && isset($input['type'][$index]) ? $input['type'][$index] : null,
                        'purchase_order_payment_user_name' => isset($input['user']) && isset($input['user'][$index]) ? $input['user'][$index] : null,
                        'purchase_order_payment_date' => $custom_date,
                    ]
                );
                //Cria registro de pagamento em aberto
                $NewCashbook = Cashbooks::updateOrCreate(
                    [
                        'id_cashbook' => isset($Cashbooks['id_cashbook']) && isset($Cashbooks['id_cashbook'][$index]) ? $Cashbooks['id_cashbook'][$index] : null,
                    ],
                    [
                        'id_purchase_order' => $id,
                        'cashbook_title' => '-R$ '.number_format($data,2,',','.').' / OC:'.$id,
                        'cashbook_description' => 'PAGAMENTO DA ORDEM DE COMPRA '.$id. ' DESTINADO AO FORNECEDOR '.$Provider->provider_name,
                        'cashbook_type' => 1,
                        'cashbook_date' => $custom_date,
                        'cashbook_value' => $data,
                        'cashbook_recurrence' => 0,
                        'cashbook_paymentinfo' => 1,
                        'cashbook_paymentinfotype' => $input['purchase_budget_paymentmethod'],
                        'cashbook_pixkey' => isset($input['purchase_budget_pix_key']) ? $input['purchase_budget_pix_key'] : null,
                        'cashbook_pibank' => isset($input['purchase_budget_paymentbank']) ? $input['purchase_budget_paymentbank'] : null,
                        'cashbook_piagency' => isset($input['purchase_budget_paymentagency']) ? $input['purchase_budget_paymentagency'] : null,
                        'cashbook_piaccount' => isset($input['purchase_budget_paymentaccount']) ? $input['purchase_budget_paymentaccount'] : null,

                        ]
                );
                if($input['purchase_budget_paymentmethod'] == 2){
                    //Cria Boletos
                    Billets::updateOrCreate(
                        [
                            'id_billet' => isset($Billets['id_billet']) && isset($Billets['id_billet'][$index]) ? $Billet['billet'][$index] : null,
                        ],
                        [
                            'billet_number' => isset($input['number'][$index]) && $input['number'][$index] ? $input['number'][$index] : null,
                            'billet_recipient' => $Provider->provider_name,
                            'billet_payer' => $Company->company_name,
                            'billet_number_barcode' => '0',
                            'billet_value' => $data,
                            'billet_maxdate' => $custom_date,
                            'billet_status' => 0,
                            'id_purchase_order' => $id,
                            'id_cashbook' => $NewCashbook->id_cashbook
                        ]
                    );
                }
                if($input['purchase_budget_paymentmethod'] == 6){
                    //Cria Cheques
                    Checks::updateOrCreate(
                        [
                            'id_check' => isset($Checks['id_check']) && isset($Checks['id_check'][$index]) ? $Checks['check'][$index] : null,
                        ],
                        [
                            'check_number' => isset($input['number'][$index]) && $input['number'][$index] ? $input['number'][$index] : null,
                            'check_value' => $data,
                            'check_crossed' => 0,
                            'check_nominal' => 0,
                            'check_maxdate' => $custom_date,
                            'check_status' => 0,
                            'id_purchase_order' => $id,
                            'id_cashbook' => $NewCashbook->id_cashbook
                        ]
                    );
                }
            }
        } catch(Exception $e){
            DB::rollback();
        }
    }

    public function launchNF($id){
        $company = Company::find(1);

        $PurchaseOrder = PurchaseOrder::selectRaw('id_purchase_order, spb.id_purchase_budget, purchase_budget_shippingprice, purchase_order_discount')
        ->selectRaw('sum(budget_product_price * budget_product_qty) * (1 - (purchase_order_discount / 100)) as budget_product_total')
        ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
        ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
        ->where('id_purchase_order', $id)
        ->groupBy('spb.id_purchase_budget', 'id_purchase_order')
        ->first(); // pegar os dados da order
        
        $PurchaseBudget = PurchaseBudgets::find($PurchaseOrder->id_purchase_budget); // apenas para pegar o fornecedor e transporadora
        $provider = Providers::find($PurchaseBudget->id_provider); // fornecedor
        $shipping = Shippings::find($PurchaseBudget->id_shipping); // transporatadora

        $order_payments = PurchaseOrderPayments::selectRaw('id_purchase_order_payment as id, purchase_order_payment_number as number')
        ->selectRaw('purchase_order_payment_value as value, purchase_order_payment_type as type, purchase_order_payment_user_name as user')
        ->selectRaw('DATE_FORMAT(purchase_order_payment_date, "%d/%m/%Y") as date')
        ->where('id_purchase_order', $id)->get()->toArray(); // pagamentos

        $products = PurchaseBudgetProducts::selectRaw('sys_products.*')
                    ->selectRaw('budget_product_price as price, budget_product_qty as quantity, (budget_product_price * budget_product_qty) as total_price')
                    ->leftJoin('sys_products', 'sys_purchase_budget_products.id_product', '=', 'sys_products.id_product')
                    ->where('id_purchase_budget', $PurchaseOrder->id_purchase_budget)
                    ->get()->toArray(); // produtos

        return view("purchase_order.launch_nf", compact('company', 'shipping', 'provider', 'order_payments', 'PurchaseOrder', 'products'));
    }

    public function barcode($id){
        $products = PurchaseOrder::selectRaw('sys_products.id_product, product_sku, spb.id_purchase_budget')
        ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
        ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
        ->leftJoin('sys_products', 'sys_purchase_budget_products.id_product', '=', 'sys_products.id_product')
        ->where('id_purchase_order', $id)
        ->get()->toArray();

        foreach($products as $index => $data){
            $barcode[] = $this->generateBarcode($data['product_sku']);
        }
        
        return view('purchase_order.barcode', compact('barcode'));
    }

    // public function cancelOrder($id){
    //     $order = PurchaseOrder::find($id);
    //     $purchase = PurchaseRequest::find($order->id_purchase_request);
       

        
    //     //financeiro
    //     $Cashbooks = Cashbooks::where('id_purchase_order', $id)->get();
    //     if($Cashbooks){
    //         foreach ($Cashbooks as $key => $value) {

    //             //registros
    //             $register = CashbookRegisters::where('id_cashbook', $value->id_cashbook)->get();
    //             foreach ($register as $key => $value) {
    //                 # code...
    //                 CashbookRegisters::find($value['id_cashbook_register'])->forceDelete();
    //             }

    //             //boletos
    //             $billets = Billets::where('id_cashbook', $value->id_cashbook)->get();
    //             foreach ($billets as $key => $value) {
    //                 # code...
    //                 Billets::find($value['id_billet'])->forceDelete();
    //             }

    //             //checks
    //             $checks = Checks::where('id_cashbook', $value->id_cashbook)->get();
    //             foreach ($checks as $key => $value) {
    //                 # code...
    //                 Checks::find($value['id_check'])->forceDelete();
    //             }

    //             Cashbooks::find($value['id_cashbook'])->forceDelete();
                
    //         }
    //     }

    //     //pagamentos
    //     $payments = PurchaseOrderPayments::where('id_purchase_order', $id)->get();
    //     if($payments){
    //         foreach ($payments as $key => $value) {
    //             # code...
    //             PurchaseOrderPayments::find($value['id_purchase_order_payment'])->forceDelete();
    //         }
    //     }

    //     //Estoque
    //     $batch = ProductBatches::where('id_purchase_order', $id)->get();
    //     if($batch){
    //         foreach ($batch as $key => $value) {
    //             # code...
    //             ProductBatches::find($value['id_product_batch'])->forceDelete();
    //         }
    //     }

    //     //NOTA
    //     $invoice = PurchaseInvoice::where('id_purchase_order', $id)->get();
    //     if($invoice){
    //         foreach ($invoice as $key => $value) {
    //             # code...
    //             $product = PurchaseInvoiceProducts::where('id_purchase_invoice', $value->id_purchase_invoice)->get();
    //             foreach ($product as $key => $value) {
    //                 # code...
    //                 PurchaseInvoiceProducts::find($value['id_purchase_invoice'])->forceDelete();
    //             }

    //             invoice::find($value['id_purchase_invoice'])->forceDelete();
                
    //         }
    //     }

    //     $order->forceDelete();

    //     $purchase->purchase_request_status = 7;
    //     $purchase->save();
    // }
 
    ////Define Function
    function generateBarcode($text) { // Part 1, make list of widths
        $char128asc=' !"#$%&\'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\]^_`abcdefghijklmnopqrstuvwxyz{|}~'; 
        $char128wid = array(
        '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213', // 0-9 
        '221312','231212','112232','122132','122231','113222','123122','123221','223211','221132', // 10-19 
        '221231','213212','223112','312131','311222','321122','321221','312212','322112','322211', // 20-29 
        '212123','212321','232121','111323','131123','131321','112313','132113','132311','211313', // 30-39 
        '231113','231311','112133','112331','132131','113123','113321','133121','313121','211331', // 40-49 
        '231131','213113','213311','213131','311123','311321','331121','312113','312311','332111', // 50-59 
        '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214', // 60-69 
        '112412','122114','122411','142112','142211','241211','221114','413111','241112','134111', // 70-79 
        '111242','121142','121241','114212','124112','124211','411212','421112','421211','212141', // 80-89 
        '214121','412121','111143','111341','131141','114113','114311','411113','411311','113141', // 90-99
        '114131','311141','411131','211412','211214','211232','23311120' ); // 100-106
        
        $w = $char128wid[$sum = 104]; // START symbol
        $onChar=1;

        for($x=0;$x<strlen($text);$x++) // GO THRU TEXT GET LETTERS
            if (!( ($pos = strpos($char128asc,$text[$x])) === false )){ // SKIP NOT FOUND CHARS
                $w.= $char128wid[$pos];
                $sum += $onChar++ * $pos;
            } 

            $w.= $char128wid[ $sum % 103 ].$char128wid[106]; //Check Code, then END
            //Part 2, Write rows
            $html="<table class='barcode' cellpadding=0 cellspacing=0><tr>"; 
                for($x=0;$x<strlen($w);$x+=2) // code 128 widths: black border, then white space
                    $html .= "<td><div class=\"b128\" style=\"border-left-width:{$w[$x]};width:{$w[$x+1]}\"></div></td>"; 

        return "$html<tr><td colspan=".strlen($w)." align=left><font family=arial size=2>$text</td></tr></table>"; 
    }
}
