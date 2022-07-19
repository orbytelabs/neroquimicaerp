@extends('layouts.layout')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<style>
  .select2-results__group:hover{
    background-color: #5897fb;
    color: white;
    cursor: pointer;
  }

  .img-thumbnail{
    max-height: 340px !important;
    /* max-width: 100% !important; */
  }

  .select2-container--default .select2-selection--multiple{
    border: 1px solid #e9ecef !important;
  }

  .select2-results__option.select2-results__option--selectable:not(:hover){
    color: #67757c;
    background: white;
  }

  .select2-results__group:hover+ul .select2-results__option.select2-results__option--selectable{
    background-color: #eef5f9;
    /* color: white; */
  }

  .select2-results__option--selected{
    background-color: #ddd !important;
    color: #67757c;
  }

  .accordion-item{
    background-color: white !important;
  }

  .accordion-button{
    background-color: white !important;
    color: #67757c !important;
  }
</style>
@endpush
@section('content')
<div class="col-12">
    <div class="card mx-2">
        <div class="border-bottom title-part-padding">
            <h4 class="card-title mb-0">Lançamento de NF</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item">
                            <a id="menu-1" href="javascript::void();" onClick="changeMenu(1)" data-toggle="tab" aria-expanded="true" class="nav-link active">
                                <span class="d-none d-lg-block">Emitente/Destinatario</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="menu-2" href="javascript::void();" onClick="changeMenu(2)" data-toggle="tab" aria-expanded="false" class="nav-link">
                                <span class="d-none d-lg-block">Cabeçalho da Nota</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="menu-3" href="javascript::void();" onClick="changeMenu(3)" data-toggle="tab" aria-expanded="false" class="nav-link">
                                <span class="d-none d-lg-block">Transportadora</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="menu-4" href="javascript::void();" onClick="changeMenu(4)" data-toggle="tab" aria-expanded="false" class="nav-link">
                                <span class="d-none d-lg-block">Dados dos Produtos</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="menu-5" href="javascript::void();" onClick="changeMenu(5)" data-toggle="tab" aria-expanded="false" class="nav-link">
                                <span class="d-none d-lg-block">Calculo do imposto</span>
                            </a>
                        </li>    
                    </ul>
                </div>
            </div>
            <div class="row">
                <form class="" novalidate method="post" enctype="multipart/form-data" id="form-generate_nf">
                    @csrf
                    <div class="col-md-12">
                        <div class="tab-content">
                            <!-- Informações da cotação -->
                            <div class="tab-pane show active" id="tab-1">
                                <h5 class="mb-3"><b>EMITENTE</b></h5>

                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label>Nome/Razão Social</label>
                                        <input type="text" value="{{$provider->provider_corporate_name}}" name="purchase_invoice_sender_name" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>CNPJ/CNPF</label>
                                        <input type="text" name="purchase_invoice_sender_document" class="form-control cnpj-inputmask">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Endereço</label>
                                        <input type="text" value="{{$provider->provider_address_street.' '.$provider->provider_address_number}}" name="purchase_invoice_sender_address" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Bairro</label>
                                        <input type="text" value="{{$provider->provider_address_district}}" name="purchase_invoice_sender_district" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>CEP</label>
                                        <input type="text" value="{{$provider->provider_cep}}" name="purchase_invoice_sender_cep" class="form-control cep-inputmask">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Municipio</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>UF</label>
                                        <input type="text" value="{{$provider->provider_address_state}}" name="purchase_invoice_sender_uf" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>IE</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                </div>

                                <hr>

                                <h5 class="mt-4 mb-3"><b>DESTINATARIO/REMETENTE</b></h5>

                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label>Nome/Razão Social</label>
                                        <input type="text" value="{{$provider->provider_corporate_name}}" name="purchase_invoice_sender_name" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>CNPJ/CNPF</label>
                                        <input type="text" name="purchase_invoice_sender_document" class="form-control cnpj-inputmask">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Endereço</label>
                                        <input type="text" value="{{$provider->provider_address_street.' '.$provider->provider_address_number}}" name="purchase_invoice_sender_address" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Bairro</label>
                                        <input type="text" value="{{$provider->provider_address_district}}" name="purchase_invoice_sender_district" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>CEP</label>
                                        <input type="text" value="{{$provider->provider_cep}}" name="purchase_invoice_sender_cep" class="form-control cep-inputmask">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Municipio</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>UF</label>
                                        <input type="text" value="{{$provider->provider_address_state}}" name="purchase_invoice_sender_uf" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>IE</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                </div>

                                <div class="text-xs-right mt-4">
                                    <a href="{{route('purchase_order.index')}}">
                                        <button type="button" class="btn btn-danger rounded-pill px-4">
                                            Cancelar
                                        </button>
                                    </a>
                                    <button type="button" class="btn btn-info rounded-pill px-4" onclick="nextTab();">Proximo</button>
                                </div>
                            </div>
                            <div class="tab-pane" id="tab-2">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label>Nª NF</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    
                                    <div class="col-md-1">
                                        <label>Serie</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>

                                    <div class="col-md-8">
                                        <label>Chave de Acesso</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-9">
                                        <label>Protocolo de Autorização de uso</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <label>Natureza da Operação</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label>Data da Emissão</label>
                                        <input type="date" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>

                                    <div class="col-md-3">
                                        <label>Data da Saida</label>
                                        <input type="date" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <label>Hora de Saida</label>
                                        <input type="time" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                </div>

                                <hr>

                                <h5 class="mt-4 mb-3"><b>FATURA/DUPLICATA</b></h5>

                                <div class="row">
                                    @foreach($order_payments as $index => $data)
                                        @if($index == 1 || $index % 3 == 1)
                                            <div class="col-md-4 mb-3" style="border-right: 1px #455a64 solid; border-left: 1px #455a64 solid;">
                                        @else
                                            <div class="col-md-4 mb-3">
                                        @endif
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>{{str_pad($index+1 , 3 , '0' , STR_PAD_LEFT)}}</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>{{$data['date']}}</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>{{number_format($data['value'], 2, ',', '.')}}</label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="text-xs-right mt-4">
                                    <a href="javascript::void();">
                                        <button onclick="previousTab()" type="button" class="btn btn-secondary rounded-pill px-4">
                                            Voltar
                                        </button>
                                    </a>
                                    <button type="button" class="btn btn-info rounded-pill px-4" onclick="nextTab();">Proximo</button>
                                </div>
                            </div>
                            <div class="tab-pane" id="tab-3">
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label>Nome/Razão Social</label>
                                        <input type="text" value="{{$provider->provider_corporate_name}}" name="purchase_invoice_sender_name" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>CNPJ/CNPF</label>
                                        <input type="text" name="purchase_invoice_sender_document" class="form-control cnpj-inputmask">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Endereço</label>
                                        <input type="text" value="{{$provider->provider_address_street.' '.$provider->provider_address_number}}" name="purchase_invoice_sender_address" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Bairro</label>
                                        <input type="text" value="{{$provider->provider_address_district}}" name="purchase_invoice_sender_district" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>CEP</label>
                                        <input type="text" value="{{$provider->provider_cep}}" name="purchase_invoice_sender_cep" class="form-control cep-inputmask">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Municipio</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>UF</label>
                                        <input type="text" value="{{$provider->provider_address_state}}" name="purchase_invoice_sender_uf" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label>IE</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                </div>

                                <div class="text-xs-right mt-4">
                                    <a href="javascript::void();">
                                        <button onclick="previousTab()" type="button" class="btn btn-secondary rounded-pill px-4">
                                            Voltar
                                        </button>
                                    </a>
                                    <button type="button" class="btn btn-info rounded-pill px-4" onclick="nextTab();">Proximo</button>
                                </div>
                            </div>
                            <div class="tab-pane" id="tab-4">
                                <div class="accordion" id="accordionExample">
                                @foreach($products as $i => $product)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-{{$i}}">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{$i}}" aria-expanded="{{$i == 0 ? 'true' : 'false'}}" aria-controls="collapseOne">
                                                {{$product['product_sku'].' - '.$product['product_name']}} | Qtd: {{$product['quantity']}}{{$product['product_unit']}} | Total: R${{$product['total_price']}}
                                            </button>
                                        </h2>
                                        <div id="collapse-{{$i}}" class="accordion-collapse collapse {{$i == 0 ? 'show' : ''}}" aria-labelledby="heading-{{$i}}" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <div class="row mb-2">
                                                    <input type="hidden" value="{{$product['id_product']}}" name="id_product[]" class="form-control">
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">NCM/SH</label>
                                                        <input type="text" value="{{$product['product_ncm']}}" name="purchase_invoice_product_ncmsh[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">CSOSN</label>
                                                        <input type="text" value="" name="purchase_invoice_product_cson[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">CFOP</label>
                                                        <input type="text" value="" name="purchase_invoice_product_cfop[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">Val. UN.</label>
                                                        <input type="text" value="{{$product['price']}}" name="purchase_invoice_product_val_un[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">BCICMS</label>
                                                        <input type="text" value="" name="purchase_invoice_product_scims[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">Val ICMS</label>
                                                        <input type="text" value="" name="purchase_invoice_product_val_icms[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">ALIQ ICMS</label>
                                                        <input type="text" value="" name="purchase_invoice_product_alo_icms[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">ALIQ. IPI</label>
                                                        <input type="text" value="" name="purchase_invoice_product_ipi[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">Lote</label>
                                                        <input type="text" value="" name="product_batch_name[]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="control-label">Validade</label>
                                                        <input type="date" value="" name="product_bacth_validity[]" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="text-xs-right mt-4">
                                    <a href="javascript::void();">
                                        <button onclick="previousTab()" type="button" class="btn btn-secondary rounded-pill px-4">
                                            Voltar
                                        </button>
                                    </a>
                                    <button type="button" class="btn btn-info rounded-pill px-4" onclick="nextTab();">Proximo</button>
                                </div>
                            </div>
                            <div class="tab-pane" id="tab-5">
                                <div class="row mb-3">
                                    <div class="col-md-2">
                                        <label>BC ICMS</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Valor do ICMS</label>
                                        <input type="text" value="{{$provider->provider_address_state}}" name="purchase_invoice_sender_uf" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>BC ICMS Sub</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>

                                    <div class="col-md-2">
                                        <label>Valor do ICMS Sub</label>
                                        <input type="text" value="{{$provider->provider_address_city}}" name="purchase_invoice_sender_city" class="form-control">
                                    </div>

                                    <div class="col-md-4">
                                        <label>Valor Total dos Produtos</label>
                                        <input type="text" value="{{$provider->provider_address_state}}" name="purchase_invoice_sender_uf" class="form-control">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-2">
                                        <label>Valor do Frete</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Valor do Seguro</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Desconto</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>

                                    <div class="col-md-2">
                                        <label>Valor do IPI</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>

                                    <div class="col-md-4">
                                        <label>Valor Total da Nota</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-2">
                                        <label>Outras Despesas</label>
                                        <input type="text" value="{{$provider->provider_ie}}" name="purchase_invoice_sender_ie" class="form-control">
                                    </div>
                                </div>

                                <div class="text-xs-right mt-4">
                                    <a href="javascript::void();">
                                        <button onclick="previousTab()" type="button" class="btn btn-secondary rounded-pill px-4">
                                            Voltar
                                        </button>
                                    </a>
                                    <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--<form class="" novalidate method="post" enctype="multipart/form-data" id="form-generate_nf">
                @csrf()

                <h4 class="mt-4 mb-3">FATURA/DUPLICATA</h4>

                <div class="row">
                    @foreach($order_payments as $index => $data)
                        @if($index == 1 || $index % 3 == 1)
                            <div class="col-md-4 mb-2" style="border-right: 1px #455a64 solid; border-left: 1px #455a64 solid;">
                        @else
                            <div class="col-md-4 mb-2">
                        @endif
                            <div class="row">
                                <div class="col-md-4">
                                    <label>{{str_pad($index+1 , 3 , '0' , STR_PAD_LEFT)}}</label>
                                </div>
                                <div class="col-md-4">
                                    <label>{{$data['date']}}</label>
                                </div>
                                <div class="col-md-4">
                                    <label>{{number_format($data['value'], 2, ',', '.')}}</label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <h4 class="mt-4 mb-3">CALCULO DO IMPOSTO</h4>

                <div class="row mb-2">
                    <div class="col-md-2">
                        <label>B. de calc. ICMS</label>
                        <input type="text" name="purchase_invoice_base_calc_icms" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Val. ICMS</label>
                        <input type="text" name="purchase_invoice_icms_value" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>B. de calc. do ICMS subst.</label>
                        <input type="text" name="purchase_invoice_base_calc_icms_subst" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Val. do ICMS subst.</label>
                        <input type="text" name="purchase_invoice_icms_value_subst" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Total produtos</label>
                        <input type="text" value="{{$PurchaseOrder->budget_product_total}}" name="purchase_invoice_total_value_products" class="form-control">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-2">
                        <label>Val. Frete</label>
                        <input type="text" name="purchase_invoice_shipping_price" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Val. Seguro</label>
                        <input type="text" name="purchase_invoice_security_price" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Desconto</label>
                        <input type="text" value="{{$PurchaseOrder->purchase_order_discount}}" name="purchase_invoice_discount" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Outras despesas</label>
                        <input type="text" name="purchase_invoice_other_expenses" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Val. do NPI</label>
                        <input type="text" name="purchase_invoice_npi_price" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Val. total da nota</label>
                        <input type="text" name="purchase_invoice_total_price_note" class="form-control">
                    </div>
                </div>

                <h4 class="mt-4 mb-3">TRANSPORTADOR/VOLUMES TRANSPORTADOS</h4>

                <div class="row mb-2">
                    <div class="col-md-4">
                        <label>Razão Social</label>
                        <input type="text" name="purchase_invoice_shipping_name" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Frete por conta</label>
                        <input type="text" name="purchase_invoice_shipping_price_count" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <label>ANTT</label>
                        <input type="text" name="purchase_invoice_code_antt" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Placa do veiculo</label>
                        <input type="text" name="purchase_invoice_license_plate" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <label>UF</label>
                        <input type="text" name="purchase_invoice_shipping_uf" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>CNPJ</label>
                        <input type="text" name="purchase_invoice_shipping_document" class="form-control cnpj-inputmask">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-5">
                        <label>Endereço</label>
                        <input type="text" name="purchase_invoice_shipping_address" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Municipio</label>
                        <input type="text" name="purchase_invoice_shipping_city" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <label>UF</label>
                        <input type="text" name="purchase_invoice_shipping_uf_2" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>IE</label>
                        <input type="text" name="purchase_invoice_shipping_ie" class="form-control">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-2">
                        <label>Quantidade</label>
                        <input type="text" name="purchase_invoice_shipping_quantity" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Especie</label>
                        <input type="text" name="purchase_invoice_shipping_specie" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Marca</label>
                        <input type="text" name="purchase_invoice_shipping_mark" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Numeração</label>
                        <input type="text" name="purchase_invoice_shipping_number" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Peso Bruto</label>
                        <input type="text" name="purchase_invoice_shipping_gross_weight" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>Peso Liquido</label>
                        <input type="text" name="purchase_invoice_shipping_net_weight" class="form-control">
                    </div>
                </div>

                <h4 class="mt-4 mb-3">DADOS DO PRODUTO</h4>
                
                @foreach($products as $product)
                    <div class="row mb-2">
                        <input type="hidden" value="{{$product['id_product']}}" name="id_product[]" class="form-control">
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Lote</label>
                            <input type="text" value="" name="product_batch_name[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Validade</label>
                            <input type="text" value="" name="product_bacth_validity[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Cod.</label>
                            <input type="text" value="{{$product['product_sku']}}" name="purchase_invoice_product_cod[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Desc.</label>
                            <input type="text" value="{{$product['product_name']}}" name="purchase_invoice_product_desc[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">NCM/SH</label>
                            <input type="text" value="{{$product['product_ncm']}}" name="purchase_invoice_product_ncmsh[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">CSOSN</label>
                            <input type="text" value="" name="purchase_invoice_product_cson[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">CFOP</label>
                            <input type="text" value="" name="purchase_invoice_product_cfop[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">UN</label>
                            <input type="text" value="{{$product['product_unit']}}" name="purchase_invoice_product_un[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Quant.</label>
                            <input type="text" value="{{$product['quantity']}}" name="purchase_invoice_product_qty[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Val. UN.</label>
                            <input type="text" value="{{$product['price']}}" name="purchase_invoice_product_val_un[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Total</label>
                            <input type="text" value="{{$product['total_price']}}" name="purchase_invoice_product_val_total[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">BCICMS</label>
                            <input type="text" value="" name="purchase_invoice_product_scims[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">ALIQ. IPI</label>
                            <input type="text" value="" name="purchase_invoice_product_ipi[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">Val ICMS</label>
                            <input type="text" value="" name="purchase_invoice_product_val_icms[]" class="form-control">
                        </div>
                        <div class="col">
                            <label style="font-size: 13px;" class="control-label">ALIQ ICMS</label>
                            <input type="text" value="" name="purchase_invoice_product_alo_icms[]" class="form-control">
                        </div>
                    </div>
                @endforeach
                <div class="text-xs-right mt-4">
                    <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
                    <a href="{{route('purchase_order.index')}}">
                        <button type="button" class="btn btn-danger rounded-pill px-4">
                            Cancelar
                        </button>
                    </a>
                </div>
            </form> -->
        </div>
    </div>
</div>
@endsection
@push('scripts')
    <!-- All Jquery -->
    <!-- -------------------------------------------------------------- -->
    <script src="{{url('/js/libs/jquery/dist/jquery.min.js')}}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{url('/js/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <!-- apps -->
    <script src="{{url('/js/app.min.js')}}"></script>
    <script src="{{url('/js/app.init.js')}}"></script>
    <script src="{{url('/js/app-style-switcher.js')}}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{url('/js/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/sparkline/sparkline.js')}}"></script>
    <!--Wave Effects -->
    <script src="{{url('/js/waves.js')}}"></script>
    <!--Menu sidebar -->
    <script src="{{url('/js/sidebarmenu.js')}}"></script>
    <!--Custom JavaScript -->
    <script src="{{url('/js/feather.min.js')}}"></script>
    <script src="{{url('/js/custom.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
    <!-- Toast mensages -->
    <script src="{{url('/js/extra-libs/toastr/dist/build/toastr.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/toastr/toastr-init.js')}}"></script>
    <script src="{{url('/js/notification-toast.js')}}"></script>
    <!-- mask cpf -->
    <script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>
    <script src="{{url('/js/jquery.md5.js')}}"></script>
    <!-- select2 -->
    

    <script>
        !(function (window, document, $) {
        "use strict";
            $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
                event.preventDefault();
                generateNF();
            }
            });
        })(window, document, jQuery);

        $(function(){
            tab = 1;
        })

        function changeMenu(number){
            $("#tab-"+tab).removeClass("show").removeClass("active");
            $("#menu-"+tab).removeClass('active');

            $("#tab-"+number).addClass("show").addClass("active");
            $("#menu-"+number).addClass('active');

            tab = number;
        }

        function nextTab(){
            if(tab == 5){
                return true;
            }

            $("#tab-"+tab).removeClass("show").removeClass("active");
            $("#menu-"+tab).removeClass('active');
            tab++;
            $("#tab-"+tab).addClass("show").addClass("active");
            $("#menu-"+tab).addClass('active');
        }

        function previousTab(){
            if(tab == 1){
                return true;
            }

            $("#tab-"+tab).removeClass("show").removeClass("active");
            $("#menu-"+tab).removeClass('active');
            tab--;
            $("#tab-"+tab).addClass("show").addClass("active");
            $("#menu-"+tab).addClass('active');
        }

        function generateNF(){
            $.ajax({
                url : "{{route('purchase_invoice.generateNF', $PurchaseOrder->id_purchase_order)}}",
                type : 'post',
                data : $("#form-generate_nf").serialize(),
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(msg){
                // chamar função de acerto.
                successmsg("NF lançada com sucesso!!!");

                setTimeout(() => {
                    window.open('{{route("purchase_order.barcode", $PurchaseOrder->id_purchase_order)}}', '_blank');
                }, 500);
                
                setTimeout(() => {
                    
                    window.location.replace("{{route('purchase_order.index')}}")
                }, 1500);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        }

    </script>
@endpush
