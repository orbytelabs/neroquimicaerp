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
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceProducts;
use App\Models\PurchaseOrderPayments;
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
        $data = PurchaseOrder::selectRaw('id_purchase_order, provider_name, DATE_FORMAT(purchase_budget_maxdate, "%d/%m/%Y") as custom_maxdate, purchase_budget_deliverytime')
                ->selectRaw('purchase_budget_shippingprice, purchase_budget_paymentterm, purchase_budget_paymentmethod')
                ->selectRaw('purchase_budget_paymentbank, CONCAT(sys_users.user_f_name, " ", sys_users.user_s_name) as buyer_name')
                ->selectRaw('sum(budget_product_price * budget_product_qty) as budget_product_total')
                ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
                ->leftJoin('sys_purchase_requests as spr', 'sys_purchase_orders.id_purchase_request', '=', 'spr.id_purchase_request')
                ->leftJoin('sys_users', 'purchase_request_buyer', '=', 'sys_users.id_user')
                ->leftJoin('sys_providers', 'spb.id_provider', '=', 'sys_providers.id_provider')
                ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
                ->where('sys_purchase_orders.id_status', 4)
                ->groupBy('spb.id_purchase_budget', 'id_purchase_order')
                ->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            'data' => $data,
        ];

        return $table;
                        
    }

    public function conciliate($id_order){
        $order = PurchaseOrder::selectRaw('id_purchase_order, purchase_order_discount, provider_name, purchase_budget_maxdate, DATE_FORMAT(purchase_budget_maxdate, "%d/%m/%Y") as custom_maxdate, purchase_budget_deliverytime')
        ->selectRaw('purchase_budget_shippingprice, purchase_budget_paymentterm, purchase_budget_paymentmethod')
        ->selectRaw('purchase_budget_paymentbank, purchase_budget_paymentagency, purchase_budget_paymentaccount')
        ->selectRaw('sum(budget_product_price * budget_product_qty) as budget_product_total')
        ->selectRaw('provider_corporate_name, provider_cep, provider_address_state, spb.id_provider')
        ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
        ->leftJoin('sys_purchase_requests as spr', 'sys_purchase_orders.id_purchase_request', '=', 'spr.id_purchase_request')
        ->leftJoin('sys_users', 'purchase_request_buyer', '=', 'sys_users.id_user')
        ->leftJoin('sys_providers', 'spb.id_provider', '=', 'sys_providers.id_provider')
        ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
        ->where('id_purchase_order', $id_order)
        ->groupBy('spb.id_purchase_budget', 'id_purchase_order')
        ->first();
        
        $provider_contacts = ProviderContacts::where('id_provider', $order->id_provider)->get()->toArray();

        $array = explode("/", $order->purchase_budget_paymentterm);
        $date = date('d/m/Y', strtotime($order->custom_maxdate));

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

        try{
            $PurchaseRequest->update([
                'purchase_request_status' => 4,
            ]);
            
            $PurchaseOrder->update([
                //'id_status' => 5,
                'purchase_order_discount' => $input['purchase_order_discount'],
            ]);

            $PurchaseBudget->update([
                'purchase_budget_paymentterm' => $input['purchase_budget_paymentterm'],
                'purchase_budget_paymentmethod' => $input['purchase_budget_paymentmethod'],
                'purchase_budget_paymentbank' => isset($input['purchase_budget_paymentbank']) ? $input['purchase_budget_paymentbank'] : null,
                'purchase_budget_paymentagency' => isset($input['purchase_budget_paymentagency']) ? $input['purchase_budget_paymentagency'] : null,
                'purchase_budget_paymentaccount' => isset($input['purchase_budget_paymentaccount']) ? $input['purchase_budget_paymentaccount'] : null,
            ]);

            foreach($input['number'] as $index => $data){
                $date = str_replace('/', '-', $input['date'][$index]);
                $custom_date = date('Y-m-d H:i:s', strtotime($date));

                PurchaseOrderPayments::updateOrCreate(
                    [
                        'id_purchase_order_payment' => isset($input['id']) && isset($input['id'][$index]) ? $input['id'][$index] : null,
                    ],
                    [
                    'id_purchase_order' => $id,
                    'purchase_order_payment_number' => $data,
                    'purchase_order_payment_value' => $input['value'][$index],
                    'purchase_order_payment_type' => isset($input['type']) && isset($input['type'][$index]) ? $input['type'][$index] : null,
                    'purchase_order_payment_user_name' => isset($input['user']) && isset($input['user'][$index]) ? $input['user'][$index] : null,
                    'purchase_order_payment_date' => $custom_date,
                    ]
                );
            }
        } catch(Exception $e){
            DB::rollback();
        }
    }

    public function launchNF($id){
        $company = Company::find(1);

        $PurchaseOrder = PurchaseOrder::selectRaw('id_purchase_order, spb.id_purchase_budget, purchase_order_discount')
        ->selectRaw('sum(budget_product_price * budget_product_qty) * (1 - (purchase_order_discount / 100)) as budget_product_total')
        ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
        ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
        ->where('id_purchase_order', $id)
        ->groupBy('spb.id_purchase_budget', 'id_purchase_order')
        ->first();
        
        $PurchaseBudget = PurchaseBudgets::find($PurchaseOrder->id_purchase_budget);
        $provider = Providers::find($PurchaseBudget->id_provider);

        $order_payments = PurchaseOrderPayments::selectRaw('id_purchase_order_payment as id, purchase_order_payment_number as number')
        ->selectRaw('purchase_order_payment_value as value, purchase_order_payment_type as type, purchase_order_payment_user_name as user')
        ->selectRaw('DATE_FORMAT(purchase_order_payment_date, "%d/%m/%Y") as date')
        ->where('id_purchase_order', $id)->get()->toArray();

        $products = PurchaseBudgetProducts::selectRaw('sys_products.id_product, product_sku, product_description, product_unit, product_ncm')
                    ->selectRaw('budget_product_price as price, budget_product_qty as quantity, (budget_product_price * budget_product_qty) as total_price')
                    ->leftJoin('sys_products', 'sys_purchase_budget_products.id_product', '=', 'sys_products.id_product')
                    ->where('id_purchase_budget', $PurchaseOrder->id_purchase_budget)
                    ->get()->toArray();

        return view("purchase_order.launch_nf", compact('company', 'provider', 'order_payments', 'PurchaseOrder', 'products'));
    }

    public function barcode($id){
        $products = PurchaseOrder::selectRaw('sys_products.id_product, product_sku')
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

    public function generateNF(Request $request, $id){
        $input = $request->all();

        $PurchaseOrder = PurchaseOrder::find($id);
        $PurchaseRequest = PurchaseRequest::find($PurchaseOrder->id_purchase_request);

        try{
            $PurchaseOrder->update([
                'id_status' => 5,
            ]);

            $PurchaseRequest->update([
                'purchase_request_status' => 5,
            ]);
            
            $invoice = PurchaseInvoice::create([
                'id_purchase_order' => $id,
                'purchase_invoice_issuer_name' => $input['purchase_invoice_issuer_name'],
                'purchase_invoice_issuer_nf_cod' => $input['purchase_invoice_issuer_nf_cod'],
                'purchase_invoice_issuer_access_key' => $input['purchase_invoice_issuer_access_key'],
                'purchase_invoice_issuer_operation_nature' => $input['purchase_invoice_issuer_operation_nature'],
                'purchase_invoice_issuer_authorization_protocol' => $input['purchase_invoice_issuer_authorization_protocol'],
                'purchase_invoice_ie' => $input['purchase_invoice_ie'],
                'purchase_invoice_issuer_subst_tributary' => $input['purchase_invoice_issuer_subst_tributary'],
                'purchase_invoice_issuer_cnpj' => $input['purchase_invoice_issuer_cnpj'],
                'purchase_invoice_sender_name' => $input['purchase_invoice_sender_name'],
                'purchase_invoice_sender_document' => $input['purchase_invoice_sender_document'],
                'purchase_invoice_emition_date' => $input['purchase_invoice_emition_date'],
                'purchase_invoice_sender_address' => $input['purchase_invoice_sender_address'],
                'purchase_invoice_sender_district' => $input['purchase_invoice_sender_district'],
                'purchase_invoice_sender_cep' => $input['purchase_invoice_sender_cep'],
                'purchase_invoice_entrace_date' => $input['purchase_invoice_entrace_date'],
                'purchase_invoice_sender_city' => $input['purchase_invoice_sender_city'],
                'purchase_invoice_sender_phone' => $input['purchase_invoice_sender_phone'],
                'purchase_invoice_sender_uf' => $input['purchase_invoice_sender_uf'],
                'purchase_invoice_sender_ie' => $input['purchase_invoice_sender_ie'],
                'purchase_invoice_left_time' => $input['purchase_invoice_left_time'],
                'purchase_invoice_base_calc_icms' => $input['purchase_invoice_base_calc_icms'],
                'purchase_invoice_icms_value' => $input['purchase_invoice_icms_value'],
                'purchase_invoice_base_calc_icms_subst' => $input['purchase_invoice_base_calc_icms_subst'],
                'purchase_invoice_icms_value_subst' => $input['purchase_invoice_icms_value_subst'],
                'purchase_invoice_total_value_products' => $input['purchase_invoice_total_value_products'],
                'purchase_invoice_shipping_price' => $input['purchase_invoice_shipping_price'],
                'purchase_invoice_security_price' => $input['purchase_invoice_security_price'],
                'purchase_invoice_discount' => $input['purchase_invoice_discount'],
                'purchase_invoice_other_expenses' => $input['purchase_invoice_other_expenses'],
                'purchase_invoice_npi_price' => $input['purchase_invoice_npi_price'],
                'purchase_invoice_total_price_note' => $input['purchase_invoice_total_price_note'],
                'purchase_invoice_shipping_name' => $input['purchase_invoice_shipping_name'],
                'purchase_invoice_shipping_price_count' => $input['purchase_invoice_shipping_price_count'],
                'purchase_invoice_code_antt' => $input['purchase_invoice_code_antt'],
                'purchase_invoice_license_plate' => $input['purchase_invoice_license_plate'],
                'purchase_invoice_shipping_uf' => $input['purchase_invoice_shipping_uf'],
                'purchase_invoice_shipping_document' => $input['purchase_invoice_shipping_document'],
                'purchase_invoice_shipping_address' => $input['purchase_invoice_shipping_address'],
                'purchase_invoice_shipping_city' => $input['purchase_invoice_shipping_city'],
                'purchase_invoice_shipping_uf_2' => $input['purchase_invoice_shipping_uf_2'],
                'purchase_invoice_shipping_ie' => $input['purchase_invoice_shipping_ie'],
                'purchase_invoice_shipping_quantity' => $input['purchase_invoice_shipping_quantity'],
                'purchase_invoice_shipping_specie' => $input['purchase_invoice_shipping_specie'],
                'purchase_invoice_shipping_mark' => $input['purchase_invoice_shipping_mark'],
                'purchase_invoice_shipping_number' => $input['purchase_invoice_shipping_number'],
                'purchase_invoice_shipping_gross_weight' => $input['purchase_invoice_shipping_gross_weight'],
                'purchase_invoice_shipping_net_weight' => $input['purchase_invoice_shipping_net_weight'],
            ]);

            foreach($input['id_product'] as $index => $data){
                PurchaseInvoiceProducts::create([
                    'id_purchase_invoice' => $invoice->id_purchase_invoice,
                    'id_product' => $data,
                    'purchase_invoice_product_cod' => $input['purchase_invoice_product_cod'][$index],
                    'purchase_invoice_product_desc' => $input['purchase_invoice_product_desc'][$index],
                    'purchase_invoice_product_ncmsh' => $input['purchase_invoice_product_ncmsh'][$index],
                    'purchase_invoice_product_cson' => $input['purchase_invoice_product_cson'][$index],
                    'purchase_invoice_product_cfop' => $input['purchase_invoice_product_cfop'][$index],
                    'purchase_invoice_product_un' => $input['purchase_invoice_product_un'][$index],
                    'purchase_invoice_product_qty' => $input['purchase_invoice_product_qty'][$index],
                    'purchase_invoice_product_val_un' => $input['purchase_invoice_product_val_un'][$index],
                    'purchase_invoice_product_val_total' => $input['purchase_invoice_product_val_total'][$index],
                    'purchase_invoice_product_scims' => $input['purchase_invoice_product_scims'][$index],
                    'purchase_invoice_product_val_icms' => $input['purchase_invoice_product_val_icms'][$index],
                    'purchase_invoice_product_alo_icms' => $input['purchase_invoice_product_alo_icms'][$index],
                ]);
            }
        } catch(Exception $e){
            DB::rollback();
        }
    }
}
