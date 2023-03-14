<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cashbooks;
use App\Models\Billets;
use App\Models\Checks;
use App\Models\Sales;
use App\Models\SaleProducts;
use App\Models\SaleInvoice;
use App\Models\PurchaseOrder;
use App\Models\CashbookRegisters;
use App\Models\Shippings;
use App\Models\Company;
use App\Models\ProductBatches;
use App\Models\Clients;
use App\Models\BankAccountTransations;
use App\Models\InvoiceSingle;
use App\Models\PurshaseInvoice;
use App\Models\Quotations;
use App\Models\QueueInvoices;
use Auth;
use URL;
use DB;


class CronController extends Controller
{
    

    public function checkNFe(){

        $Queue = QueueInvoices::where('queue_invoice_status', '<>', 'Negada')->where('queue_invoice_status', '<>', 'Autorizada')->get();
        if($Queue){
            echo "<br />Fila:";
            
            $client = new \GuzzleHttp\Client();
            
            foreach ($Queue as $key => $value) {
                echo "<br />Nota: ".$value['queue_invoice_id']." / Status: ".$value['queue_invoice_status'];
                
                $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$value['queue_invoice_id'], [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                        'Content-Type' => 'application/json',
                    ],
                    // 'body' => json_encode($NFe)
                ]);
                $data = json_decode( (string) $response2->getBody(), true );
                if($data['status'] == 'Autorizada' && $value['id_sale']){

                    $invoice = SaleInvoice::create([
                        'sale_invoice_code' => $data['id'],
                        'sale_invoice_description' => $data['informacoesAdicionais'],
                        'sale_invoice_nature' => 'VENDA',
                        'sale_invoice_expenses' => 0,
                        'sale_invoice_weight' => 0,
                        'sale_invoice_liquid_weight' => 0,
                        'sale_invoice_nfe_key' => $data['chaveAcesso'],
                        'sale_invoice_delivery_method' => 1,
                        'sale_invoice_volume' => 0,
                        'sale_invoice_delivery_time' => 0,
                        'sale_invoice_payment_terms' => 0,
                        'sale_invoice_status' => $data['status'],
                        'sale_invoice_status_desc' => null,
                        'sale_invoice_pdf' => $data['linkDanfe'],
                        'sale_invoice_xml' => $data['linkDownloadXml'],
                        'sale_invoice_number' => $data['numero'],
                        'sale_invoice_serie' => $data['serie'],
                        'sale_invoice_access_key' => $data['chaveAcesso'],
                        'sale_invoice_auth_date' => $data['dataAutorizacao'],
                        'sale_invoice_protocol' => $data['protocolo']['numero'],
                        'sale_invoice_cst_icms' => $data['itens'][0]['impostos']['icms']['origem'] . $NFe['itens'][0]['impostos']['icms']['situacaoTributaria'],
                        'id_sale' => $value['id_sale']
                    ]);
            
                    $sale = Sales::find($value['id_sale']);
            
                    $sale->sale_status = 'Aguardando inicio do transporte';
                    $sale->save();
        
                    $SaleProduct = SaleProducts::selectRaw('(sale_product_sale_price*sale_product_quantity) as total')->where('id_sale', $sale->id_sale)->first();
                    $splitPrice = $SaleProduct->total/count(explode('/', $sale->sale_payment_terms));
                    $Client = Clients::find($sale->id_client);
                    $Company = Company::find(1);
        
                    if($sale->sale_financial_regime == 0){
                        //Cria registro Financeiros
                        foreach(explode('/', $sale->sale_payment_terms) as $i => $dia){
        
                            
                            $NewCashbook = Cashbooks::create([
                                'id_sale' => $sale->id_sale,
                                'cashbook_title' => 'OV:'.$sale->sale_code.' / R$ '.number_format($splitPrice,2,',','.'),
                                'cashbook_description' => 'RECEBIMENTO DA VENDA '.$sale->sale_code. ' PAGA PELO CLIENTE '.$Client->client_name,
                                'cashbook_type' => 0,
                                'cashbook_date' => date('Y-m-d', strtotime('+'.$dia.' days')),
                                'cashbook_value' => $splitPrice,
                                'cashbook_recurrence' => 0,
                                'cashbook_paymentinfo' => 0,
                            ]);
        
                            if($sale->sale_payment_method == 2){
                                //Cria Boletos
                               Billets::create([
                                   'billet_number' => '00'.$i,
                                   'billet_recipient' => $Client->client_name,
                                   'billet_payer' => $Company->company_name,
                                   'billet_number_barcode' => '0',
                                   'billet_value' => $splitPrice,
                                   'billet_maxdate' => date('Y-m-d', strtotime('+'.$dia.' Days')),
                                   'billet_status' => 0,
                                   'id_sale' => $sale->id_sale,
                                   'id_cashbook' => $NewCashbook->id_cashbook
                               ]);
                           }
                           if($sale->sale_payment_method == 6){
                               //Cria Cheques
                               Checks::create([
                                   'check_number' => '00'.$i,
                                   'check_value' => $splitPrice,
                                   'check_crossed' => 0,
                                   'check_nominal' => 0,
                                   'check_maxdate' => date('Y-m-d', strtotime('+'.$dia.' Days')),
                                   'check_status' => 0,
                                   'id_sale' => $sale->id_sale,
                                   'id_cashbook' => $NewCashbook->id_cashbook
                               ]);
                           }
                        }
                        $SaleProduct = SaleProducts::where('id_sale', $sale->id_sale)->get();
        
                        foreach($SaleProduct as $i => $p){
        
                            $lote = ProductBatches::find($p->id_product_batch);
                            $lote->product_batch_act_qty = $lote->product_batch_act_qty - $p->sale_product_quantity;
                            $lote->save();
        
                        }
        
                    }
                    echo "<br /> Nota emitida adicionada a venda";

                    $NF = QueueInvoices::find($value['id_queue_invoice']);
                    $NF->queue_invoice_status = $data['status'];
                    $NF->save();
                }
                if($data['status'] == 'Negada' && $value['id_sale']){
                    dd($value['id_sale']);
                    $sale = Sales::find($value['id_sale']);
                    $sale->sale_status = 'NF Negada';
                    $sale->save();

                    $NF = QueueInvoices::find($value['id_queue_invoice']);
                    $NF->queue_invoice_status = $data['status'];
                    $NF->save();

                    echo "<br />Informado a negativa da nota: ".$value['id_queue_invoice'];
                }
            }

        }
    }

}