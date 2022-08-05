<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaleInvoice;
use App\Models\Sales;
use App\Models\SaleProducts;
use App\Models\ProductBatches;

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

                if($sale->sale_payment_method == 3)
                    $sale->sale_status = 'Aguardando Emissão Boleto';
                else
                    $sale->sale_status = 'Aguardando inicio do transporte';

                $saleProduct = SaleProducts::where('id_sale', $sale->id_sale);

                foreach($saleProduct as $index => $data){ // se a NF foi aprovada, zera o estoque de venda.
                    $batch = ProductBatches::find($data->id_product_batch);

                    $batch->product_batch_act_qty = 0;
                    $batch->save();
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
}
