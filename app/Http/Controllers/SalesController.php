<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotations;
use App\Models\Sales;
use App\Models\SaleProducts;
use App\Models\QuotationProducts;
use App\Models\Production;
use App\Models\ProductionProducts;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceCorrections;
use App\Models\Users;
use App\Models\Clients;
use App\Models\Shippings;
use App\Models\ProductBatches;
use App\Models\QuotationCheck;
use App\Models\Company;
use App\Models\BankAccounts;
use App\Models\SaleBillet;
use App\Models\Checks;
use App\Models\SaleServiceExpenses;
use Auth;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request){
        return view('sales.index');
    }

    public function indexNFServices(Request $request){
        return view('sales.nf_services');
    }

    public function indexNFSingle(Request $request){
        return view('sales.nf_single');
    }

    public function storeService(Request $request){
        $input = $request->all();
        // dd($input);

        //Convertendo datas para o padrão americano.
        $date = str_replace('/', '-', $input['quotation_date']);
        $input['quotation_date'] = date('Y-m-d H:i:s', strtotime($date));

        $date = str_replace('/', '-', $input['quotation_validation_date']);
        $input['quotation_validation_date'] = date('Y-m-d H:i:s', strtotime($date));
        $method = null;
        $count = 0;
        //Fim
        
        if($input['id_quotation']){ // caso exista a cotação
            $Sale = Sales::find($input['id_quotation']);
            //$Sale = Sales::where('id_quotation', $input['id_quotation'])->first();

            $method = $Sale->sale_payment_method;
            $count = count(explode('/', $Sale->sale_payment_terms));

            // atualizando cotação.
            $Sale->update([
                'sale_code' => $input['quotation_code'],
                'sale_date' => $input['quotation_date'],
                'sale_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['id_seller'],
                'sale_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'sale_delivery_method' => $input['quotation_delivery_method'],
                'sale_delivery_time' => $input['quotation_delivery_time'],
                'sale_delivery_price' => $input['quotation_delivery_price'],
                'sale_payment_terms' => $input['quotation_payment_terms'],
                'sale_payment_method' => $input['quotation_payment_method'],
                'sale_payment_discount' => $input['quotation_payment_discount'],
                'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : null,
            ]);
        }
        else{ // caso nao exista a venda
            // criando venda
            $Sale = Sales::create([
                'sale_code' => $input['quotation_code'],
                'sale_date' => $input['quotation_date'],
                'sale_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['id_seller'],
                'sale_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'sale_delivery_method' => $input['quotation_delivery_method'],
                'sale_delivery_time' => $input['quotation_delivery_time'],
                'sale_delivery_price' => $input['quotation_delivery_price'],
                'sale_payment_terms' => $input['quotation_payment_terms'],
                'sale_payment_method' => $input['quotation_payment_method'],
                'sale_payment_discount' => $input['quotation_payment_discount'],
                'sale_status' => 1,
                'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : null,
                'sale_type' => $input['quotation_type'],
            ]);
        }

        $to_production = false;
        if(isset($input['id_service_expense'])){
            foreach($input['id_service_expense'] as $index => $data){
                SaleServiceExpenses::create([
                    'id_sale' => $Sale->id_sale,
                    'sale_service_expense_quantity' => $input['sale_service_expense_quantity'][$index],
                    'sale_service_expense_seller_commission' => $input['sale_service_expense_seller_commission'][$index],
                    'sale_service_expense_admin_tax' => $input['sale_service_expense_admin_tax'][$index],
                    'sale_service_expense_packing_price' => $input['sale_service_expense_packing_price'][$index],
                    'sale_service_expense_expenses' => $input['sale_service_expense_expenses'][$index],
                    'sale_service_expense_total_price' => $input['sale_service_expense_total_price'][$index],
                    'id_product_batch' => (isset($input['sale_service_expense_id_batch'][$index]) && $input['sale_service_expense_id_batch'][$index] != 'Produzir' ? $input['service_expense_id_batch'][$index] : null),
                    'id_service_expense' => $data,
                ]);

                if(isset($input['sale_service_expense_id_batch'][$index]) && $input['sale_service_expense_id_batch'][$index] == 'Produzir')
                    $to_production = true;
            }
        }

        $count_terms = count(explode('/', $input['quotation_payment_terms']));

        if($method != $input['quotation_payment_method'] || $count != $count_terms){
            if($input['quotation_payment_method'] != 6){
                $Sale->checks()->delete();
            }
        }

        // decidindo o status inicial da venda.
        $sale_status = 'Aguardando inicio do transporte';
        if($to_production)
            $sale_status = 'Aguardando produção';
        else if($input['quotation_payment_method'] == 2)
            $sale_status = 'Aguardando Emissão Boleto';


        $Sale->sale_status = $sale_status;
        $Sale->save();

        return $Sale->id_sale;
    }

    public function storeSingle(Request $request){
        $input = $request->all();
        //dd($input);

        //Convertendo datas para o padrão americano.
        $date = str_replace('/', '-', $input['quotation_date']);
        $input['quotation_date'] = date('Y-m-d H:i:s', strtotime($date));

        $date = str_replace('/', '-', $input['quotation_validation_date']);
        $input['quotation_validation_date'] = date('Y-m-d H:i:s', strtotime($date));
        $method = null;
        $count = 0;
        //Fim
        
        if($input['id_quotation']){ // caso exista a cotação
            $Sale = Sales::find($input['id_quotation']);
            //$Sale = Sales::where('id_quotation', $input['id_quotation'])->first();

            $method = $Sale->sale_payment_method;
            $count = count(explode('/', $Sale->sale_payment_terms));

            // atualizando cotação.
            $Sale->update([
                'sale_code' => $input['quotation_code'],
                'sale_date' => $input['quotation_date'],
                'sale_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['id_seller'],
                'sale_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'sale_delivery_method' => $input['quotation_delivery_method'],
                'sale_delivery_time' => $input['quotation_delivery_time'],
                'sale_delivery_price' => $input['quotation_delivery_price'],
                'sale_payment_terms' => $input['quotation_payment_terms'],
                'sale_payment_method' => $input['quotation_payment_method'],
                'sale_payment_discount' => $input['quotation_payment_discount'],
                'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : null,
            ]);
        }
        else{ // caso nao exista a venda
            // criando venda
            $Sale = Sales::create([
                'sale_code' => $input['quotation_code'],
                'sale_date' => $input['quotation_date'],
                'sale_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['id_seller'],
                'sale_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'sale_delivery_method' => $input['quotation_delivery_method'],
                'sale_delivery_time' => $input['quotation_delivery_time'],
                'sale_delivery_price' => $input['quotation_delivery_price'],
                'sale_payment_terms' => $input['quotation_payment_terms'],
                'sale_payment_method' => $input['quotation_payment_method'],
                'sale_payment_discount' => $input['quotation_payment_discount'],
                'sale_status' => 1,
                'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : null,
                'sale_type' => $input['quotation_type'],
            ]);
        }

        $count_terms = count(explode('/', $input['quotation_payment_terms']));

        if($method != $input['quotation_payment_method'] || $count != $count_terms){

            
            if($input['quotation_payment_method'] != 6){
                $Sale->checks()->delete();
            }
        }

        return $Sale->id_sale;
    }

    public function storeCheck(Request $request, $id){
        $Sale = Sales::find($id);
        $input = $request->all();
        $checks = [];

        $Sale->checks()->delete();

        foreach($input['check'] as $index => $data){
            $date = str_replace('/', '-', $input['check_date'][$index]);
            $input['check_date'][$index] = date('Y-m-d H:i:s', strtotime($date));

            Checks::create([
                'sale_check_number' => $data,
                'sale_check_value' => $input['check_value'][$index],
                'sale_check_maxdate' => $input['check_date'][$index],
                'id_sale' => $id,
            ]);
        }
    }


    public function list(Request $request){
        $input = $request->all();
        // $search = $request->input('search')['value'];

        $data = Sales::selectRaw('sale_code, sale_shipping_code, sale_status, sys_sales.id_sale, client_name, DATE_FORMAT(sale_date, "%d/%m/%Y") as c_sale_date')
                            ->selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total_selling')
                            ->selectRaw('si.id_sale_invoice, sale_invoice_code,sale_invoice_number,sale_invoice_pdf,sale_invoice_xml,sale_invoice_cancel_code, DATE_FORMAT(si.created_at, "%d/%m/%Y") as sale_invoice_date')
                            ->selectRaw('JSON_ARRAYAGG(JSON_OBJECT("id", id_sale_invoice_correction, "number", sale_invoice_correction_number)) as invoice_correction')
                            ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
                            ->join('sys_sale_products as sp', 'sys_sales.id_sale', '=', 'sp.id_sale')
                            ->leftJoin('sys_sale_invoice as si', 'sys_sales.id_sale', '=', 'si.id_sale')
                            ->leftJoin('sys_sale_invoice_correction as sic', 'si.id_sale_invoice', '=', 'sic.id_sale_invoice')
                            ->where('sys_sales.sale_type', 0)
                            ->groupBy('sys_sales.id_sale', 'si.id_sale_invoice');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function listNFSingle(Request $request){
        $input = $request->all();
        // $search = $request->input('search')['value'];

        $data = Sales::selectRaw('sale_code, sale_shipping_code, sale_status, sys_sales.id_sale, client_name, DATE_FORMAT(sale_date, "%d/%m/%Y") as c_sale_date')
                            ->selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total_selling')
                            ->selectRaw('si.id_sale_invoice, sale_invoice_code, DATE_FORMAT(si.created_at, "%d/%m/%Y") as sale_invoice_date')
                            ->selectRaw('JSON_ARRAYAGG(JSON_OBJECT("id", id_sale_invoice_correction, "number", sale_invoice_correction_number)) as invoice_correction')
                            ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
                            ->join('sys_sale_products as sp', 'sys_sales.id_sale', '=', 'sp.id_sale')
                            ->leftJoin('sys_sale_invoice as si', 'sys_sales.id_sale', '=', 'si.id_sale')
                            ->leftJoin('sys_sale_invoice_correction as sic', 'si.id_sale_invoice', '=', 'sic.id_sale_invoice')
                            ->where('sys_sales.sale_type', 2)
                            ->groupBy('sys_sales.id_sale', 'si.id_sale_invoice');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function listNFServices(Request $request){
        $input = $request->all();
        // $search = $request->input('search')['value'];

        $data = Sales::selectRaw('sale_code, sale_shipping_code, sale_status, sys_sales.id_sale, client_name, DATE_FORMAT(sale_date, "%d/%m/%Y") as c_sale_date')
                            ->selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total_selling')
                            ->selectRaw('si.id_sale_invoice, sale_invoice_code, DATE_FORMAT(si.created_at, "%d/%m/%Y") as sale_invoice_date')
                            ->selectRaw('JSON_ARRAYAGG(JSON_OBJECT("id", id_sale_invoice_correction, "number", sale_invoice_correction_number)) as invoice_correction')
                            ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
                            ->join('sys_sale_products as sp', 'sys_sales.id_sale', '=', 'sp.id_sale')
                            ->leftJoin('sys_sale_invoice as si', 'sys_sales.id_sale', '=', 'si.id_sale')
                            ->leftJoin('sys_sale_invoice_correction as sic', 'si.id_sale_invoice', '=', 'sic.id_sale_invoice')
                            ->where('sys_sales.sale_type', 1)
                            ->groupBy('sys_sales.id_sale', 'si.id_sale_invoice');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function createNF($id){
        $sale = Sales::selectRaw('sys_sales.*, c.*, client_contact_phone')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
        ->leftJoin('sys_client_contacts as cc', 'c.id_client', '=', 'cc.id_client')
        ->where('id_sale', $id)->first();

        $products = SaleProducts::selectRaw('sys_sale_products.*, product_name, product_ncm, product_batch_name')
        ->join('sys_product_batches as pb', 'sys_sale_products.id_product_batch', '=', 'pb.id_product_batch')
        ->join('sys_products as p', 'sys_sale_products.id_product', '=', 'p.id_product')
        ->where('id_sale', $id)->get()->toArray();

        
        return view('sales.create_nf', compact('sale', 'products'));
    }

    public function startShipping(Request $request, $id){
        $input = $request->all();
        $Sale = Sales::find($id);

        $Sale->sale_shipping_code = $input['shipping_code'];
        $Sale->sale_status = 'Produto saiu para entrega'; // aguardando entrega do produto
        $Sale->save();
    }

    public function finalizeShipping($id){
        $Sale = Sales::find($id);
        $Sale->sale_status = 'Finalizado'; // aguardando entrega do produto
        $Sale->save();
    }

    public function cancelNF(Request $request, $id){
        $client = new \GuzzleHttp\Client();
        $Invoice = SaleInvoice::where('id_sale', $id)->first();

        $response = $client->request('DELETE','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$Invoice->sale_invoice_code, [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
        ]);
        $data = json_decode( (string) $response->getBody(), true );


        while($data['status'] != "Cancelada " && $data['status'] != "CancelamentoNegado "){
            $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                    'Content-Type' => 'application/json',
                ],
                // 'body' => json_encode($NFe)
            ]);
            $data = json_decode( (string) $response2->getBody(), true );
        }

        if($data['status'] == 'Cancelada'){

            $Sale = Sales::find($id);
    
            $Sale->sale_status = 'NF Cancelada';
            $Sale->save();

            $Invoice->sale_invoice_cancel_code = $data['protocolo']['numero'];
            $Invoice->sale_invoice_cancel_date = $data['dataAutorizacao'];
            $Invoice->save();
        }
        
        echo json_encode($data);

    }

    public function mirrorNF($id){

        $sale = Sales::selectRaw('sys_sales.*, c.*, client_contact_phone,s.*')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
        ->join('sys_shippings as s', 's.id_shipping', '=', 'sys_sales.id_shipping')
        ->leftJoin('sys_client_contacts as cc', 'c.id_client', '=', 'cc.id_client')
        ->where('id_sale', $id)->first();

        $products = SaleProducts::selectRaw('sys_sale_products.*, product_name,p.*, product_ncm, product_batch_name, (sys_sale_products.sale_product_sale_price * sys_sale_products.sale_product_quantity) as total')
        ->join('sys_product_batches as pb', 'sys_sale_products.id_product_batch', '=', 'pb.id_product_batch')
        ->join('sys_products as p', 'sys_sale_products.id_product', '=', 'p.id_product')
        ->where('id_sale', $id)->get()->toArray();
        foreach($products as $p){
            $total_sale = 0;
            $total_sale = $total_sale + $p['total'];
        }
        $company = Company::find(1)->toArray();
        
        return view('sales.mirror_nf', compact('sale', 'products','company','total_sale'));
    }

    public function generateNF(Request $request, $id){
        $client = new \GuzzleHttp\Client();

        $input = $request->all();
        $count = SaleInvoice::all()->count();

        $Sale = Sales::find($id);
        $Quotation = Quotations::find($Sale->id_quotation);

        $Client = Clients::find($Sale->id_client);
        $Shipping = Shippings::find($Sale->id_shipping);
        
        $total = SaleProducts::selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total, sum(id_sale_product) as total_quantity')
        ->where('id_sale', $id)->first();

        foreach($input['id_product'] as $index => $data){
            SaleProducts::where('id_product', $data)->where('id_sale', $id)
            ->update([
                'sale_product_cest' => $input['product_cest'][$index],
                'sale_product_cfop' => $input['product_cfop'][$index],
                'sale_product_cst' => $input['product_cst'][$index],
            ]);

            QuotationProducts::where('id_product', $data)->where('id_quotation', $Sale->id_quotation)
            ->update([
                'quotation_product_cest' => $input['product_cest'][$index],
                'quotation_product_cfop' => $input['product_cfop'][$index],
                'quotation_product_cst' => $input['product_cst'][$index],
            ]);
        }

        $array_json = [];
        //CartaoDeDebito
        $pagamento = [1 => 'CartaoDeCredito', 2 => 'BoletoBancario', 3 => 'Dinheiro', 4 => 'Outros', 5 => 'Outros', 6 => 'Outros'];
        $tipo_frete = [1 => 'FOP', 2 => 'CIF'];
        $products = SaleProducts::where('id_sale', $id)
        ->join('sys_products as p', 'sys_sale_products.id_product', '=', 'p.id_product')
        ->get()->toArray();

        $tipo_pagamento = 'PagamentoAVista';

        if($input['sale_payment_terms'])
            $tipo_pagamento = 'PagamentoAPrazo';

        $json = '{
            "id": "'.$Sale->sale_code.'",
            "ambienteEmissao": "Homologacao",
            "naturezaOperacao": "'.$input["nature"].'",
            "finalidade": "Normal",
            "consumidorFinal": true,
            "enviarPorEmail": false,
            "nfeReferenciada": {
                "chaveAcesso": "'.$input['nfe_key'].'"
            },
            "dataEmissao": "'.date('d/m/Y').'",
            "pedido": {
                "presencaConsumidor": "OperacaoPresencial",
                "pagamento": {
                    "tipo": "'.$tipo_pagamento.'",
                    "formas": [
                        {
                            "tipo": "'.$pagamento[$Sale->sale_payment_method].'",
                            "valor": "'.($total->total-$Sale->sale_payment_discount).'"
                        }
                    ]
                }
            },';

        if($tipo_pagamento == 'PagamentoAPrazo'){ // caso o pagamento seja a prazo
            $json .= '"cobranca": {
                "fatura": {
                    "numero": "FAT 002456",
                    "desconto": '.$Sale->sale_payment_discount.',
                    "valorOriginal": '.$total->total.'
                },
                "parcelas": [';
                    $method = explode("/", $input['sale_payment_terms']);
                    $parcelas = count($method);

                    if($Sale->sale_payment_method == 6){ // se o metodo escolhido for cheque
                        $checks = QuotationCheck::selectRaw('quotation_check_value, DATE_FORMAT(quotation_check_maxdate, "%d/%m/%Y") as maxdate')
                        ->where('id_quotation', $Quotation->id_quotation)->get()->toArray();

                        $desc = $Sale->sale_payment_discount / $parcelas;

                        foreach($checks as $index => $data){
                            $json .= '{
                                "numero": "00'.($index+1).'",
                                "valor": '.$data['quotation_check_value']-$desc.',
                                "vencimento": "'.$data['maxdate'].'T23:59:00"
                            },';
                        }
                    }
                    else{ // se o metodo for diferente de cheque
                        $desc = $Sale->sale_payment_discount / $parcelas;
                        $valor = $total->total / $parcelas;
                        $valor -= $desc;

                        for($i = 0; $i < $parcelas; $i++){
                            $json .= '{
                                "numero": "00'.($i+1).'",
                                "valor": '.$valor.',
                                "vencimento": "'.date('d/m/Y', strtotime(date('Y-m-d'). ' + '.$method[$i].' days')).'T23:59:00"
                            },';
                        }
                    }
        $json .= ']
            },';
        }

    $json .='"transporte": {
                "frete": {
                    "modalidade": "'.$tipo_frete[$input['sale_delivery_method']].'",
                },
                "enderecoEntrega": {
                    "tipoPessoaDestinatario": "J",
                    "cpfCnpjDestinatario": "'.$this->limpaCPF_CNPJ($Client->client_cnpj).'",
                    "pais": "'.$Client->client_address_country.'",
                    "uf": "'.$Client->client_address_state.'",
                    "cidade": "'.$Client->client_address_city.'",
                    "logradouro": "'.$Client->client_address_street.'",
                    "numero": "'.$Client->client_address_number.'",
                    "complemento": "",
                    "bairro": "'.$Client->client_address_district.'",
                    "cep": "'.$Client->client_cep.'"
                },
                "transportadora": {
                    "usarDadosEmitente": false,
                    "tipoPessoa": "J",
                    "cpfCnpj": "'.$this->limpaCPF_CNPJ($Shipping->shipping_cnpj).'",
                    "nome": "'.$Shipping->shipping_name.'",
                    "inscricaoEstadual": "'.$Shipping->shipping_ie.'",
                    "enderecoCompleto": "'.$Shipping->shipping_address_street.', '.$Shipping->shipping_address_number.', '.$Shipping->shipping_address_district.' - '.$Shipping->shipping_address_city.'",
                    "uf": "'.$Shipping->shipping_address_state.'",
                    "cidade": "'.$Shipping->shipping_address_city.'"
                },
                "veiculo": {
                    "placa": "",
                    "uf": ""
                },
                "volume": {
                    "quantidade": '.($input['volume'] ? $input['volume'] : 0).',
                    "especie": "",
                    "marca": "",
                    "numeracao": "",
                    "pesoBruto": '.($input['weight'] ? $input['weight'] : 0).',
                    "pesoLiquido": '.($input['liquid_weight'] ? $input['liquid_weight'] : 0).'
                }
            },
            "cliente": {
                "endereco": {
                    "pais": "'.$Client->client_address_country.'",
                    "uf": "'.$Client->client_address_state.'",
                    "cidade": "'.$Client->client_address_city.'",
                    "logradouro": "'.$Client->client_address_street.'",
                    "numero": "'.$Client->client_address_number.'",
                    "complemento": "",
                    "bairro": "'.$Client->client_address_district.'",
                    "cep": "'.$Client->client_cep.'"
                },
                "tipoPessoa": "J",
                "nome": "'.$Client->client_name.'",
                "email": "'.$Client->client_email.'",
                "cpfCnpj": "'.$this->limpaCPF_CNPJ($Client->client_cnpj).'",
                "inscricaoMunicipal": "",
                "inscricaoEstadual": "'.$Client->client_ie.'",
                "indicadorContribuinteICMS": "",
                "telefone": "'.$input['client_contact_phone'].'"
            },
            "itens": [';
                foreach($products as $index => $data){
                    $link = 'https://apidoni.ibpt.org.br/api/v1/produtos';

                    $json .= '{
                        "cfop": "'.$data['sale_product_cfop'].'",
                        "codigo": "'.$data['product_sku'].'",
                        "descricao": "'.$data['product_name'].'",
                        "sku": "'.$data['product_sku'].'",
                        "ncm": "'.$data['product_ncm'].'",
                        "cest": "'.$data['sale_product_cest'].'",
                        "quantidade": '.$data['sale_product_quantity'].',
                        "unidadeMedida": "'.$data['product_unit'].'",
                        "valorUnitario": '.$data['sale_product_sale_price'].',
                        "descontos":  '.(($Sale->sale_payment_discount / $total->total_quantity) / $data['sale_product_quantity']).',
                        "frete": '.$data['sale_product_shipping_price'].',
                        "impostos": {
                            "percentualAproximadoTributos": {
                                "detalhado": {
                                    "percentualFederal": 0,
                                    "percentualEstadual": 0,
                                    "percentualMunicipal": 0,
                                },
                                "fonte": "De Olho no Imposto"
                            },
                            "icms": {
                                "situacaoTributaria": "'.$data['sale_product_cst'][1].$data['sale_product_cst'][2].'",
                                "origem": '.$data['sale_product_cst'][0].',
                                "aliquota": '.$data['sale_product_icms'].',
                            },
                            "pis": {
                                "situacaoTributaria": "'.$data['product_pis'].'",
                            },
                            "cofins": {
                                "situacaoTributaria": "'.$data['product_pis'].'",
                            },
                            "ipi": {
                                "aliquota": 0,
                            }
                        },
                    },';

                    $batch = ProductBatches::where('id_product_batch', $data['id_product_batch'])->first();
                    $batch->product_batch_act_qty -= $data['sale_product_quantity'];

                    $new_batch = ProductBatches::create([
                        'product_batch_name' => 'NQPOV-'.strtoupper(substr(md5(date('Y-m-d H:i:s')), 0, 8)),
                        'product_batch_price' => $batch->product_batch_price,
                        'product_batch_qty' => $data['sale_product_quantity'],
                        'product_batch_validity' => $batch->product_batch_validity,
                        'product_batch_ipi' => $batch->product_batch_ipi,
                        'product_batch_icms' => $batch->product_batch_icms,
                        'id_product' => $batch->id_product,
                        'id_stock' => 2,
                        'product_batch_act_qty' => $data['sale_product_quantity'],
                    ]);

                    SaleProducts::find($data['id_sale_product'])->update([
                        'id_product_batch' => $new_batch->id_product_batch,
                    ]);
                }
        $json .= '],
            "informacoesAdicionais": "'.$input['description'].'"
        }';

        $json = (str_replace("\n", "", $json));

        // $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
        //     'headers' => [
        //       'Accept' => 'application/json',
        //       'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
        //       'Content-Type' => 'application/json',
        //     ],
        //     'body' => $json
        // ]);

        $Sale->update([
            'sale_delivery_time' => $input['sale_delivery_time'],
            'sale_delivery_method' => $input['sale_delivery_method'],
            'sale_payment_terms' => $input['sale_payment_terms'],
            'sale_status' => 'Aguardando Aprovação da NF',
        ]);

        $Quotation->update([
            'quotation_delivery_time' => $input['sale_delivery_time'],
            'quotation_delivery_method' => $input['sale_delivery_method'],
            'quotation_payment_terms' => $input['sale_payment_terms'],
            'quotation_status' => 4, // NF gerada.
        ]);

        SaleInvoice::create([
            'sale_invoice_code' => $Sale->sale_code,
            'sale_invoice_description' => $input['description'],
            'sale_invoice_nature' => $input['nature'],
            'sale_invoice_expenses' => $input['expenses'],
            'sale_invoice_weight' => $input['weight'],
            'sale_invoice_liquid_weight' => $input['liquid_weight'],
            'sale_invoice_nfe_key' => $input['nfe_key'],
            'sale_invoice_volume' => $input['volume'],
            'sale_invoice_delivery_time' => $input['sale_delivery_time'],
            'sale_invoice_delivery_method' => $input['sale_delivery_method'],
            'sale_invoice_payment_terms' => $input['sale_payment_terms'],
            'sale_invoice_cst_icms' => '000',
            'sale_invoice_cst_ipi' => '000',
            'id_sale' => $id,
        ]);
    }

    public function editNF($id){
        $invoice = SaleInvoice::selectRaw('sys_sale_invoice.*, sys_sales.*, c.*, client_contact_phone')
        ->join('sys_sales', 'sys_sales.id_sale', '=', 'sys_sale_invoice.id_sale')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
        ->leftJoin('sys_client_contacts as cc', 'c.id_client', '=', 'cc.id_client')
        ->where('sys_sale_invoice.id_sale', $id)->whereNull('sale_invoice_cancel_code')
        ->first();
        
        $products = SaleProducts::selectRaw('sys_sale_products.*, product_name, product_ncm, product_batch_name')
        ->join('sys_product_batches as pb', 'sys_sale_products.id_product_batch', '=', 'pb.id_product_batch')
        ->join('sys_products as p', 'sys_sale_products.id_product', '=', 'p.id_product')
        ->where('id_sale', $id)->get()->toArray();

        return view('sales.edit_nf', compact('invoice', 'products'));
    }

    public function correctionNF(Request $request, $id){
        $client = new \GuzzleHttp\Client();
        $text = '';
        $invoice = SaleInvoice::where('sys_sale_invoice.id_sale', $id)->first();
        
        if($input['sale_invoice_delivery_time'] != $invoice->sale_invoice_delivery_time){
            if($text != '')
                $text .= ', ';

            $text .= 'prazo de entrega alterado para: '.$input['sale_invoice_delivery_time'];
        }

        if($input['sale_invoice_volume'] != $invoice->sale_invoice_volume){
            if($text != '')
                $text .= ', ';

            $text .= 'volume alterado para: '.$input['sale_invoice_volume'];
        }

        if($input['sale_invoice_weight'] != $invoice->sale_invoice_weight){
            if($text != '')
                $text .= ', ';

            $text .= 'peso bruto alterado para: '.$input['sale_invoice_weight'];
        }

        if($input['sale_invoice_liquid_weight'] != $invoice->sale_invoice_liquid_weight){
            if($text != '')
                $text .= ', ';

            $text .= 'peso liquido alterado para: '.$input['sale_invoice_liquid_weight'];
        }

        if($input['sale_invoice_nature'] != $invoice->sale_invoice_nature){
            if($text != '')
                $text .= ', ';

            $text .= 'natureza da operação alterada para: '.$input['sale_invoice_nature'];
        }

        if($input['expenses'] != $invoice->expenses){
            if($text != '')
                $text .= ', ';

            $text .= 'outras despesas alterada para: '.$input['expenses'];
        }

        foreach($input['id_product'] as $index => $data){
            $product = SaleProducts::where('id_product', $data)
            ->where('id_sale', $id)->first();

            if($product->product_cfop != $input['product_cfop'][$index]){
                if($text != '')
                    $text .= ', ';

                $text .= 'cfop do produto '.$product->product_name.' alterado para: '.$input['product_cfop'][$index];
            }
        }

        $count = SaleInvoiceCorrections::where('id_sale_invoice', $invoice->id_sale_invoice)->count();

        $NFe = [
            "id" => "correc-nfe".$invoice->id_sale_invoice."-".($count+1),
            "ambienteEmissao" => "Producao",
            "numero" => $count+1,
            "correcao" => $text,
            "nfe" => [
                "id" => $invoice->sale_invoice_code,
            ]
        ]

        $client = new \GuzzleHttp\Client();

        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/cartaCorrecao', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => json_encode($NFe),
        ]);

        SaleInvoiceCorrections::create([
            'sale_invoice_correction_code' => 'correc-nfe'.$invoice->id_sale_invoice.'-'.($count+1),
            'sale_invoice_correction_number' => ($count+1),
            'sale_invoice_correction_description' => $text,
            'id_sale_invoice' => $invoice->id_sale_invoice,
        ]);

        $data = json_decode( (string) $response2->getBody(), true );
        echo json_encode($data);

        return json_encode($data);
    }

    // public function limpaCPF_CNPJ($valor){
    //     $valor = trim($valor);
    //     $valor = str_replace(".", "", $valor);
    //     $valor = str_replace(",", "", $valor);
    //     $valor = str_replace("-", "", $valor);
    //     $valor = str_replace("/", "", $valor);
    //     return $valor;
    // }

    public function consultCorrectionNF($id){
        $client = new \GuzzleHttp\Client();
        $correction = SaleInvoiceCorrections::find($id);
        $code = $correction->sale_invoice_correction_code;

        try{
            $response = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/cartaCorrecao/'.$code, [
                'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                'Content-Type' => 'application/json',
                ],
            ]);
        }
        catch(Exception $e){
            dd("teste");
        }

        return $response->getBody();
    }

    public function consultXMLCorrectionNF($id){
        $client = new \GuzzleHttp\Client();
        $correction = SaleInvoiceCorrections::find($id);
        $code = $correction->sale_invoice_correction_code;

        $response = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/cartaCorrecao/'.$code.'/xml', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
        ]);

        return $response->getBody();
    }

    public function generateBillet(Request $request, $id){
        $input = $request->all();

        $company = Company::find(1);
        $sale = Sales::find($id);
        $bank = BankAccounts::find($input['bank_id']);
        $count = SaleBillet::all()->count();
        $client = Client::find($sale->id_client);

        $terms = explode("/", $sale->sale_payment_terms);
        $parcels = count($terms); 

        $total = SaleProducts::selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total, sum(id_sale_product) as total_quantity')
        ->where('id_sale', $id)->first();

        $resto = $total->total - $Sale->sale_payment_discount;

        for($i = 1; $i <= $parcels; $i++){
            $valor = round($resto / ($parcelas-($i-1)), 2);
            $resto -= $valor;

            SaleBillet::create([
                'sale_billet_number' => $Sale->sale_code.'-'.($count+$i),
                'sale_billet_recipient' => $client->client_name,
                'sale_billet_payer' => $company->company_name,
                'sale_billet_number_barcode' => 0,
                'sale_billet_value' => $valor,
                'sale_billet_maxdate' => date('Y-m-d', strtotime(date('Y-m-d'). ' +'.$terms[$i-1].' days')),
                'id_sale' => $id,
            ]);

            #Dados do boleto
            $fields = array(
                'boleto.conta.banco'=> $bank->bank_account_code,
                'boleto.conta.agencia'=> $bank->bank_account_agency,
                'boleto.conta.numero'=> $bank->bank_account_number,
                'boleto.conta.carteira'=> $bank->bank_account_wallet,
                'boleto.beneficiario.nome'=> $company->company_name,
                'boleto.beneficiario.cprf'=> $company->company_cnpj,
                'boleto.beneficiario.endereco.cep'=> $company->company_cep,
                'boleto.beneficiario.endereco.uf'=> $company->company_state,
                'boleto.beneficiario.endereco.localidade'=> $company->company_city,
                'boleto.beneficiario.endereco.bairro'=> $company->company_district,
                'boleto.beneficiario.endereco.logradouro'=> $company->company_street,
                'boleto.beneficiario.endereco.numero'=> $company->company_number,
                'boleto.emissao'=> date('Y-m-d'),
                'boleto.vencimento'=> date('Y-m-d', strtotime(date('Y-m-d'). ' +'.$terms[$i-1].' days')),
                'boleto.documento'=> $Sale->sale_code.'-'.($count+$i),
                'boleto.sequencial' => ($count+$i),
                'boleto.titulo'=> $input['title'], // trazer do front
                'boleto.valor'=> $valor,
                'boleto.pagador.nome'=> $client->client_name,
                'boleto.pagador.cprf'=> $client->client_cnpj,
                'boleto.pagador.endereco.cep'=> $client->client_cep,
                'boleto.pagador.endereco.uf'=> $client->client_state,
                'boleto.pagador.endereco.localidade'=> $client->client_city,
                'boleto.pagador.endereco.bairro'=> $client->client_district,
                'boleto.pagador.endereco.logradouro'=> $client->client_street,
                'boleto.pagador.endereco.numero'=> $client->client_number,
                'boleto.instrucao'=> 
                    array(
                        'Atenção! NÃO RECEBER ESTE BOLETO.',
                        'Este é apenas um teste utilizando a API Boleto Cloud',
                        'Mais info em http://boleto.cloud/app/dev/api'
                    )
            );
            
            #Aplicando formato de formulário
            
            $fields_string = '';
            
            foreach($fields as $key=>$value) {
                if(is_array($value)){
                    foreach($value as $v){
                        $fields_string .= urlencode($key).'='.urlencode($v).'&';
                    }
                }else{
                    $fields_string .= urlencode($key).'='.urlencode($value).'&';	
                }
            }
            
            $data = rtrim($fields_string, '&');
            
            #Definindo conteúdo da requisição e tipos de respostas aceitas
            
            #Pode responder com o boleto ou mensagem de erro
            $accept_header = 'Accept: application/pdf, application/json';
            
            #Estou enviando esse formato de dados
            $content_type_header = 'Content-Type: application/x-www-form-urlencoded; charset=utf-8';
            
            $headers = array($accept_header, $content_type_header);
            
            #Configurações do envio
            
            $url = 'https://sandbox.boletocloud.com/api/v1/boletos';
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true); 
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_USERPWD, "api-key_vJxqRj_8ZIu7850rCC3R-lDRcedJ40l4KuMlLH-Kjxs=:token"); #API TOKEN
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);# Basic Authorization
            curl_setopt($ch, CURLOPT_HEADER, true);#Define que os headers estarão na resposta
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); #Para uso com https
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); #Para uso com https
            
            #Envio
            
            $response = curl_exec($ch);
            
            #Principais meta-dados da resposta
            
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); 
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            
            #Fechar processo de comunicação
            curl_close($ch);
            
            #Processando a resposta
            
            $created = 201; #Constante que indica recurso criado (Boleto Criado)
            
            #Separando header e body na resposta
            
            $header = substr($response, 0, $header_size);
            $body = substr($response, $header_size);
            $header_array = explode("\r\n", $header);
            
            #Principais headers
            $boleto_cloud_version = '';
            $boleto_cloud_token = '';
            $location = '';
            
            foreach($header_array as $h) {
                if(preg_match('/X-BoletoCloud-Version:/i', $h)) {
                    $boleto_cloud_version = $h;
                }
                if(preg_match('/X-BoletoCloud-Token:/i', $h)) {
                    $boleto_cloud_token = $h;
                }
                if(preg_match('/Location:/i', $h)) {
                    $location = $h;
                }
            }
            
            #Processando sucesso ou falha
            
            if($http_code == $created){
                #Versão da plataforma: $boleto_cloud_version 
                #Token do boleto disponibilizado: $boleto_cloud_token
                #Localização do boleto na plataforma: $location
                #Enviando boleto como resposta:
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename=arquivo-api-boleto-post-teste.pdf');
                echo $body; #Visualização no navegador
            }else{
                #Versão da plataforma: $boleto_cloud_version 
                #Códgio de erro HTTP: $http_code
                #Enviando erro como resposta:
                header('Content-Type: application/json; charset=utf-8');
                echo $body; #Visualização no navegador
            }
            
            /*
            * Para saber mais sobre tratamento de erros veja a seção Status & Erros 
            **/
        }
    }
}
