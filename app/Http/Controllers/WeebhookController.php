<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaleInvoice;
use App\Models\Sales;
use App\Models\SaleProducts;
use App\Models\StockRequisitions;
use App\Models\ProductBatches;
use App\Models\StockRequisitionProducts;
use App\Models\Cashbooks;
use App\Models\Clients;
use App\Models\QuotationCheck;
use App\Models\SeleBillet;

class WeebhookController extends Controller
{
    public function nfe(Request $request){
        $input = $request->input();

        if($input['tipo'] == 'NFC-e' && $input['empresaId'] == '260930C1-3497-49F7-BB3A-D8A5F6700600')
        {
            $invoice = SaleInvoice::where('sale_invoice_code', $input['nfeId']);
            $sale = Sales::find($Invoice->id_sale);

            $invoice->sale_invoice_status = $input['nfeStatus'];
            $invoice->sale_invoice_status_desc = $input['nfeMotivoStatus'];
            $invoice->sale_invoice_number = $input['nfeNumero'];
            $invoice->sale_invoice_serie = $input['nfeSerie'];
            $invoice->sale_invoice_access_key = $input['nfeChaveAcesso'];
            $invoice->sale_invoice_protocol = $input['nfeNumeroProtocolo'];

            if($input['nfeStatus'] == 'Autorizada'){
                $invoice->sale_invoice_auth_date = $input['nfeDataAutorizacao'];
                $invoice->sale_invoice_pdf = $input['nfeLinkDanfe'];
                $invoice->sale_invoice_xml = $input['nfeLinkXml'];

                if($sale->sale_payment_method == 3 && $invoice->sale_invoice_nature == 'Venda'){
                    $sale->sale_status = 'Aguardando Emissão Boleto';
                }
                else{
                    $sale->sale_status = 'Aguardando inicio do transporte';
                }

                if($invoice->sale_invoice_nature == 'Devolução de Terceiros'){
                    $this->_entraEstoque($sale,$invoice);
                    $this->_removeCashbooks($sale);
                }
                elseif($invoice->sale_invoice_nature == 'Devolução'){
                    $this->_saiEstoque($sale);
                    $this->_removeCashbooks($sale);
                }
                elseif($invoice->sale_invoice_nature == 'Remessa'){
                    $this->_saiEstoque($sale);
                }
                elseif($invoice->sale_invoice_nature == 'Venda'){
                    $this->_saiEstoque($sale);
                    $this->_cashbooks($sale);
                }
                
            }
            else if($input['nfeStatus'] == 'Negada'){
                $sale->sale_status = 'NF Negada';
            }
            else if($input['nfeStatus'] == 'Cancelada'){
                $invoice->sale_invoice_cancel_date = $input['nfeDataAutorizacao'];
                $invoice->sale_invoice_pdf = $input['nfeLinkDanfe'];
                $invoice->sale_invoice_xml = $input['nfeLinkXml'];

                $sale->sale_status = 'NF Cancelada';
            }
            else if($input['nfeStatus'] == 'CancelamentoNegado'){
                $sale->sale_status = 'Cancelamento da NF Negado';
            }

            $invoice->save();
            $sale->save();
        }

        return $input;
    }

    public function _saiEstoque($sale){
        $saleProduct = SaleProducts::where('id_sale', $sale->id_sale);

        foreach($saleProduct as $index => $data){ // se a NF foi aprovada, zera o estoque de venda.
            $batch = ProductBatches::find($data->id_product_batch);

            $batch->product_batch_act_qty = 0;
            $batch->save();
        }
    }

    public function _entraEstoque($sale, $invoice){
        $saleProduct = SaleProducts::where('id_sale', $sale->id_sale);

        //Cria requisição de transferencia de estoque para devolver ao estoque original
        $newStockRequisition = StockRequisitions::create([
            'stock_requisition_origin' => 2,
            'stock_requisition_requester' => 1,
            'stock_requisition_destiny' => null,
            'stock_requisition_obs' => 'Requisição gerada automaticamente pelo sistema após a confirmação da devolução dos itens através da NF: '.$invoice->sale_invoice_number,
            'stock_requisition_status'=> 0
        ]);

        foreach($saleProduct as $index => $data){ // se a NF foi aprovada, zera o estoque de venda.
            $batch = ProductBatches::find($data->id_product_batch);

            $batch->product_batch_act_qty = $saleProduct->sale_product_quantity;
            $batch->save();

            //Insere produtos na requisição de estoque
            StockRequisitionProducts::create([
                'id_product' => $batch->id_product,
                'stock_requisition_product_qty' => $saleProduct->sale_product_quantity,
                'id_stock_requisition' => $newStockRequisition->id_stock_requisition,
                'id_product_batch' => $batch->id_batch,
            ]);
        }

        
        
    }

    public function _cashbooks($sale){

        //Verifica quantidade de parcelas e seus valores
        $Terms = explode('/',$sale->sale_payment_terms);
        $Recurrence = count($Terms);
        $SaleProduct = SaleProducts::selectRaw('SUM(sale_product_total_price) as total')->where('id_sale', $sale->id_sale)->first();
        $splitPrice = $saleProduct->total/$Recurrence;
        $Client = Clients::find($sale->id_client);
        $Billets = SaleBillet::where('id_sale', $sale->id_sale)->get();
        $Check = QuotationCheck::where('id_sale', $sale->id_sale)->get();
        $Company = Company::find(1);

        foreach($Terms as $index => $term){
            $custom_date = date('Y-m-d', strtotime('+'.$term.' days'));
            

            $NewCashbook = Cashbooks::create([
                'id_sale' => $sale->id_sale,
                'cashbook_title' => 'OV:'.$sale->sale_code.' / R$ '.number_format($splitPrice,2,',','.'),
                'cashbook_description' => 'RECEBIMENTO DA VENDA '.$sales->sale_code. ' QUE SERÁ / FOI PAGA PELO CLIENTE '.$Client->client_name,
                'cashbook_type' => 0,
                'cashbook_date' => $custom_date,
                'cashbook_value' => $splitPrice,
                'cashbook_recurrence' => 0,
                'cashbook_paymentinfo' => 0,
            ]);

            if($sale->sale_payment_method == 2){
                 //Cria Boletos
                Billets::create([
                    'billet_number' => isset($Billets['billet_number'][$index]) && $Billets['billet_number'][$index] ? $Billets['billet_number'][$index] : null,
                    'billet_recipient' => $Client->client_name,
                    'billet_payer' => $Company->company_name,
                    'billet_number_barcode' => '0',
                    'billet_value' => $splitPrice,
                    'billet_maxdate' => $custom_date,
                    'billet_status' => 0,
                    'id_sale' => $sale->id_sale,
                    'id_cashbook' => $NewCashbook->id_cashbook
                ]);
            }
            if($sale->sale_payment_method == 6){
                //Cria Cheques
                Checks::create([
                    'check_number' => isset($Check['check_number'][$index]) && $Check['check_number'][$index] ? $Check['check_number'][$index] : ($index+1),
                    'check_value' => $splitPrice,
                    'check_crossed' => 0,
                    'check_nominal' => 0,
                    'check_maxdate' => $custom_date,
                    'check_status' => 0,
                    'id_sale' => $sale->id_sale,
                    'id_cashbook' => $NewCashbook->id_cashbook
                ]);
            }
        }
    }
}
