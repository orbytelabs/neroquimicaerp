<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\PurchaseBudgets;
use App\Models\Providers;
use App\Models\Shippings;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceProducts;
use App\Models\PurchaseBudgetProducts;
use App\Models\PurchaseOrderPayments;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ProductBatches;
use App\Models\CteInvoice;
use App\Models\Cashbooks;
use App\Models\CashbookRegisters;
use App\Models\Billets;
use App\Models\Checks;
use Auth;
use DB;


class PurchaseInvoiceController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function xml(Request $request)
    {

        $input = $request->all();
        $company = Company::find(1);

        // Verifica se o arquivo foi enviado
        if ($request->hasFile('xml')) {

            // Nome temporário do arquivo
            $nome_temporario = $request->file('xml')->getPathName();
        
            // Carrega o arquivo XML usando a biblioteca SimpleXML
            $xml = simplexml_load_file($nome_temporario);
             // Extrai os dados relevantes do XML
            $nfe['purchase_invoice_number'] = (int) $xml->NFe->infNFe->ide->nNF;
            $nfe['purchase_invoice_serie'] = (int) $xml->NFe->infNFe->ide->serie;
            $nfe['purchase_invoice_access_key'] = (string) str_replace(' ','',$xml->protNFe->infProt->chNFe);
            $nfe['purchase_invoice_auth_protocol'] = (string) $xml->protNFe->infProt->nProt;
            $nfe['purchase_invoice_nature'] = 'COMPRA';
            $nfe['purchase_invoice_emission_date'] = date('Y-m-d', strtotime($xml->NFe->infNFe->ide->dhEmi));
            $nfe['purchase_invoice_bc_icms'] = (float) $xml->NFe->infNFe->total->ICMSTot->vBC;
            $nfe['purchase_invoice_val_icms'] =  (float) $xml->NFe->infNFe->total->ICMSTot->vICMS;
            $nfe['purchase_invoice_bc_icms_st'] = (isset($xml->NFe->infNFe->total->ICMSTot->vBCST))? (string) $xml->NFe->infNFe->total->ICMSTot->vBCST : 0;
            $nfe['purchase_invoice_val_icms_st'] = (isset($xml->NFe->infNFe->total->ICMSTot->vST))? (string) $xml->NFe->infNFe->total->ICMSTot->vST : 0;
            $nfe['purchase_invoice_total_products'] =(isset($xml->NFe->infNFe->total->ICMSTot->vProd))? (string) $xml->NFe->infNFe->total->ICMSTot->vProd : 0;
            $nfe['purchase_invoice_type_shipping'] =(isset($xml->NFe->infNFe->transp->modFrete))? (string) $xml->NFe->infNFe->transp->modFrete : 0;
            $nfe['purchase_invoice_shipping_price'] =(isset($xml->NFe->infNFe->transp->vFrete))? (string) $xml->NFe->infNFe->transp->vFrete : 0;
            $nfe['purchase_invoice_security_price'] =(isset($xml->NFe->infNFe->transp->vSeg))? (string) $xml->NFe->infNFe->transp->vSeg : 0;
            $nfe['purchase_invoice_discount'] =(isset($xml->NFe->infNFe->total->ICMSTot->vDesc))? (string) $xml->NFe->infNFe->total->ICMSTot->vDesc : 0;
            $nfe['purchase_invoice_val_ipi'] =(isset($xml->NFe->infNFe->total->ICMSTot->vIPI))? (string) $xml->NFe->infNFe->total->ICMSTot->vIPI : 0;
            $nfe['purchase_invoice_expenses'] =(isset($xml->NFe->infNFe->total->ICMSTot->vOutro))? (string) $xml->NFe->infNFe->total->ICMSTot->vOutro : 0;
            $nfe['purchase_invoice_volume'] =(isset($xml->NFe->infNFe->transp->vol->qVol))? (string) $xml->NFe->infNFe->transp->vol->qVol : 0;
            $nfe['purchase_invoice_species'] =(isset($xml->NFe->infNFe->transp->vol->esp))? (string) $xml->NFe->infNFe->transp->vol->esp : 0;
            $nfe['purchase_invoice_gross_weight'] =(isset($xml->NFe->infNFe->transp->vol->pesoB))? (string) $xml->NFe->infNFe->transp->vol->pesoB : 0;
            $nfe['purchase_invoice_liquid_weight'] =(isset($xml->NFe->infNFe->transp->vol->pesoL))? (string) $xml->NFe->infNFe->transp->vol->pesoL : 0;
            $nfe['purchase_invoice_total'] = (float) $xml->NFe->infNFe->total->ICMSTot->vNF;

            // Loop através dos itens da NF-e
            foreach ($xml->NFe->infNFe->det as $item)
            {
                $PurchaseInvoiceProducts = array($item);
            }
        }

        $PurchaseOrder = PurchaseOrder::selectRaw('id_purchase_order, spb.id_purchase_budget, purchase_budget_shippingprice, purchase_order_discount')
                                        ->selectRaw('sum(budget_product_price * budget_product_qty) * (1 - (purchase_order_discount / 100)) as budget_product_total')
                                        ->leftJoin('sys_purchase_budgets as spb', 'sys_purchase_orders.id_purchase_budget', '=', 'spb.id_purchase_budget')
                                        ->leftJoin('sys_purchase_budget_products', 'spb.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
                                        ->where('id_purchase_order', $input['id'])
                                        ->groupBy('spb.id_purchase_budget', 'id_purchase_order')
                                        ->first(); // pegar os dados da order
        $PurchaseBudget = PurchaseBudgets::find($PurchaseOrder->id_purchase_budget); // apenas para pegar o fornecedor e transporadora

        $provider = Providers::find($PurchaseBudget->id_provider); // fornecedor

        $shipping = Shippings::find($PurchaseBudget->id_shipping); // transporatadora

        $order_payments = PurchaseOrderPayments::selectRaw('id_purchase_order_payment as id, purchase_order_payment_number as number')
                                                ->selectRaw('purchase_order_payment_value as value, purchase_order_payment_type as type, purchase_order_payment_user_name as user')
                                                ->selectRaw('DATE_FORMAT(purchase_order_payment_date, "%d/%m/%Y") as date')
                                                ->where('id_purchase_order', $input['id'])->get()->toArray(); // pagamentos

        $products = PurchaseBudgetProducts::selectRaw('sys_products.*')
                                            ->selectRaw('budget_product_price as price, budget_product_qty as quantity, (budget_product_price * budget_product_qty) as total_price')
                                            ->leftJoin('sys_products', 'sys_purchase_budget_products.id_product', '=', 'sys_products.id_product')
                                            ->where('id_purchase_budget', $PurchaseOrder->id_purchase_budget)
                                            ->get()->toArray(); // produtos

        return view("purchase_order.launch_nf", compact('company', 'shipping', 'provider', 'order_payments', 'PurchaseOrder', 'products', 'nfe','PurchaseInvoiceProducts'));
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
                'purchase_request_status' => 6,
            ]);
            
            $invoice = PurchaseInvoice::create([
                'id_purchase_order' => $id,
                'id_provider' => $input['id_provider'],
                'purchase_invoice_number' => $input['purchase_invoice_number'],
                'purchase_invoice_serie' => $input['purchase_invoice_serie'],
                'purchase_invoice_access_key' => $input['purchase_invoice_access_key'],
                'purchase_invoice_auth_protocol' => $input['purchase_invoice_auth_protocol'],
                'purchase_invoice_nature' => $input['purchase_invoice_nature'],
                'purchase_invoice_emission_date' => $input['purchase_invoice_emission_date'],
                'purchase_invoice_exit_date' => $input['purchase_invoice_exit_date'],
                'purchase_invoice_exit_hour' => $input['purchase_invoice_exit_hour'],
                'id_shipping' => $input['id_shipping'],
                'purchase_invoice_bc_icms' => $input['purchase_invoice_bc_icms'],
                'purchase_invoice_val_icms' => $input['purchase_invoice_val_icms'],
                'purchase_invoice_bc_icms_st' => $input['purchase_invoice_bc_icms_st'],
                'purchase_invoice_val_icms_st' => $input['purchase_invoice_val_icms_st'],
                'purchase_invoice_total_products' => $input['purchase_invoice_total_products'],
                'purchase_invoice_shipping_price' => $input['purchase_invoice_shipping_price'],
                'purchase_invoice_security_price' => $input['purchase_invoice_security_price'],
                'purchase_invoice_discount' => $input['purchase_invoice_discount'],
                'purchase_invoice_val_ipi' => $input['purchase_invoice_val_ipi'],
                'purchase_invoice_total' => $input['purchase_invoice_total'],
                'purchase_invoice_expenses' => $input['purchase_invoice_expenses'],
                'purchase_invoice_type_shipping' => $input['purchase_invoice_type_shipping'],
                'purchase_invoice_antt' => $input['purchase_invoice_antt'],
                'purchase_invoice_vehicle_plate' => $input['purchase_invoice_vehicle_plate'],
                'purchase_invoice_volume' => $input['purchase_invoice_volume'],
                'purchase_invoice_species' => $input['purchase_invoice_species'],
                'purchase_invoice_gross_weight' => $input['purchase_invoice_gross_weight'],
                'purchase_invoice_liquid_weight' => $input['purchase_invoice_liquid_weight'],
            ]);

            foreach($input['id_product'] as $index => $data){
                $batch = ProductBatches::create([
                    'product_batch_name' => $input['product_batch_name'][$index],
                    'product_batch_price' => $input['purchase_invoice_product_price'][$index],
                    'product_batch_qty' => $input['purchase_invoice_product_qty'][$index],
                    'product_batch_act_qty' => $input['purchase_invoice_product_qty'][$index],
                    'product_batch_ipi' => $input['purchase_invoice_product_alq_ipi'][$index], // rever com felipe se é a aliq ou valor
                    'product_batch_icms' => $input['purchase_invoice_product_alq_icms'][$index], // rever com felipe se é a aliq ou valor
                    'id_product' => $data,
                    'id_stock' => $PurchaseRequest->id_stock,
                    'product_batch_validity' => $input['product_batch_validity'][$index],
                ]);

                PurchaseInvoiceProducts::create([
                    'id_purchase_invoice' => $invoice->id_purchase_invoice,
                    'id_product' => $data,
                    'purchase_invoice_product_total' => $input['purchase_invoice_product_total'][$index],
                    'purchase_invoice_product_qty' => $input['purchase_invoice_product_qty'][$index],
                    'purchase_invoice_product_price' => $input['purchase_invoice_product_price'][$index],
                    'purchase_invoice_product_ncmsh' => $input['purchase_invoice_product_ncmsh'][$index],
                    'purchase_invoice_product_cst' => $input['purchase_invoice_product_cst'][$index],
                    'purchase_invoice_product_cfop' => $input['purchase_invoice_product_cfop'][$index],
                    'purchase_invoice_product_alq_ipi' => $input['purchase_invoice_product_alq_ipi'][$index],
                    'purchase_invoice_product_bcicms' => $input['purchase_invoice_product_bcicms'][$index],
                    'purchase_invoice_product_alq_icms' => $input['purchase_invoice_product_alq_icms'][$index],
                    'purchase_invoice_product_val_icms' => $input['purchase_invoice_product_val_icms'][$index],
                    'purchase_invoice_product_bcicms_st' => $input['purchase_invoice_product_bcicms_st'][$index],
                    'purchase_invoice_product_alq_icms_st' => $input['purchase_invoice_product_alq_icms_st'][$index],
                    'purchase_invoice_product_val_icms_st' => $input['purchase_invoice_product_val_icms_st'][$index],
                    'id_product_batch' => $batch->id_product_batch,
                ]);
            }
            if($input['cte_serie'])
            {
                $cte = CteInvoice::create([
                    'cte_invoice_serie' => $input['cte_serie'],
                    'cte_invoice_subserie' => $input['cte_subserie'],
                    'cte_invoice_number' => $input['cte_number'],
                    'cte_invoice_access_key' => $input['cte_access_key'],
                    'cte_invoice_data' => $input['purchase_invoice_emission_date'],
                    'cte_invoice_total' => $input['cte_total'],
                    'cte_invoice_bc_icms' => $input['cte_bc_icms'],
                    'cte_invoice_icms_value' => $input['cte_icms_value'],
                    'cte_invoice_cfop' => $input['cte_cfop'],
                    'id_purchase_invoice' => $invoice->id_purchase_invoice
                ]);
                $NewCashbook = Cashbooks::create([
                    'id_purchase_order' => $id,
                    'cashbook_title' => 'CTE:'.$input['cte_number'].' / R$ '.number_format($splitPrice,2,',','.'),
                    'cashbook_description' => 'PAGAMENTO DO CTE '.$input['cte_number']. ' REFERENTE A OC: '.$id,
                    'cashbook_type' => 1,
                    'cashbook_date' => date(),
                    'cashbook_value' => $cte['cte_invoice_total'],
                    'cashbook_recurrence' => 0,
                    'cashbook_paymentinfo' => 0,
                ]);
            }
        } catch(Exception $e){
            DB::rollback();
        }
    }

    public function cancelOrder($id){
        $order = PurchaseOrder::find($id);
        $purchase = PurchaseRequest::find($order->id_purchase_request);
        $payments = PurchaseOrderPayments::where('id_purchase_order', $id)->get();

        //financeiro
        $Cashbooks = Cashbooks::where('id_purchase_order', $id)->get();
        if($Cashbooks){
            foreach ($Cashbooks as $key => $value) {

                //registros
                $register = CashbookRegisters::where('id_cashbook', $value->id_cashbook)->get();
                foreach ($register as $key => $value) {
                    # code...
                    CashbookRegisters::find($value['id_cashbook_register'])->forceDelete();
                }

                //boletos
                $billets = Billets::where('id_cashbook', $value->id_cashbook)->get();
                foreach ($billets as $key => $value) {
                    # code...
                    Billets::find($value['id_billet'])->forceDelete();
                }

                //checks
                $checks = Checks::where('id_cashbook', $value->id_cashbook)->get();
                foreach ($checks as $key => $value) {
                    # code...
                    Checks::find($value['id_check'])->forceDelete();
                }

                Cashbooks::find($value['id_cashbook'])->forceDelete();
                
            }
        }

        //pagamentos
        $payments = PurchaseOrderPayments::where('id_purchase_order', $id)->get();
        if($payments){
            foreach ($payments as $key => $value) {
                # code...
                PurchaseOrderPayments::find($value['id_purchase_order_payment'])->forceDelete();
            }
        }

        //Estoque
        $batch = ProductBatches::where('id_purchase_order', $id)->get();
        if($batch){
            foreach ($batch as $key => $value) {
                # code...
                ProductBatches::find($value['id_product_batch'])->forceDelete();
            }
        }

        //NOTA
        $invoice = PurchaseInvoice::where('id_purchase_order', $id)->get();
        if($invoice){
            foreach ($invoice as $key => $value) {
                # code...
                $product = PurchaseInvoiceProducts::where('id_purchase_invoice', $value->id_purchase_invoice)->get();
                foreach ($product as $key => $value) {
                    # code...
                    PurchaseInvoiceProducts::find($value['id_purchase_invoice_product'])->forceDelete();
                }

                PurchaseInvoice::find($value['id_purchase_invoice'])->forceDelete();
                
            }
        }

        $purchase->purchase_request_status = 5;
        $order->id_status = 4;
        $order->save();
        $purchase->save();
    }
}
