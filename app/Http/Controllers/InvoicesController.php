<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cashbooks;
use App\Models\Billets;
use App\Models\Checks;
use App\Models\Sales;
use App\Models\PurchaseOrder;
use App\Models\CashbookRegisters;
use App\Models\BankAccountTransations;
use App\Models\SaleInvoice;
use App\Models\PurshaseInvoice;
use App\Models\Quotations;
use Auth;
use URL;
use DB;


class InvoicesController extends Controller
{
    // Classe construtora
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

        return view("invoices.index"); // retornar para a index de invoices

    }

    public function nfeSale($id){

        $Sale = Sales::find($id);
        $Quotation = Quotations::find($Sale->id_quotation);


        return view("invoices.sale_invoice",compact('Sale','Quotation')); // retornar para a index de invoices

    }

    public function nfeSingle(){

        return view("invoices.general_invoice"); // retornar para a index de invoices

    }

    public function nfeImportation(){

        return view("invoices.importation_invoice"); // retornar para a index de invoices

    }

    public function nfeDevolution(){

        return view("invoices.devolution_invoice"); // retornar para a index de invoices

    }

    public function list(Request $request){
        $salesInvoices = Sales::selectRaw('sys_sales.sale_code,
                                           si.sale_invoice_number,si.sale_invoice_nature,si.sale_invoice_type,si.sale_invoice_status,si.id_sale_invoice,si.sale_invoice_pdf,si.sale_invoice_xml,
                                           c.client_corporate_name,
                                           DATE_FORMAT(si.sale_invoice_auth_date, "%d/%m/%Y %H:%i") as DATE_FORMATED')
                                ->join('sys_sale_invoice as si','si.id_sale', '=', 'sys_sales.id_sale')
                                ->join('sys_clients as c','c.id_client', '=', 'sys_sales.id_client')
                                ->where('si.sale_invoice_pdf','<>', null)->get()->toArray();

        $purchaseInvoices = PurchaseOrder::selectRaw('sys_purchase_orders.id_purchase_order,
                                                      pi.id_purchase_invoice,pi.purchase_invoice_number,pi.purchase_invoice_nature,pi.created_at,pi.id_shipping,pi.id_provider,
                                                      p.provider_corporate_name,
                                                      DATE_FORMAT(pi.created_at, "%d/%m/%Y %H:%i") as DATE_FORMATED')
                                ->join('sys_purchase_invoice as pi','pi.id_purchase_order', '=', 'sys_purchase_orders.id_purchase_order')
                                ->join('sys_purchase_budgets as pb','pb.id_purchase_budget', '=', 'sys_purchase_orders.id_purchase_budget')
                                ->join('sys_providers as p','p.id_provider', '=', 'pb.id_provider')
                                ->where('sys_purchase_orders.id_status', 5)->get()->toArray();

        $invoices = array_merge($salesInvoices , $purchaseInvoices);
        $pre_data = $invoices;

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function genSingle(Request $request){

        $input = $request->all();

        //formata cnpj
        $input['clientecpfCnpj'] = str_replace('/','',str_replace('.','',str_replace('-','',$input['clientecpfCnpj'])));
        $input['transportadoracpfCnpj'] =  str_replace('/','',str_replace('.','',str_replace('-','',$input['transportadoracpfCnpj'])));
        //Valor formas de pagamento
        $formasValor = 0;
        foreach($input['itens'] as $iten){
            $ipi = $iten['impostos']['ipi']['porAliquota']['aliquota']/100;

            $formasValor = $formasValor + (($iten['valorUnitario'] * $iten['quantidade'])*(1+$ipi));

        }
        //Verifica se é prazo ou a vista
        if(count(explode('/', $input['condicaoPagamento'])) > 1){
            $pagamentoTipo = 'PagamentoAPrazo';
            $dias = explode('/', $input['condicaoPagamento']);
            foreach($dias as $i => $dia){
                
                $parcelas[$i] = [
                    'numero' => '00'.($i+1),
                    'valor' => (float) number_format(($formasValor - $input['desconto'])/count($dias),2,'.',''),
                    'vencimento' => date('Y-m-d', strtotime("+".$dia." days"))
                ];

            }
            $total = 0;
            foreach($dias as $i => $dia){
                
                $total = $total + $parcelas[$i]['valor'];

            }
            if($total < ($formasValor - $input['desconto'])){
                $resto = ($formasValor - $input['desconto']) - $total;
                $parcelas[0]['valor'] = $parcelas[0]['valor'] + $resto;
            }

        }else{
            $pagamentoTipo = 'PagamentoAVista';
            $parcelas = [
                'numero' => '001',
                'valor' => $formasValor - $input['desconto'],
                'vencimento' => date('Y-m-d', strtotime("+".$input['condicaoPagamento']." days"))
            ];
        }





        $NFe = [
            'id' => $input['id'],
            'ambienteEmissao' => 'Homologacao',
            'naturezaOperacao' => $input['naturezaOperacao'],
            'tipoOperacao' => $input['tipoOperacao'],
            'finalidade' => $input['finalidade'],
            'consumidorFinal' => true,
            'enviarPorEmail' => ($input['enviaNF'] == "true")? true : false,
            'pedido' => [
                'presencaConsumidor' => 'OperacaoPresencial',
                'pagamento' => [
                    'tipo' => $pagamentoTipo,
                    'formas' => [[
                        'tipo' => $input['formasTipo'],
                        'valor' =>(float) $formasValor - $input['desconto']
                    ]
                    ]
                ]
            ],
            "cobranca" => [
                "fatura" => [
                    "numero" => "0001",
                    "desconto" =>(float) $input['desconto'],
                    "valorOriginal" => (float)$formasValor
                ],
                "parcelas" => $parcelas,
          
            ],
            'transporte' => [
                'frete' => [
                    'modalidade' => $input['modalidade']
                ],
                'enderecoEntrega' => [
                    'tipoPessoaDestinatario' => 'J',
                    'cpfCnpjDestinatario' => $input['clientecpfCnpj'],
                    "pais"=> $input['entregapais'],
                    "uf"=> $input['entregauf'],
                    "cidade"=> $input['entregacidade'],
                    "logradouro"=> $input['entregalogadouro'],
                    "numero"=> $input['entreganumero'],
                    "complemento"=> $input['entregacomplemento'],
                    "bairro"=> $input['entregabairro'],
                    "cep"=> $input['entregacep']
                ],
                "transportadora" => [
                    "usarDadosEmitente" => ($input['dadosDoTrasnporte'] == 1)? true : false,
                    "tipoPessoa" => ($input['dadosDoTrasnporte'] == 1)? null : 'J',
                    "cpfCnpj" => ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadoracpfCnpj'],
                    "nome"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadoranome'],
                    "inscricaoEstadual"  =>  ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorainscricaoEstadual'],
                    "enderecoCompleto"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['enderecoCompleto'],
                    "uf"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorauf'],
                    "cidade"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadoracidade']
                ],
                "veiculo" => [
                    "placa" => $input['placa'],
                    "uf" => $input['veiculouf']
                ],
                "volume" => [
                    "quantidade" => (float)$input['quantidade'],
                    "especie" => $input['especie'],
                    "marca" => $input['marca'],
                    "numeracao" => (int) $input['numeracao'],
                    "pesoBruto" => (float)$input['pesoBruto'],
                    "pesoLiquido" => (float)$input['pesoLiquido']
                ]
            ],
            "cliente" => [
                "endereco" => [
                  "pais"=> $input['clientepais'],
                  "uf"=> $input['clienteuf'],
                  "cidade"=> $input['clientecidade'],
                  "logradouro"=> $input['clientelogadouro'],
                  "numero"=> $input['clientenumero'],
                  "complemento"=> $input['clientecomplemento'],
                  "bairro"=> $input['clientebairro'],
                  "cep"=> $input['clientecep']
                ],
                "tipoPessoa"=> "J",
                "nome"=> $input['clientenome'],
                "email"=> $input['email'],
                "cpfCnpj"=> $input['clientecpfCnpj'],
                "inscricaoEstadual"=> (!$input['clienteinscricaoEstadual'])? null : $input['clienteinscricaoEstadual'],
                "indicadorContribuinteICMS"=> (!$input['clienteinscricaoEstadual'])? 'NaoContribuinte': 'Contribuinte',
                "telefone"=> $input['telefone']
            ],
            'itens' => $input['itens'],
            "informacoesAdicionais" => $input['informacoesAdicionais'] .'\n\n ICMS EXCLUSO DA BASE DE CALCULO PIS/COFINS CONFORME LIMINAR MS de NUMERO 1004280-77.2020.4.01.3800.'
        ];

        //converte variaveis
        foreach($NFe['itens'] as $v => $i){
            
            $NFe['itens'][$v]['quantidade'] = (float) $NFe['itens'][$v]['quantidade'];
            $NFe['itens'][$v]['valorUnitario'] = (float) $NFe['itens'][$v]['valorUnitario'];
            $NFe['itens'][$v]['frete'] = (float) $NFe['itens'][$v]['frete'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'];
            $NFe['itens'][$v]['impostos']['icms']['origem'] = (int) $NFe['itens'][$v]['impostos']['icms']['origem'];
            $NFe['itens'][$v]['impostos']['icms']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['icms']['aliquota'];
            $NFe['itens'][$v]['impostos']['icms']['baseCalculo'] = (float) $NFe['itens'][$v]['impostos']['icms']['baseCalculo'];

        }
        $client = new \GuzzleHttp\Client();

        // $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
        //     'headers' => [
        //       'Accept' => 'application/json',
        //       'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
        //       'Content-Type' => 'application/json',
        //     ],
        //     'body' => json_encode($NFe)
        // ]);

        echo json_encode($NFe);
    }
}