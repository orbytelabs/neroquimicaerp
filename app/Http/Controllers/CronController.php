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
            $client = new \GuzzleHttp\Client();

            foreach ($Queue as $key => $value) {
                $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$value['queue_invoice_id'], [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                        'Content-Type' => 'application/json',
                    ],
                    // 'body' => json_encode($NFe)
                ]);
                $data = json_decode( (string) $response2->getBody(), true );
                echo '<br />' . json_encode($data);
            }

        }
    }

}