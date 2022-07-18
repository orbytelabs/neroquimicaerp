<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceProducts;
use App\Models\PurchaseOrderPayments;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ProductBatches;
use Auth;
use DB;

class PurchaseInvoiceController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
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
                    'purchase_invoice_product_alo_ipi' => $input['purchase_invoice_product_ipi'][$index],
                    'purchase_invoice_product_val_icms' => $input['purchase_invoice_product_val_icms'][$index],
                    'purchase_invoice_product_alo_icms' => $input['purchase_invoice_product_alo_icms'][$index],
                ]);

                ProductBatches::create([
                    'product_batch_name' => $input['product_batch_name'][$index],
                    'product_batch_price' => $input['purchase_invoice_product_val_un'][$index],
                    'product_batch_qty' => $input['purchase_invoice_product_qty'][$index],
                    'product_batch_act_qty' => $input['purchase_invoice_product_qty'][$index],
                    'product_batch_ipi' => $input['purchase_invoice_product_ipi'][$index],
                    'product_batch_icms' => $input['purchase_invoice_product_alo_icms'][$index],
                    'id_product' => $data,
                    'id_stock' => $PurchaseRequest->stock_id,
                    'product_bacth_validity' => $input['product_bacth_validity'][$index],
                ]);
            }
        } catch(Exception $e){
            DB::rollback();
        }
    }
}
