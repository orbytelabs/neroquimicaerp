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
use App\Models\Users;
use App\Models\Clients;
use App\Models\Shippings;
use App\Models\ProductBatches;
use App\Models\QuotationCheck;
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

    public function list(Request $request){
        $input = $request->all();
        $search = $request->input('search')['value'];

        $data = Sales::selectRaw('sale_code, sale_shipping_code, sale_status, sys_sales.id_sale, client_name, client_contact_phone, DATE_FORMAT(sale_date, "%d/%m/%Y") as c_sale_date')
                            ->selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total_selling')
                            ->selectRaw('id_sale_invoice, sale_invoice_code, DATE_FORMAT(si.created_at, "%d/%m/%Y") as sale_invoice_date')
                            ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
                            ->leftJoin('sys_client_contacts as cc', 'c.id_client', '=', 'cc.id_client')
                            ->join('sys_sale_products as sp', 'sys_sales.id_sale', '=', 'sp.id_sale')
                            ->leftJoin('sys_sale_invoice as si', 'sys_sales.id_sale', '=', 'si.id_sale')
                            ->where(function($query){
                                $query->where('client_contact_main', 1)
                                    ->orWhereNull('id_client_contact');
                            })
                            ->groupBy('sys_sales.id_sale', 'cc.id_client_contact', 'id_sale_invoice')
                            ->orderBy('client_contact_main', 'desc');
    
        if($search != ""){
            $data = $data->where(function($query) use($input, $search){
                foreach($input['columns'] as $index => $value){
                    if($value['name'] != null && $value['data'] != null){
                        $query = $query->orWhereRaw($value["name"].' like "%'.$search.'%"');
                    }
                }
            });
        }

        $pre_data = $data->get()->toArray();
        $data = $data->offset($input['start'])->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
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
        $Invoice = SaleInvoice::where('id_sale', $id);

        $response = $client->request('DELETE','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$Invoice->sale_invoice_code, [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
        ]);

        $Sale = Sales::find($id);

        $Sale->sale_status = 'Aguardando Cancelamento da NF';
        $Sale->save();

        $Invoice->sale_invoice_cancel_code = 1;
        $Invoice->save();
    }

    public function mirrorNF(){

        $sale = Sales::selectRaw('sys_sales.*, c.*, client_contact_phone')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_sales.id_client')
        ->leftJoin('sys_client_contacts as cc', 'c.id_client', '=', 'cc.id_client')
        ->where('id_sale', $id)->first();

        $products = SaleProducts::selectRaw('sys_sale_products.*, product_name, product_ncm, product_batch_name')
        ->join('sys_product_batches as pb', 'sys_sale_products.id_product_batch', '=', 'pb.id_product_batch')
        ->join('sys_products as p', 'sys_sale_products.id_product', '=', 'p.id_product')
        ->where('id_sale', $id)->get()->toArray();

        
        return view('sales.mirror_nf', compact('sale', 'products'));
    }

    public function generateNF(Request $request, $id){
        $client = new \GuzzleHttp\Client();

        $input = $request->all();
        $count = SaleInvoice::all()->count();

        $Sale = Sales::find($id);
        $Quotation = Quotations::find($Sale->id_quotation);

        $Client = Clients::find($Sale->id_client);
        $Shipping = Shippings::find($Sale->id_shipping);
        
        $total = SaleProducts::selectRaw('sum(sale_product_quantity * sale_product_sale_price) as total')
        ->where('id_sale', $id)->first();

        foreach($input['id_product'] as $index => $data){
            SaleProducts::where('id_product', $data)->where('id_sale', $id)
            ->update([
                'sale_product_cest' => $input['product_cest'][$index],
                'sale_product_cfop' => $input['product_cfop'][$index],
                'sale_product_csosn' => $input['product_csosn'][$index],
            ]);

            QuotationProducts::where('id_product', $data)->where('id_quotation', $Sale->id_quotation)
            ->update([
                'quotation_product_cest' => $input['product_cest'][$index],
                'quotation_product_cfop' => $input['product_cfop'][$index],
                'quotation_product_csosn' => $input['product_csosn'][$index],
            ]);
        }

        $array_json = [];

        $pagamento = [1 => 'Dinheiro', 2 => 'Cartao', 3 => 'Boleto', 4 => 'Cheque'];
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
                            "valor": "'.$total->total.'"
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
                    if($Sale->sale_payment_method == 4){ // se o metodo escolhido for cheque
                        $checks = QuotationCheck::selectRaw('quotation_check_value, DATE_FORMAT(quotation_check_maxdate, "%d/%m/%Y") as maxdate')
                        ->where('id_quotation', $Quotation->id_quotation)->get()->toArray();

                        foreach($checks as $index => $data){
                            $json .= '{
                                "numero": "00'.($index+1).'",
                                "valor": '.$data['quotation_check_value'].',
                                "vencimento": "'.$data['maxdate'].'"
                            },';
                        }
                    }
                    else{ // se o metodo for diferente de cheque
                        $method = explode("/", $input['sale_payment_terms']);
                        $parcelas = count($method);
                        $valor = $total->total / $parcelas;

                        for($i = 0; $i < $parcelas; $i++){
                            $json .= '{
                                "numero": "00'.($i+1).'",
                                "valor": '.$valor.',
                                "vencimento": "'.date('d/m/Y', strtotime(date('Y-m-d'). ' + '.$parcelas[$i].' days')).'"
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

                    /*$imposto = $client->request('POST', $link, [
                        'headers' => [
                          'Accept' => 'application/json',
                          'Authorization' => 'Basic',
                          'Content-Type' => 'application/json',
                        ],
                        'body' => '{
                            "token": "",
                            "cnpj": "",
                            "codigo": "'.$data['product_ncm'].'",
                            "uf": "'.$Client->client_address_state.'",
                            "ex": 0,
                            "descricao": "'.$data['product_name'].'",
                            "unidadeMedida": "'.$data['product_unit'].'",
                            "valor": "'.$data['sale_product_purchase_price'].'",
                            "gtin": "'.$data['sale_product_gtin'].'",
                        }'
                    ]);
                    "percentualFederal": '.$imposto['Nacional'].',
                    "percentualEstadual": '.$imposto['Estadual'].',
                    "percentualMunicipal": '.$imposto['Municipal'].'
                    */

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
                                "situacaoTributaria": "'.$input['icms_situation'].'",
                                "origem": "0",
                                "aliquota": '.$data['sale_product_icms'].',
                            },
                            "pis": {
                                "situacaoTributaria": "07",
                                "aliquota": 0,
                            },
                            "cofins": {
                                "situacaoTributaria": "07",
                                "aliquota": 0,
                            },
                            "ipi": {
                                "situacaoTributaria": "'.$input['ipi_situation'].'",
                                "aliquota": '.$data['sale_product_ipi'].',
                            }
                        },
                    },';

                    $batch = ProductBatches::where('id_product_batch', $data['id_product_batch']);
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

        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => $json
        ]);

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
            'sale_invoice_code' => 'NFE_S-'.$count+1,
            'sale_invoice_description' => $input['description'],
            'sale_invoice_nature' => $input['nature'],
            'sale_invoice_expenses' => $input['expenses'],
            'sale_invoice_weight' => $input['weight'],
            'sale_invoice_nfe_key' => $input['nfe_key'],
            'sale_invoice_volume' => $input['volume'],
            'sale_invoice_delivery_time' => $input['sale_delivery_time'],
            'sale_invoice_delivery_method' => $input['sale_delivery_method'],
            'sale_invoice_payment_terms' => $input['sale_payment_terms'],
            'sale_invoice_cst_icms' => $input['icms_situation'],
            'sale_invoice_cst_ipi' => $input['ipi_situation'],
            'id_sale' => $id,
        ]);
    }

    public function limpaCPF_CNPJ($valor){
        $valor = trim($valor);
        $valor = str_replace(".", "", $valor);
        $valor = str_replace(",", "", $valor);
        $valor = str_replace("-", "", $valor);
        $valor = str_replace("/", "", $valor);
        return $valor;
    }
}
