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
use App\Models\InvoiceSingleProducts;
use App\Models\InvoiceImportation;
use App\Models\InvoiceImportationProducts;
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
        $shipping = Shippings::find($Sale->id_shipping);
        $client = Clients::find($Sale->id_client);
        $products = SaleProducts::join('sys_products','sys_products.id_product','=','sys_sale_products.id_product')->where('id_sale',$Sale->id_sale)->get();
        $Quotation = Quotations::find($Sale->id_quotation);


        return view("invoices.sale_invoice",compact('Sale','Quotation','shipping','client','products')); // retornar para a index de invoices

    }

    public function nfeImportation(){
        return view("invoices.importation_invoice"); // retornar para a index de invoices
    }

    public function genPreImportation(Request $request){

        $input = $request->all();
        // dd($input);
        //formata cnpj
        $input['clientecpfCnpj'] = str_replace('/','',str_replace('.','',str_replace('-','',$input['clientecpfCnpj'])));
        $input['transportadoracpfCnpj'] =  str_replace('/','',str_replace('.','',str_replace('-','',$input['transportadoracpfCnpj'])));
        //Valor formas de pagamento
        $formasValor = 0;
        foreach($input['itens'] as $iten){
            $ipi = $iten['impostos']['ipi']['porAliquota']['aliquota']/100;

            $formasValor = $formasValor + (($iten['valorUnitario'] * $iten['quantidade'])*(1+$ipi))+$iten['DespesasExtras'];
        }
        //Verifica se é prazo ou a vista
        if(count(explode('/', $input['condicaoPagamento'])) > 1){
            $pagamentoTipo = 'PagamentoAPrazo';
            $dias = explode('/', $input['condicaoPagamento']);
            
            foreach($dias as $i => $dia){
                if($dia == 0){
                    $dia = 1;
                }
                $parcelas[$i] = [
                    'numero' => '00'.($i+1),
                    'valor' => (float) number_format(($formasValor - $input['desconto'] + $input['valorFrete'])/count($dias),2,'.',''),
                    'vencimento' => date('Y-m-d', strtotime("+".$dia." days"))
                ];

            }
            $total = 0;
            foreach($dias as $i => $dia){
                
                $total = $total + $parcelas[$i]['valor'];

            }
            if($total < ($formasValor - $input['desconto'] + $input['valorFrete'])){
                $resto = ($formasValor - $input['desconto'] + $input['valorFrete']) - $total;
                $parcelas[0]['valor'] = $parcelas[0]['valor'] + $resto;
            }

        }else{
            if($input['condicaoPagamento'] == 0){
                $input['condicaoPagamento'] = 1;
            }
            $pagamentoTipo = 'PagamentoAVista';
            $parcelas = [[
                'numero' => '001',
                'valor' => $formasValor - $input['desconto'] + $input['valorFrete'],
                'vencimento' => date('Y-m-d', strtotime("+".$input['condicaoPagamento']." days"))
            ]];
        }

        //Adiciona dado de Homologacao
        $homologacao = md5(date('Y-m-d H:i:s'));
        $NFe = [
            'id' => $input['id'].$homologacao,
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
                    'formas' => [
                        [
                            'tipo' => $input['formasTipo'],
                            'valor' =>(float) $formasValor - $input['desconto'] + $input['valorFrete']
                        ]
                    ]
                ]
            ],
            'transporte' => [
                'frete' => [
                    'modalidade' => ($input['dadosDoTrasnporte'] != "true")? $input['modalidade'] : 'PorContaDoEmitente'
                ],
                'enderecoEntrega' => [
                    'tipoPessoaDestinatario' => 'J',
                    'cpfCnpjDestinatario' => $input['clientecpfCnpj'],
                    "pais"=> $input['entregapais'],
                    "uf"=> $input['entregauf'],
                    "cidade"=> $input['entregacidade'],
                    "logradouro"=> $input['entregalogadouro'],
                    "numero"=>($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
                    "complemento"=> $input['entregacomplemento'],
                    "bairro"=> $input['entregabairro'],
                    "cep"=> $input['entregacep']
                ],
                "transportadora" => [
                    "usarDadosEmitente" => ($input['dadosDoTrasnporte'] == "true")? true : false,
                    "tipoPessoa" => ($input['dadosDoTrasnporte'] == "true")? null : 'J',
                    "cpfCnpj" => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracpfCnpj'],
                    "nome"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoranome'],
                    "inscricaoEstadual"  =>  ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorainscricaoEstadual'],
                    "enderecoCompleto"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['enderecoCompleto'],
                    "uf"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadorauf'],
                    "cidade"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracidade']
                ],
                "veiculo" => [
                    "placa" => $input['placa'],
                    "uf" => $input['veiculouf']
                ],
                "volume" => [
                    "quantidade" => (float)$input['quantidade'],
                    "especie" => $input['especie'],
                    "marca" => $input['marca'],
                    "numeracao" => $input['numeracao'],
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
                  "numero"=> ($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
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
            "cobranca" => [
                "fatura" => [
                    "numero" => "FAT ".md5(date('d/m/Y H:i:s')),
                    "desconto"=>(float) $input['desconto'],
                    "valorOriginal"  => (float)$formasValor + $input['valorFrete']
                ],
                "parcelas" => $parcelas
            ],
            'itens' => $input['itens'],
            "informacoesAdicionais" => PHP_EOL.'ID INTERNO DA NF: '.$input['id'].$homologacao.PHP_EOL.$input['informacoesAdicionais'] .PHP_EOL.' ICMS EXCLUSO DA BASE DE CALCULO PIS/COFINS CONFORME LIMINAR MS de NUMERO 1004280-77.2020.4.01.3800.'
        ];
        // dd($input['itens'], $NFe['itens']);
        //converte variaveis
        foreach($NFe['itens'] as $v => $i){
            
            $NFe['itens'][$v]['quantidade'] = (float) $NFe['itens'][$v]['quantidade'];
            $NFe['itens'][$v]['valorUnitario'] = (float) $NFe['itens'][$v]['valorUnitario'];
            $NFe['itens'][$v]['frete'] = (float) $input['valorFrete']/count($NFe['itens']);
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'];
            $NFe['itens'][$v]['impostos']['icms']['origem'] = (int) $NFe['itens'][$v]['impostos']['icms']['origem'];
            $NFe['itens'][$v]['impostos']['icms']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['icms']['aliquota'];
            $NFe['itens'][$v]['impostos']['icms']['baseCalculo'] = (float) $NFe['itens'][$v]['impostos']['icms']['baseCalculo'];
            $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'];

            // IMPORTAÇÃO

            $NFe['itens'][$v]['declaracaoImportacao'] = [
                "numero" => $input['importation_number'],
                "data" => $input['importation_date'],
                "localDesembaraco" => $input['importation_clearance'],
                "ufDesembaraco" => $input['uf_clearance'],
                "dataDesembaraco" => $input['date_clearance'],
                "tipoViaTransporte" => $input['transport_route'],
                "valorAFRMM" => $input['value_afrmm'],
                "tipoIntermedio" => $input['intermed_type'],
                "cnpj" => $input['importation_cnpj'],
                "ufTerceiro" => $input['uf_third'],
                "codigoExportador" => $input['export_code'],
                "adicoes" => [
                    [
                        "numero" => $v,
                        "codigoFabricante" => $NFe['itens'][$v]['product_fabrication_code'],
                        "numeroDrawback" => $NFe['itens'][$v]['product_drawback_number'],
                        "descontos" => $NFe['itens'][$v]['product_discounts'],
                    ],
                ],
            ];

            unset($NFe['itens'][$v]['product_fabrication_code']);
            unset($NFe['itens'][$v]['product_drawback_number']);
            unset($NFe['itens'][$v]['product_discounts']);
            unset($NFe['itens'][$v]['DespesasExtras']);
        }
        if($input['dadosDoTrasnporte'] == 'true'){
            unset($NFe['transporte']['transportadora']['tipoPessoa']);
            unset($NFe['transporte']['transportadora']['cpfCnpj']);
            unset($NFe['transporte']['transportadora']['nome']);
            unset($NFe['transporte']['transportadora']['inscricaoEstadual']);
            unset($NFe['transporte']['transportadora']['enderecoCompleto']);
            unset($NFe['transporte']['transportadora']['uf']);
            unset($NFe['transporte']['transportadora']['cidade']);
        }
        $client = new \GuzzleHttp\Client();

        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => json_encode($NFe)
        ]);
        
        $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'].$homologacao, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                'Content-Type' => 'application/json',
            ],
            // 'body' => json_encode($NFe)
        ]);
        $data = json_decode( (string) $response2->getBody(), true );

        $Queue = QueueInvoices::create([
            'queue_invoice_id' => $NFe['id'],
            'queue_invoice_status' => $data['status']
        ]);

        // while($data['status'] != "Autorizada" && $data['status'] != "Negada"){
        //     $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'].$homologacao, [
        //         'headers' => [
        //             'Accept' => 'application/json',
        //             'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
        //             'Content-Type' => 'application/json',
        //         ],
        //         // 'body' => json_encode($NFe)
        //     ]);
        //     $data = json_decode( (string) $response2->getBody(), true );
            
        //     //Atualiza Fila
        //     $Queue->queue_invoice_status = $data['status'];
        //     $Queue->save();
        // }
        echo json_encode($data);
    }

    public function genImportation(Request $request){

        $input = $request->all();

        //formata cnpj
        $input['clientecpfCnpj'] = str_replace('/','',str_replace('.','',str_replace('-','',$input['clientecpfCnpj'])));
        $input['transportadoracpfCnpj'] =  str_replace('/','',str_replace('.','',str_replace('-','',$input['transportadoracpfCnpj'])));
        //Valor formas de pagamento
        $formasValor = 0;
        $despesas = 0;
        foreach($input['itens'] as $iten){
            $ipi = $iten['impostos']['ipi']['porAliquota']['aliquota']/100;

            $formasValor = $formasValor + (($iten['valorUnitario'] * $iten['quantidade'])*(1+$ipi))+$iten['DespesasExtras'];
            $despesas += $iten['DespesasExtras'];
        }
        //Verifica se é prazo ou a vista
        if(count(explode('/', $input['condicaoPagamento'])) > 1){
            $pagamentoTipo = 'PagamentoAPrazo';
            $dias = explode('/', $input['condicaoPagamento']);
            
            foreach($dias as $i => $dia){
                if($dia == 0){
                    $dia = 1;
                }
                $parcelas[$i] = [
                    'numero' => '00'.($i+1),
                    'valor' => (float) number_format(($formasValor - $input['desconto'] + $input['valorFrete'])/count($dias),2,'.',''),
                    'vencimento' => date('Y-m-d', strtotime("+".$dia." days"))
                ];

            }
            $total = 0;
            foreach($dias as $i => $dia){
                
                $total = $total + $parcelas[$i]['valor'];

            }
            if($total < ($formasValor - $input['desconto'] + $input['valorFrete'])){
                $resto = ($formasValor - $input['desconto'] + $input['valorFrete']) - $total;
                $parcelas[0]['valor'] = $parcelas[0]['valor'] + $resto;
            }

        }else{
            if($input['condicaoPagamento'] == 0){
                $input['condicaoPagamento'] = 1;
            }
            $pagamentoTipo = 'PagamentoAVista';
            $parcelas = [[
                'numero' => '001',
                'valor' => $formasValor - $input['desconto'] + $input['valorFrete'],
                'vencimento' => date('Y-m-d', strtotime("+".$input['condicaoPagamento']." days"))
            ]];
        }

        //Cria Json Para produção
        $NFe = [
            // 'forcarEmissaoContingencia' => true,
            'id' => $input['id'],
            'ambienteEmissao' => 'Producao',
            'naturezaOperacao' => $input['naturezaOperacao'],
            'tipoOperacao' => $input['tipoOperacao'],
            'finalidade' => $input['finalidade'],
            'consumidorFinal' => true,
            'enviarPorEmail' => ($input['enviaNF'] == "true")? true : false,
            'pedido' => [
                'presencaConsumidor' => 'OperacaoPresencial',
                'pagamento' => [
                    'tipo' => $pagamentoTipo,
                    'formas' => [
                        [
                            'tipo' => $input['formasTipo'],
                            'valor' =>(float) $formasValor - $input['desconto'] + $input['valorFrete']
                        ]
                    ]
                ]
            ],
            'transporte' => [
                'frete' => [
                    'modalidade' => ($input['dadosDoTrasnporte'] != "true")? $input['modalidade'] : 'PorContaDoEmitente'
                ],
                'enderecoEntrega' => [
                    'tipoPessoaDestinatario' => 'J',
                    'cpfCnpjDestinatario' => $input['clientecpfCnpj'],
                    "pais"=> $input['entregapais'],
                    "uf"=> $input['entregauf'],
                    "cidade"=> $input['entregacidade'],
                    "logradouro"=> $input['entregalogadouro'],
                    "numero"=>($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
                    "complemento"=> $input['entregacomplemento'],
                    "bairro"=> $input['entregabairro'],
                    "cep"=> $input['entregacep']
                ],
                "transportadora" => [
                    "usarDadosEmitente" => ($input['dadosDoTrasnporte'] == "true")? true : false,
                    "tipoPessoa" => ($input['dadosDoTrasnporte'] == "true")? null : 'J',
                    "cpfCnpj" => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracpfCnpj'],
                    "nome"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoranome'],
                    "inscricaoEstadual"  =>  ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorainscricaoEstadual'],
                    "enderecoCompleto"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['enderecoCompleto'],
                    "uf"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadorauf'],
                    "cidade"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracidade']
                ],
                "veiculo" => [
                    "placa" => $input['placa'],
                    "uf" => $input['veiculouf']
                ],
                "volume" => [
                    "quantidade" => (float)$input['quantidade'],
                    "especie" => $input['especie'],
                    "marca" => $input['marca'],
                    "numeracao" => $input['numeracao'],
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
                  "numero"=> ($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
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
            "cobranca" => [
                "fatura" => [
                    "numero" => "FAT ".md5(date('d/m/Y H:i:s')),
                    "desconto"=>(float) $input['desconto'],
                    "valorOriginal"  => (float)$formasValor  + $input['valorFrete']
                ],
                "parcelas" => $parcelas
            ],
            'itens' => $input['itens'],
            "informacoesAdicionais" => PHP_EOL.'ID INTERNO DA NF: '.$input['id'].PHP_EOL.$input['informacoesAdicionais'] .PHP_EOL.' ICMS EXCLUSO DA BASE DE CALCULO PIS/COFINS CONFORME LIMINAR MS de NUMERO 1004280-77.2020.4.01.3800.'
        ];

        //converte variaveis
        foreach($NFe['itens'] as $v => $i){
            
            $NFe['itens'][$v]['quantidade'] = (float) $NFe['itens'][$v]['quantidade'];
            $NFe['itens'][$v]['valorUnitario'] = (float) $NFe['itens'][$v]['valorUnitario'];
            $NFe['itens'][$v]['frete'] = (float) $input['valorFrete']/count($NFe['itens']);
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'];
            $NFe['itens'][$v]['impostos']['icms']['origem'] = (int) $NFe['itens'][$v]['impostos']['icms']['origem'];
            $NFe['itens'][$v]['impostos']['icms']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['icms']['aliquota'];
            $NFe['itens'][$v]['impostos']['icms']['baseCalculo'] = (float) $NFe['itens'][$v]['impostos']['icms']['baseCalculo'];
            $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'];

            // IMPORTAÇÃO

            $NFe['itens'][$v]['declaracaoImportacao'] = [
                "numero" => $input['importation_number'],
                "data" => $input['importation_date'],
                "localDesembaraco" => $input['importation_clearance'],
                "ufDesembaraco" => $input['uf_clearance'],
                "dataDesembaraco" => $input['date_clearance'],
                "tipoViaTransporte" => $input['transport_route'],
                "valorAFRMM" => $input['value_afrmm'],
                "tipoIntermedio" => $input['intermed_type'],
                "cnpj" => $input['importation_cnpj'],
                "ufTerceiro" => $input['uf_third'],
                "codigoExportador" => $input['export_code'],
                "adicoes" => [
                    [
                        "numero" => $v,
                        "codigoFabricante" => $NFe['itens'][$v]['product_fabrication_code'],
                        "numeroDrawback" => $NFe['itens'][$v]['product_drawback_number'],
                        "descontos" => $NFe['itens'][$v]['product_discounts'],
                    ],
                ],
            ];

            unset($NFe['itens'][$v]['product_fabrication_code']);
            unset($NFe['itens'][$v]['product_drawback_number']);
            unset($NFe['itens'][$v]['product_discounts']);
            unset($NFe['itens'][$v]['DespesasExtras']);
        }
        if($input['dadosDoTrasnporte'] == 'true'){
            unset($NFe['transporte']['transportadora']['tipoPessoa']);
            unset($NFe['transporte']['transportadora']['cpfCnpj']);
            unset($NFe['transporte']['transportadora']['nome']);
            unset($NFe['transporte']['transportadora']['inscricaoEstadual']);
            unset($NFe['transporte']['transportadora']['enderecoCompleto']);
            unset($NFe['transporte']['transportadora']['uf']);
            unset($NFe['transporte']['transportadora']['cidade']);
        }
        
        $client = new \GuzzleHttp\Client();

        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => json_encode($NFe)
        ]);

        
        $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                'Content-Type' => 'application/json',
            ],
            // 'body' => json_encode($NFe)
        ]);
        $data = json_decode( (string) $response2->getBody(), true );

        $Queue = QueueInvoices::create([
            'queue_invoice_id' => $NFe['id'],
            'queue_invoice_status' => $data['status']
        ]);

        while($data['status'] != "Autorizada" && $data['status'] != "Negada"){
            $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                    'Content-Type' => 'application/json',
                ],
                // 'body' => json_encode($NFe)
            ]);
            $data = json_decode( (string) $response2->getBody(), true );

            //Atualiza Fila
            $Queue->queue_invoice_status = $data['status'];
            $Queue->save();
        }

        $invoice = InvoiceImportation::create([
            'invoice_importation_code' => $input['id'],
            'invoice_importation_description' => $input['informacoesAdicionais'],
            'invoice_importation_nature' => $input['naturezaOperacao'],
            'invoice_importation_type' => $input['tipoOperacao'] == 'Entrada' ? 0 : 1,
            'invoice_importation_expenses' => 0,
            'invoice_importation_weight' => $input['pesoBruto'],
            'invoice_importation_liquid_weight' => $input['pesoLiquido'],
            'invoice_importation_nfe_key' => $data['chaveAcesso'],
            'invoice_importation_delivery_method' => ($input['modalidade'] == 'PorContaDoEmitente')? 1 : 2,
            'invoice_importation_volume' => $NFe['transporte']['volume']['quantidade'],
            'invoice_importation_delivery_time' => 0,
            'invoice_importation_payment_terms' => $input['condicaoPagamento'],
            'invoice_importation_status' => $data['status'],
            'invoice_importation_status_desc' => null,
            'invoice_importation_pdf' => (isset($data['linkDanfe']) ? $data['linkDanfe'] : ''),
            'invoice_importation_xml' => (isset($data['linkDownloadXml']) ? $data['linkDownloadXml'] : ''),
            'invoice_importation_number' => $data['numero'],
            'invoice_importation_serie' => $data['serie'],
            'invoice_importation_access_key' => $data['chaveAcesso'],
            'invoice_importation_auth_date' => isset($data['dataAutorizacao']) ? $data['dataAutorizacao'] : '',
            'invoice_importation_protocol' => isset($data['protocolo']['numero']) ? $data['protocolo']['numero'] : '',
            'invoice_importation_cst_icms' => $NFe['itens'][$v]['impostos']['icms']['origem'] . $NFe['itens'][$v]['impostos']['icms']['situacaoTributaria'] ,
            'invoice_importation_cst_ipi' => $NFe['itens'][$v]['impostos']['ipi']['situacaoTributaria'],
            'invoice_importation_shipping_price' => $input['valorFrete'],
            'id_provider' => $input['id_client'],
            'id_shipping' => $input['id_shipping'],
            "importation_number" => $input['importation_number'],
            "invoice_importation_date" => $input['importation_date'],
            "invoice_importation_clearance" => $input['importation_clearance'],
            "invoice_importation_uf_clearance" => $input['uf_clearance'],
            "invoice_importation_date_clearance" => $input['date_clearance'],
            "invoice_importation_transport_route" => $input['transport_route'],
            "invoice_importation_value_afrmm" => $input['value_afrmm'],
            "invoice_importation_intermed_type" => $input['intermed_type'],
            "invoice_importation_cnpj" => $input['importation_cnpj'],
            "invoice_importation_uf_third" => $input['uf_third'],
            "invoice_importation_export_code" => $input['export_code'],
        ]);
        
        //Cria Produtos
        $totalICMS = 0;
        $totalInvoice = 0;
        $totalIPI = 0;

        foreach($NFe['itens'] as $v => $i){
            $Products = InvoiceImportationProducts::create([
                'id_product' => $i['codigo'],
                'invoice_importation_product_qty' => $i['quantidade'],
                'invoice_importation_product_cst' => $i['impostos']['icms']['origem'] . $i['impostos']['icms']['situacaoTributaria'],
                'invoice_importation_product_cfop' => $i['cfop'],
                'invoice_importation_product_purchase_price' => $i['valorUnitario'],
                'invoice_importation_product_total' => $i['valorUnitario'] * $i['quantidade'],
                'id_invoice_importation' => $invoice->id_invoice_importation,
                "invoice_importation_product_number" => $v,
                "invoice_importation_product_fabrication_code" => $i['product_fabrication_code'],
                "invoice_importation_product_drawback_number" => $i['product_drawback_number'],
                "invoice_importation_product_discounts" => $i['product_discounts'],
                "invoice_importation_product_icms" => $i['impostos']['icms']['aliquota'],
                "invoice_importation_product_ipi" => $i['impostos']['ipi']['porAliquota']['aliquota'],
            ]);
            
            $totalInvoice += $products->invoice_importation_product_total;
        }

        $totalIPI = $totalInvoice * ($i['impostos']['ipi']['porAliquota']['aliquota'] / 100);
        $totalInvoice += $totalIPI + $despesas;
        $totalICMS = $totalInvoice * ($i['impostos']['icms']['aliquota'] / 100);

        $invoice->invoice_importation_val_icms = $totalICMS;
        $invoice->invoice_importation_val_ipi = $totalIPI;
        $invoice->invoice_importation_total = $totalInvoice;

        $invoice->save();
        
        echo json_encode($data);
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

    public function nfeSingle(){
        return view("invoices.general_invoice"); // retornar para a index de invoices
    }

    public function genPreSingle(Request $request){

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
                if($dia == 0){
                    $dia = 1;
                }
                $parcelas[$i] = [
                    'numero' => '00'.($i+1),
                    'valor' => (float) number_format(($formasValor - $input['desconto'] + $input['valorFrete'])/count($dias),2,'.',''),
                    'vencimento' => date('Y-m-d', strtotime("+".$dia." days"))
                ];

            }
            $total = 0;
            foreach($dias as $i => $dia){
                
                $total = $total + $parcelas[$i]['valor'];

            }
            if($total < ($formasValor - $input['desconto'] + $input['valorFrete'])){
                $resto = ($formasValor - $input['desconto'] + $input['valorFrete']) - $total;
                $parcelas[0]['valor'] = $parcelas[0]['valor'] + $resto;
            }

        }else{
            if($input['condicaoPagamento'] == 0){
                $input['condicaoPagamento'] = 1;
            }
            $pagamentoTipo = 'PagamentoAVista';
            $parcelas = [[
                'numero' => '001',
                'valor' => $formasValor - $input['desconto'] + $input['valorFrete'],
                'vencimento' => date('Y-m-d', strtotime("+".$input['condicaoPagamento']." days"))
            ]];
        }

        //Adiciona dado de Homologacao
        $homologacao = md5(date('Y-m-d H:i:s'));
        $NFe = [
            'id' => $input['id'].$homologacao,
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
                    'formas' => [
                        [
                            'tipo' => $input['formasTipo'],
                            'valor' =>(float) $formasValor - $input['desconto'] + $input['valorFrete']
                        ]
                    ]
                ]
            ],
            'transporte' => [
                'frete' => [
                    'modalidade' => ($input['dadosDoTrasnporte'] != "true")? $input['modalidade'] : 'PorContaDoEmitente'
                ],
                'enderecoEntrega' => [
                    'tipoPessoaDestinatario' => 'J',
                    'cpfCnpjDestinatario' => $input['clientecpfCnpj'],
                    "pais"=> $input['entregapais'],
                    "uf"=> $input['entregauf'],
                    "cidade"=> $input['entregacidade'],
                    "logradouro"=> $input['entregalogadouro'],
                    "numero"=>($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
                    "complemento"=> $input['entregacomplemento'],
                    "bairro"=> $input['entregabairro'],
                    "cep"=> $input['entregacep']
                ],
                "transportadora" => [
                    "usarDadosEmitente" => ($input['dadosDoTrasnporte'] == "true")? true : false,
                    "tipoPessoa" => ($input['dadosDoTrasnporte'] == "true")? null : 'J',
                    "cpfCnpj" => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracpfCnpj'],
                    "nome"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoranome'],
                    "inscricaoEstadual"  =>  ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorainscricaoEstadual'],
                    "enderecoCompleto"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['enderecoCompleto'],
                    "uf"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadorauf'],
                    "cidade"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracidade']
                ],
                "veiculo" => [
                    "placa" => $input['placa'],
                    "uf" => $input['veiculouf']
                ],
                "volume" => [
                    "quantidade" => (float)$input['quantidade'],
                    "especie" => $input['especie'],
                    "marca" => $input['marca'],
                    "numeracao" => $input['numeracao'],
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
                  "numero"=> ($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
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
            "cobranca" => [
                "fatura" => [
                    "numero" => "FAT ".md5(date('d/m/Y H:i:s')),
                    "desconto"=>(float) $input['desconto'],
                    "valorOriginal"  => (float)$formasValor + $input['valorFrete']
                ],
                "parcelas" => $parcelas
            ],
            'itens' => $input['itens'],
            "informacoesAdicionais" => PHP_EOL.'ID INTERNO DA NF: '.$input['id'].$homologacao.PHP_EOL.$input['informacoesAdicionais'] .PHP_EOL.' ICMS EXCLUSO DA BASE DE CALCULO PIS/COFINS CONFORME LIMINAR MS de NUMERO 1004280-77.2020.4.01.3800.'
        ];

        if($input['naturezaOperacao'] == 'Devolução'){
            $NFe['nfeReferenciada'] = [["chaveAcesso" => $input['reference_nfe']]];
        }

        //converte variaveis
        foreach($NFe['itens'] as $v => $i){
            
            $NFe['itens'][$v]['quantidade'] = (float) $NFe['itens'][$v]['quantidade'];
            $NFe['itens'][$v]['valorUnitario'] = (float) $NFe['itens'][$v]['valorUnitario'];
            $NFe['itens'][$v]['frete'] = (float) $input['valorFrete']/count($NFe['itens']);
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'];
            $NFe['itens'][$v]['impostos']['icms']['origem'] = (int) $NFe['itens'][$v]['impostos']['icms']['origem'];
            $NFe['itens'][$v]['impostos']['icms']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['icms']['aliquota'];
            $NFe['itens'][$v]['impostos']['icms']['baseCalculo'] = (float) $NFe['itens'][$v]['impostos']['icms']['baseCalculo'];
            $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'];

        }
        if($input['dadosDoTrasnporte'] == 'true'){
            unset($NFe['transporte']['transportadora']['tipoPessoa']);
            unset($NFe['transporte']['transportadora']['cpfCnpj']);
            unset($NFe['transporte']['transportadora']['nome']);
            unset($NFe['transporte']['transportadora']['inscricaoEstadual']);
            unset($NFe['transporte']['transportadora']['enderecoCompleto']);
            unset($NFe['transporte']['transportadora']['uf']);
            unset($NFe['transporte']['transportadora']['cidade']);
        }
        $client = new \GuzzleHttp\Client();

        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => json_encode($NFe)
        ]);

        
        $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'].$homologacao, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                'Content-Type' => 'application/json',
            ],
            // 'body' => json_encode($NFe)
        ]);
        $data = json_decode( (string) $response2->getBody(), true );

        $Queue = QueueInvoices::create([
            'queue_invoice_id' => $NFe['id'],
            'queue_invoice_status' => $data['status']
        ]);

        while($data['status'] != "Autorizada" && $data['status'] != "Negada"){
            $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'].$homologacao, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                    'Content-Type' => 'application/json',
                ],
                // 'body' => json_encode($NFe)
            ]);
            $data = json_decode( (string) $response2->getBody(), true );
            
            //Atualiza Fila
            $Queue->queue_invoice_status = $data['status'];
            $Queue->save();
        }
        echo json_encode($data);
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
                if($dia == 0){
                    $dia = 1;
                }
                $parcelas[$i] = [
                    'numero' => '00'.($i+1),
                    'valor' => (float) number_format(($formasValor - $input['desconto'] + $input['valorFrete'])/count($dias),2,'.',''),
                    'vencimento' => date('Y-m-d', strtotime("+".$dia." days"))
                ];

            }
            $total = 0;
            foreach($dias as $i => $dia){
                
                $total = $total + $parcelas[$i]['valor'];

            }
            if($total < ($formasValor - $input['desconto'] + $input['valorFrete'])){
                $resto = ($formasValor - $input['desconto'] + $input['valorFrete']) - $total;
                $parcelas[0]['valor'] = $parcelas[0]['valor'] + $resto;
            }

        }else{
            if($input['condicaoPagamento'] == 0){
                $input['condicaoPagamento'] = 1;
            }
            $pagamentoTipo = 'PagamentoAVista';
            $parcelas = [[
                'numero' => '001',
                'valor' => $formasValor - $input['desconto'] + $input['valorFrete'],
                'vencimento' => date('Y-m-d', strtotime("+".$input['condicaoPagamento']." days"))
            ]];
        }

        //Cria Json Para produção
        $NFe = [
            // 'forcarEmissaoContingencia' => true,
            'id' => $input['id'],
            'ambienteEmissao' => 'Producao',
            'naturezaOperacao' => $input['naturezaOperacao'],
            'tipoOperacao' => $input['tipoOperacao'],
            'finalidade' => $input['finalidade'],
            'consumidorFinal' => true,
            'enviarPorEmail' => ($input['enviaNF'] == "true")? true : false,
            'pedido' => [
                'presencaConsumidor' => 'OperacaoPresencial',
                'pagamento' => [
                    'tipo' => $pagamentoTipo,
                    'formas' => [
                        [
                            'tipo' => $input['formasTipo'],
                            'valor' =>(float) $formasValor - $input['desconto'] + $input['valorFrete']
                        ]
                    ]
                ]
            ],
            'transporte' => [
                'frete' => [
                    'modalidade' => ($input['dadosDoTrasnporte'] != "true")? $input['modalidade'] : 'PorContaDoEmitente'
                ],
                'enderecoEntrega' => [
                    'tipoPessoaDestinatario' => 'J',
                    'cpfCnpjDestinatario' => $input['clientecpfCnpj'],
                    "pais"=> $input['entregapais'],
                    "uf"=> $input['entregauf'],
                    "cidade"=> $input['entregacidade'],
                    "logradouro"=> $input['entregalogadouro'],
                    "numero"=>($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
                    "complemento"=> $input['entregacomplemento'],
                    "bairro"=> $input['entregabairro'],
                    "cep"=> $input['entregacep']
                ],
                "transportadora" => [
                    "usarDadosEmitente" => ($input['dadosDoTrasnporte'] == "true")? true : false,
                    "tipoPessoa" => ($input['dadosDoTrasnporte'] == "true")? null : 'J',
                    "cpfCnpj" => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracpfCnpj'],
                    "nome"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoranome'],
                    "inscricaoEstadual"  =>  ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorainscricaoEstadual'],
                    "enderecoCompleto"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['enderecoCompleto'],
                    "uf"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadorauf'],
                    "cidade"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracidade']
                ],
                "veiculo" => [
                    "placa" => $input['placa'],
                    "uf" => $input['veiculouf']
                ],
                "volume" => [
                    "quantidade" => (float)$input['quantidade'],
                    "especie" => $input['especie'],
                    "marca" => $input['marca'],
                    "numeracao" => $input['numeracao'],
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
                  "numero"=> ($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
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
            "cobranca" => [
                "fatura" => [
                    "numero" => "FAT ".md5(date('d/m/Y H:i:s')),
                    "desconto"=>(float) $input['desconto'],
                    "valorOriginal"  => (float)$formasValor  + $input['valorFrete']
                ],
                "parcelas" => $parcelas
            ],
            'itens' => $input['itens'],
            "informacoesAdicionais" => PHP_EOL.'ID INTERNO DA NF: '.$input['id'].PHP_EOL.$input['informacoesAdicionais'] .PHP_EOL.' ICMS EXCLUSO DA BASE DE CALCULO PIS/COFINS CONFORME LIMINAR MS de NUMERO 1004280-77.2020.4.01.3800.'
        ];

        if($input['naturezaOperacao'] == 'Devolução'){
            $NFe['nfeReferenciada'] = [["chaveAcesso" => $input['reference_nfe']]];
        }

        //converte variaveis
        foreach($NFe['itens'] as $v => $i){
            
            $NFe['itens'][$v]['quantidade'] = (float) $NFe['itens'][$v]['quantidade'];
            $NFe['itens'][$v]['valorUnitario'] = (float) $NFe['itens'][$v]['valorUnitario'];
            $NFe['itens'][$v]['frete'] = (float) $input['valorFrete']/count($NFe['itens']);
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'];
            $NFe['itens'][$v]['impostos']['icms']['origem'] = (int) $NFe['itens'][$v]['impostos']['icms']['origem'];
            $NFe['itens'][$v]['impostos']['icms']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['icms']['aliquota'];
            $NFe['itens'][$v]['impostos']['icms']['baseCalculo'] = (float) $NFe['itens'][$v]['impostos']['icms']['baseCalculo'];
            $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'];

        }
        if($input['dadosDoTrasnporte'] == 'true'){
            unset($NFe['transporte']['transportadora']['tipoPessoa']);
            unset($NFe['transporte']['transportadora']['cpfCnpj']);
            unset($NFe['transporte']['transportadora']['nome']);
            unset($NFe['transporte']['transportadora']['inscricaoEstadual']);
            unset($NFe['transporte']['transportadora']['enderecoCompleto']);
            unset($NFe['transporte']['transportadora']['uf']);
            unset($NFe['transporte']['transportadora']['cidade']);
        }
        $client = new \GuzzleHttp\Client();

        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => json_encode($NFe)
        ]);

        
        $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                'Content-Type' => 'application/json',
            ],
            // 'body' => json_encode($NFe)
        ]);
        $data = json_decode( (string) $response2->getBody(), true );

        $Queue = QueueInvoices::create([
            'queue_invoice_id' => $NFe['id'],
            'queue_invoice_status' => $data['status']
        ]);

        while($data['status'] != "Autorizada" && $data['status'] != "Negada"){
            $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                    'Content-Type' => 'application/json',
                ],
                // 'body' => json_encode($NFe)
            ]);
            $data = json_decode( (string) $response2->getBody(), true );

            //Atualiza Fila
            $Queue->queue_invoice_status = $data['status'];
            $Queue->save();
        }

        $invoice = InvoiceSingle::create([
            'invoice_single_code' => $input['id'],
            'invoice_single_description' => $input['informacoesAdicionais'],
            'invoice_single_nature' => $input['naturezaOperacao'],
            'invoice_single_type' => $input['tipoOperacao'] == 'Entrada' ? 0 : 1,
            'invoice_single_expenses' => 0,
            'invoice_single_weight' => $input['pesoBruto'],
            'invoice_single_liquid_weight' => $input['pesoLiquido'],
            'invoice_single_nfe_key' => $data['chaveAcesso'],
            'invoice_single_delivery_method' => ($input['modalidade'] == 'PorContaDoEmitente')? 1 : 2,
            'invoice_single_volume' => $NFe['transporte']['volume']['quantidade'],
            'invoice_single_delivery_time' => 0,
            'invoice_single_payment_terms' => $input['condicaoPagamento'],
            'invoice_single_status' => $data['status'],
            'invoice_single_status_desc' => null,
            'invoice_single_pdf' => isset($data['linkDanfe']) ? $data['linkDanfe'] : null,
            'invoice_single_xml' => isset($data['linkDownloadXml']) ? $data['linkDownloadXml'] : null,
            'invoice_single_number' => isset($data['numero']) ? $data['numero'] : null,
            'invoice_single_serie' => isset($data['serie']) ? $data['serie'] : null,
            'invoice_single_access_key' => isset($data['chaveAcesso']) ? $data['chaveAcesso'] : null,
            'invoice_single_auth_date' => isset($data['dataAutorizacao']) ? $data['dataAutorizacao'] : null,
            'invoice_single_protocol' => isset($data['protocolo']['numero']) ? $data['protocolo']['numero'] : null,
            'invoice_single_cst_icms' => $NFe['itens'][$v]['impostos']['icms']['origem'] . $NFe['itens'][$v]['impostos']['icms']['situacaoTributaria'] ,
            'invoice_single_cst_ipi' => $NFe['itens'][$v]['impostos']['ipi']['situacaoTributaria'],
            'invoice_single_shipping_price' => $input['valorFrete'],
            'id_client' => $input['id_client'],
            'id_shipping' => $input['id_shipping']
        ]);
        
        //Cria Produtos
        $totalICMS = 0;
        $totalInvoice = 0;

        foreach($NFe['itens'] as $v => $i){
            $Products = InvoiceSingleProducts::create([
                'id_product' => $i['codigo'],
                'invoice_single_product_qty' => $i['quantidade'],
                'invoice_single_product_cst' => $i['impostos']['icms']['origem'] . $i['impostos']['icms']['situacaoTributaria'],
                'invoice_single_product_cfop' => $i['cfop'],
                'invoice_single_product_price' => $i['valorUnitario'],
                'invoice_single_product_total' => $i['valorUnitario'] * $i['quantidade'],
                'id_invoice_single' => $invoice->id_invoice_single
            ]);
            $totalICMS += $i['impostos']['icms']['baseCalculo'] * ($i['impostos']['icms']['aliquota']/100);
            $totalInvoice = $totalInvoice + $Products->invoice_single_product_total;

        }

        $invoice->invoice_single_val_icms = $totalICMS;
        $invoice->invoice_single_total = $totalInvoice;

        $invoice->save();
        
        
        echo json_encode($data);
    }

    public function genSale(Request $request, $id_sale){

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
                if($dia == 0){
                    $dia = 1;
                }
                $parcelas[$i] = [
                    'numero' => '00'.($i+1),
                    'valor' => (float) number_format(($formasValor - $input['desconto'] + $input['valorFrete'])/count($dias),2,'.',''),
                    'vencimento' => date('Y-m-d', strtotime("+".$dia." days"))
                ];

            }
            $total = 0;
            foreach($dias as $i => $dia){
                
                $total = $total + $parcelas[$i]['valor'];

            }
            if($total < ($formasValor - $input['desconto'] + $input['valorFrete'])){
                $resto = ($formasValor - $input['desconto'] + $input['valorFrete']) - $total;
                $parcelas[0]['valor'] = $parcelas[0]['valor'] + $resto;
            }

        }else{
            if($input['condicaoPagamento'] == 0){
                $input['condicaoPagamento'] = 1;
            }
            $pagamentoTipo = 'PagamentoAVista';
            $parcelas = [[
                'numero' => '001',
                'valor' => $formasValor - $input['desconto'] + $input['valorFrete'],
                'vencimento' => date('Y-m-d', strtotime("+".$input['condicaoPagamento']." days"))
            ]];
        }

        //Cria Json Para produção
        $NFe = [
            'id' => $input['id'],
            'ambienteEmissao' => 'Producao',
            'naturezaOperacao' => $input['naturezaOperacao'],
            'tipoOperacao' => $input['tipoOperacao'],
            'finalidade' => $input['finalidade'],
            'consumidorFinal' => true,
            'enviarPorEmail' => ($input['enviaNF'] == "true")? true : false,
            'pedido' => [
                'presencaConsumidor' => 'OperacaoPresencial',
                'pagamento' => [
                    'tipo' => $pagamentoTipo,
                    'formas' => [
                        [
                            'tipo' => $input['formasTipo'],
                            'valor' =>(float) $formasValor - $input['desconto'] + $input['valorFrete']
                        ]
                    ]
                ]
            ],
            'transporte' => [
                'frete' => [
                    'modalidade' => ($input['dadosDoTrasnporte'] != "true")? $input['modalidade'] : 'PorContaDoEmitente'
                ],
                'enderecoEntrega' => [
                    'tipoPessoaDestinatario' => 'J',
                    'cpfCnpjDestinatario' => $input['clientecpfCnpj'],
                    "pais"=> $input['entregapais'],
                    "uf"=> $input['entregauf'],
                    "cidade"=> $input['entregacidade'],
                    "logradouro"=> $input['entregalogadouro'],
                    "numero"=>($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
                    "complemento"=> $input['entregacomplemento'],
                    "bairro"=> $input['entregabairro'],
                    "cep"=> $input['entregacep']
                ],
                "transportadora" => [
                    "usarDadosEmitente" => ($input['dadosDoTrasnporte'] == "true")? true : false,
                    "tipoPessoa" => ($input['dadosDoTrasnporte'] == "true")? null : 'J',
                    "cpfCnpj" => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracpfCnpj'],
                    "nome"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoranome'],
                    "inscricaoEstadual"  =>  ($input['dadosDoTrasnporte'] == 1)? null : $input['transportadorainscricaoEstadual'],
                    "enderecoCompleto"  => ($input['dadosDoTrasnporte'] == 1)? null : $input['enderecoCompleto'],
                    "uf"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadorauf'],
                    "cidade"  => ($input['dadosDoTrasnporte'] == "true")? null : $input['transportadoracidade']
                ],
                "veiculo" => [
                    "placa" => $input['placa'],
                    "uf" => $input['veiculouf']
                ],
                "volume" => [
                    "quantidade" => (float)$input['quantidade'],
                    "especie" => $input['especie'],
                    "marca" => $input['marca'],
                    "numeracao" => $input['numeracao'],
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
                  "numero"=> ($input['clientenumero'] != null)? $input['clientenumero'] : 'S/N',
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
            "cobranca" => [
                "fatura" => [
                    "numero" => "FAT ".md5(date('d/m/Y H:i:s')),
                    "desconto"=>(float) $input['desconto'],
                    "valorOriginal"  => (float)$formasValor + $input['valorFrete']
                ],
                "parcelas" => $parcelas
            ],
            'itens' => $input['itens'],
            "informacoesAdicionais" => PHP_EOL.'ID INTERNO DA NF: '.$input['id'].PHP_EOL.$input['informacoesAdicionais'] .PHP_EOL.' ICMS EXCLUSO DA BASE DE CALCULO PIS/COFINS CONFORME LIMINAR MS de NUMERO 1004280-77.2020.4.01.3800.'
        ];

        //converte variaveis
        foreach($NFe['itens'] as $v => $i){
            
            $NFe['itens'][$v]['quantidade'] = (float) $NFe['itens'][$v]['quantidade'];
            $NFe['itens'][$v]['valorUnitario'] = (float) $NFe['itens'][$v]['valorUnitario'];
            $NFe['itens'][$v]['frete'] = (float) $input['valorFrete']/count($NFe['itens']);
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualFederal'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualEstadual'];
            $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'] = (float) $NFe['itens'][$v]['impostos']['percentualAproximadoTributos']['detalhado']['percentualMunicipal'];
            $NFe['itens'][$v]['impostos']['icms']['origem'] = (int) $NFe['itens'][$v]['impostos']['icms']['origem'];
            $NFe['itens'][$v]['impostos']['icms']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['icms']['aliquota'];
            $NFe['itens'][$v]['impostos']['icms']['baseCalculo'] = (float) $NFe['itens'][$v]['impostos']['icms']['baseCalculo'];
            $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'] = (float) $NFe['itens'][$v]['impostos']['ipi']['porAliquota']['aliquota'];

        }
        if($input['dadosDoTrasnporte'] == 'true'){
            unset($NFe['transporte']['transportadora']['tipoPessoa']);
            unset($NFe['transporte']['transportadora']['cpfCnpj']);
            unset($NFe['transporte']['transportadora']['nome']);
            unset($NFe['transporte']['transportadora']['inscricaoEstadual']);
            unset($NFe['transporte']['transportadora']['enderecoCompleto']);
            unset($NFe['transporte']['transportadora']['uf']);
            unset($NFe['transporte']['transportadora']['cidade']);
        }
        $client = new \GuzzleHttp\Client();
        $response = $client->request('POST','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e', [
            'headers' => [
              'Accept' => 'application/json',
              'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
              'Content-Type' => 'application/json',
            ],
            'body' => json_encode($NFe)
        ]);

        
        $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                'Content-Type' => 'application/json',
            ],
            // 'body' => json_encode($NFe)
        ]);
        $data = json_decode( (string) $response2->getBody(), true );
        
        $Queue = QueueInvoices::create([
            'queue_invoice_id' => $NFe['id'],
            'queue_invoice_status' => $data['status'],
            'id_sale' => $id_sale
        ]);

        while($data['status'] != "Autorizada" && $data['status'] != "Negada"){
            $response2 = $client->request('GET','https://api.enotasgw.com.br/v2/empresas/260930C1-3497-49F7-BB3A-D8A5F6700600/nf-e/'.$input['id'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic YmQ3ZDU3Y2UtZDkzMy00MWVmLTkwZTUtOTM1Yzk2NmMwNjAw',
                    'Content-Type' => 'application/json',
                ],
                // 'body' => json_encode($NFe)
            ]);
            $data = json_decode( (string) $response2->getBody(), true );

            //Atualiza Fila
            $Queue->queue_invoice_status = $data['status'];
            $Queue->save();
            
        }

        if($data['status'] == 'Autorizada'){

            $invoice = SaleInvoice::create([
                'sale_invoice_code' => $input['id'],
                'sale_invoice_description' => $input['informacoesAdicionais'],
                'sale_invoice_nature' => $input['naturezaOperacao'],
                'sale_invoice_expenses' => 0,
                'sale_invoice_weight' => $input['pesoBruto'],
                'sale_invoice_liquid_weight' => $input['pesoLiquido'],
                'sale_invoice_nfe_key' => $data['chaveAcesso'],
                'sale_invoice_delivery_method' => ($input['modalidade'] == 'PorContaDoEmitente')? 1 : 2,
                'sale_invoice_volume' => $NFe['transporte']['volume']['quantidade'],
                'sale_invoice_delivery_time' => 0,
                'sale_invoice_payment_terms' => $input['condicaoPagamento'],
                'sale_invoice_status' => $data['status'],
                'sale_invoice_status_desc' => null,
                'sale_invoice_pdf' => $data['linkDanfe'],
                'sale_invoice_xml' => $data['linkDownloadXml'],
                'sale_invoice_number' => $data['numero'],
                'sale_invoice_serie' => $data['serie'],
                'sale_invoice_access_key' => $data['chaveAcesso'],
                'sale_invoice_auth_date' => $data['dataAutorizacao'],
                'sale_invoice_protocol' => $data['protocolo']['numero'],
                'sale_invoice_cst_icms' => $NFe['itens'][$v]['impostos']['icms']['origem'] . $NFe['itens'][$v]['impostos']['icms']['situacaoTributaria'],
                'id_sale' => $id_sale
            ]);
    
            $sale = Sales::find($id_sale);
    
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
            
        }

        echo json_encode($data);
    }

    public function checkNFe(){
        $Queue = QueueInvoices::where('queue_invoice_status', '<>', 'Negada')->where('queue_invoice_status', '<>', 'Autorizada')->get();
        echo json_encode($Queue);
    }
}