@extends('layouts.layout')
@push('css')

@endpush
@section('content')
<div class="row">
  <!-- Column -->
    <div class="col-lg-12 col-xl-12 col-md-12">
        <div class="card mx-2">
            <div class="card-body">
                <h4 class="card-title">Cotação</h4>
                <div class="row">
                    <div class="col-md-12">
                        <ul class="nav nav-tabs mb-3">
                            <li class="nav-item">
                                <a id="menu-1" onClick="javascript:void(0);" data-toggle="tab" aria-expanded="true" class="nav-link active">
                                    <span class="d-none d-lg-block">Informações</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu-2" href="javascript:void(0);" data-toggle="tab" aria-expanded="false" class="nav-link">
                                    <span class="d-none d-lg-block">Cliente</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu-3" href="javascript:void(0);" data-toggle="tab" aria-expanded="false" class="nav-link">
                                    <span class="d-none d-lg-block">Entrega</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu-4" href="javascript:void(0);" data-toggle="tab" aria-expanded="false" class="nav-link">
                                    <span class="d-none d-lg-block">Pagamento</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu-5" href="javascript:void(0);" data-toggle="tab" aria-expanded="false" class="nav-link">
                                    @if($type != 1)
                                        <span class="d-none d-lg-block">Produtos</span>
                                    @else
                                        <span class="d-none d-lg-block">Serviço</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu-6" href="javascript:void(0);" data-toggle="tab" aria-expanded="false" class="nav-link">
                                    <span class="d-none d-lg-block">Geral</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <form id="form-quotation">
                        @csrf
                        <div class="col-md-12">
                            <div class="tab-content">
                                <!-- Informações da cotação -->
                                <div class="tab-pane show active" id="tab-1">
                                    <input type="hidden" id="id_quotation" name="id_quotation">
                                    <input type="hidden" type="hidden" name="quotation_type" value="{{$type}}">
                                    <div class="row mt-2">
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Nª da cotação</label>
                                            <input disabled class="form-control" id="quotation_code_ex" value="">
                                            <input type="hidden" class="form-control" id="quotation_code" name="quotation_code" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Data da cotação</label>
                                            <input class="form-control" type="date" required id="quotation_date" name="quotation_date" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Validade</label>
                                            <input class="form-control" type="date" required id="quotation_validation_date" name="quotation_validation_date" value="">
                                        </div>

                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Vendedor</label>
                                            <select class="form-control select2" required id="id_seller" name="id_seller">
                                                
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Regime Financeiro</label>
                                            <select class="form-control select2" required id="quotation_financial_regime" name="quotation_financial_regime">
                                                <option value="0">NORMAL</option>
                                                <option value="1">SEM FINANCEIRO</option>
                                                <option value="2">SEM FINANCEIRO INVERTIDO</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mt-2">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" name="has_seller" id="has_seller">
                                                <label class="form-check-label text-info" for="has_seller">Sem vendedor?</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIM Informações da cotação -->
                                <!-- Informações do cliente -->
                                <div class="tab-pane" id="tab-2">
                                    <div class="row">
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Cliente</label>
                                            <select class="form-control select2" id="id_client" name="id_client">
                                                
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>CNPJ</label>
                                            <input disabled class="form-control" id="client_cnpj" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>IE</label>
                                            <input disabled class="form-control" id="client_ie" value="">
                                        </div>

                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Contato</label>
                                            <input disabled class="form-control" id="client_contact_name" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Telefone</label>
                                            <input disabled class="form-control" id="client_contact_phone" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>E-mail</label>
                                            <input disabled class="form-control" id="client_contact_email" value="">
                                        </div>

                                        <div class="col-md-6 mb-3 form-group">
                                            <label>Endereço</label>
                                            <input disabled class="form-control" id="client_address" value="">
                                        </div>

                                        <input type="hidden" id="client_state" value="">
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-3">
                                    <div class="row">
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Forma de entrega</label>
                                            <select class="form-control select2" id="quotation_delivery_method" name="quotation_delivery_method">
                                                <option value="1">Frete FOP</option>
                                                <option value="2">Frete CIF</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Prazo de entrega</label>
                                            <input class="form-control" type="number" id="quotation_delivery_time" name="quotation_delivery_time" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Valor do Frete</label>
                                            <input type="number" step="0.0001" class="form-control" id="quotation_delivery_price" name="quotation_delivery_price" value="">
                                        </div>

                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Transportadora</label>
                                            <select class="form-control select2" id="id_shipping" name="id_shipping">
                                                
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>CNPJ</label>
                                            <input disabled class="form-control" id="shipping_cnpj" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>IE</label>
                                            <input disabled class="form-control" id="shipping_ie" value="">
                                        </div>

                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Contato</label>
                                            <input disabled class="form-control" id="shipping_contact_name" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Telefone</label>
                                            <input disabled class="form-control" id="shipping_contact_phone" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>E-mail</label>
                                            <input disabled class="form-control" id="shipping_contact_email" value="">
                                        </div>

                                        <div class="col-md-6 mb-3 form-group">
                                            <label>Endereço</label>
                                            <input disabled class="form-control" id="shipping_address" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-4">
                                    <div class="row">
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Condição de pagamento</label>
                                            <input class="form-control" id="quotation_payment_terms" name="quotation_payment_terms" value="">
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Metodo de pagamento</label>
                                            <select class="form-control select2" id="quotation_payment_method" name="quotation_payment_method">
                                                <option value="1">Cartão</option>
                                                <option value="2">Boleto</option>
                                                <option value="3">Dinheiro</option>
                                                <option value="4">PIX</option>
                                                <option value="5">TED</option>
                                                <option value="6">Cheque</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3 form-group">
                                            <label>Desconto</label>
                                            <input type="number" step="0.000001" class="form-control" id="quotation_payment_discount" name="quotation_payment_discount" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-5">
                                    @if($type != 1)
                                        <div class="row">
                                            <input type="hidden" id="id_quotation_product" value="">
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Produto</label>
                                                <select class="form-control select2" id="id_product" name="id_product">
                                                    
                                                </select>
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Lote</label>
                                                <select class="form-control select2" id="id_product_batch" name="id_product_batch">
                                                </select>
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Nº Pedido</label>
                                                <input class="form-control" id="quotation_product_order_number" name="quotation_product_order_number" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Nº Item</label>
                                                <input class="form-control" id="quotation_product_number" name="quotation_product_number" value="">
                                            </div>
                                            <div class="col-md-1 mb-3 form-group">
                                                <label>CEST</label>
                                                <input class="form-control" id="quotation_product_cest" name="quotation_product_cest" value="">
                                            </div>
                                            <div class="col-md-1 mb-3 form-group">
                                                <label>CFOP</label>
                                                <input class="form-control" id="quotation_product_cfop" name="quotation_product_cfop" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>GTIN</label>
                                                <input class="form-control" id="quotation_product_gtin" name="quotation_product_gtin" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>CST</label>
                                                <input class="form-control" id="quotation_product_cst" name="quotation_product_cst" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Qtd</label>
                                                <input class="form-control" type="number" id="quotation_product_quantity" name="quotation_product_quantity" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Vol.</label>
                                                <input class="form-control" type="number" id="quotation_product_volume" name="quotation_product_volume" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Valor de compra</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_purchase_price" name="quotation_product_purchase_price" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Diluição</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_dilution" name="quotation_product_dilution" value="">
                                            </div>

                                            <div class="col-md-2 mb-3 form-group">
                                                <label>ALIQ ICMS</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_icms" name="quotation_product_icms" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Val. ICMS</label>
                                                <input class="form-control calculateTotal " type="number" id="quotation_product_val_icms_view" disabled value="">
                                                <input class="form-control " type="hidden" id="quotation_product_val_icms" name="quotation_product_val_icms" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>ALIQ IPI</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_ipi" name="quotation_product_ipi" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>Val. IPI</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_val_ipi_view" disabled value="">
                                                <input class="form-control" type="hidden" id="quotation_product_val_ipi" name="quotation_product_val_ipi" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Comissão Vendedor</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_seller_commission" name="quotation_product_seller_commission" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Taxa Administrativa (%)</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_admin_tax" name="quotation_product_admin_tax" value="">
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Embalagem</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_packing_price" name="quotation_product_packing_price" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Despesas Extras</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_expenses" name="quotation_product_expenses" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Frete</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_shipping_price" name="quotation_product_shipping_price" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Custo Total</label>
                                                <input class="form-control" type="number" disabled id="quotation_product_total_price_view" value="">
                                                <input class="form-control" type="hidden" id="quotation_product_total_price" name="quotation_product_total_price" value="">
                                            </div>
                                            
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Lucro (%)</label>
                                                <input class="form-control" disabled id="quotation_product_profit_percentage_view" value="">
                                                <input class="form-control" type="hidden" id="quotation_product_profit_percentage" name="quotation_product_profit_percentage" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Lucro</label>
                                                <input class="form-control" disabled id="quotation_product_profit_view" value="">
                                                <input class="form-control" type="hidden" id="quotation_product_profit" name="quotation_product_profit" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Valor de Venda</label>
                                                <input class="form-control calculateTotal" type="number" id="quotation_product_sale_price" name="quotation_product_sale_price" value="">
                                            </div>
                                            <div class="col-md-2 mb-3 form-group">
                                                <label>S/IPI</label>
                                                <input class="form-control calculateTotal" type="number" id="sipi" value="">
                                            </div>
                                            <div class="col-md-4 mb-3 form-group">
                                                <label>Observação</label>
                                                <input class="form-control" type="text" id="quotation_product_observation" name="quotation_product_observation" value="">
                                            </div>
                                            <div class="col-md-3 mb-3 form-group">
                                                <button type="button" id="btn-add-product" onclick="addProduct()" class="btn btn-info mt-4 rounded-pill px-4">Adicionar Produto</button>
                                                <button style="display: none;" type="button" id="btn-update-product" onclick="updateProduct()" class="btn btn-info mt-4 rounded-pill px-4">Atualizar Produto</button>
                                            </div>

                                            <hr>
                                            <div class="col-md-12" style="overflow-y: auto"> 

                                                <table class="table table-bordered nowrap display">
                                                    <thead>
                                                        <tr>
                                                            <th>Produto</th>
                                                            <th>Lote</th>
                                                            <th>Nº Pedido</th>
                                                            <th>Nº Item</th>
                                                            <th>CEST</th>
                                                            <th>CFOP</th>
                                                            <th>GTIN</th>
                                                            <th>CST</th>
                                                            <th>Qtd</th>
                                                            <th>Vol</th>
                                                            <th>Compra</th>
                                                            <th>Diluição</th>
                                                            <th>ICMS</th>
                                                            <th>Val. ICMS</th>
                                                            <th>IPI</th>
                                                            <th>Val. IPI</th>
                                                            <th>Comissão</th>
                                                            <th>Taxa Adm</th>
                                                            <th>Embalagem</th>
                                                            <th>Despesas</th>
                                                            <th>Frete</th>
                                                            <th>Custo Total</th>
                                                            <th>Lucro (%)</th>
                                                            <th>Lucro</th>
                                                            <th>Venda</th>
                                                            <th>S/IPI</th>
                                                            <th>Total</th>
                                                            <th>Observação</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="table-products">

                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    @else
                                        <div class="row">
                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Serviço</label>
                                                <select class="form-control select2" id="id_service" name="id_service">
                                                    
                                                </select>
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Imposto</label>
                                                <input type="text" readonly id="service_taxes" class="form-control">
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>INSS</label>
                                                <input type="text" readonly id="service_inss" class="form-control">
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Custo Total</label>
                                                <input type="text" readonly id="service_total_price" class="form-control">
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Lucro</label>
                                                <input type="text" readonly id="service_profit" class="form-control">
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Lucro (%)</label>
                                                <input type="text" readonly id="service_percentage" class="form-control">
                                            </div>

                                            <div class="col-md-3 mb-3 form-group">
                                                <label>Preço de Venda</label>
                                                <input type="text" readonly id="selling_price" name="selling_price" class="form-control">
                                            </div>

                                            <div class="col-md-12">
                                                <div class="row" id="div-service-products">

                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                </div>
                                <div class="tab-pane" id="tab-6">
                                    <div class="row">
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Nª da cotação</label>
                                            <input class="form-control" id="quotation_code_ex_view" disabled value="">
                                        </div>
                                        <div class="col-md-2 mb-3 form-group">
                                            <label>Data da cotação</label>
                                            <input class="form-control" type="date" id="quotation_date_view" disabled value="">
                                        </div>
                                        <div class="col-md-2 mb-3 form-group">
                                            <label>Validade</label>
                                            <input class="form-control" type="date" id="quotation_validation_date_view" disabled value="">
                                        </div>

                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Vendedor</label>
                                            <input class="form-control" id="id_seller_view" disabled>
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Regime Financeiro</label>
                                            <select class="form-control select2" id="quotation_financial_regime_view" disabled>
                                                <option value="0">NORMAL</option>
                                                <option value="1">SEM FINANCEIRO</option>
                                                <option value="2">SEM FINANCEIRO INVERTIDO</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Cliente</label>
                                            <input class="form-control" id="id_client_view" disabled>
                                        </div>

                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Contato</label>
                                            <input disabled class="form-control" id="client_contact_name_view">
                                        </div>

                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Telefone</label>
                                            <input disabled class="form-control" id="client_contact_phone_view" value="">
                                        </div>

                                        <div class="col-md-3 mb-3 form-group">
                                            <label>E-mail</label>
                                            <input disabled class="form-control" id="client_contact_email_view" value="">
                                        </div>
                                        
                                        <div class="col-md-8 mb-3 form-group">
                                            <label>Endereço</label>
                                            <input disabled class="form-control" id="client_address_view" value="">
                                        </div>
                                        
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Forma de entrega</label>
                                            <select class="form-control select2" id="quotation_delivery_method_view" disabled >
                                                <option value="1">Frete FOP</option>
                                                <option value="2">Frete CIF</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Prazo de entrega</label>
                                            <input class="form-control" type="number" id="quotation_delivery_time_view" disabled value="">
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Valor do Frete</label>
                                            <input type="number" step="0.0001" class="form-control" id="quotation_delivery_price_view" disabled value="">
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Transportadora</label>
                                            <input class="form-control" disabled id="id_shipping_view" name="id_shipping">
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Condição de pagamento</label>
                                            <input class="form-control" id="quotation_payment_terms_view" disabled value="">
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Metodo de pagamento</label>
                                            <select class="form-control select2" id="quotation_payment_method_view" disabled>
                                                <option value="1">Cartão</option>
                                                <option value="2">Boleto</option>
                                                <option value="3">Dinheiro</option>
                                                <option value="4">PIX</option>
                                                <option value="5">TED</option>
                                                <option value="6">Cheque</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Desconto</label>
                                            <input type="number" step="0.000001" class="form-control" id="quotation_payment_discount_view" disabled value="">
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Peso Liquido</label>
                                            <input class="form-control" type="number" id="quotation_net_weight" name="quotation_net_weight">
                                        </div>
                                        <div class="col-md-3 mb-3 form-group">
                                            <label>Peso Bruto</label>
                                            <input class="form-control" type="number" id="quotation_gross_weight" name="quotation_gross_weight">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-12" style="overflow-y: auto"> 

                                        <table class="table table-bordered nowrap display">
                                            <thead>
                                                <tr>
                                                    <th>Produto</th>
                                                    <th>Lote</th>
                                                    <th>Nº Pedido</th>
                                                    <th>Nº Item</th>
                                                    <th>CEST</th>
                                                    <th>CFOP</th>
                                                    <th>GTIN</th>
                                                    <th>CST</th>
                                                    <th>Qtd</th>
                                                    <th>Vol</th>
                                                    <th>Compra</th>
                                                    <th>Diluição</th>
                                                    <th>ICMS</th>
                                                    <th>Val. ICMS</th>
                                                    <th>IPI</th>
                                                    <th>Val. IPI</th>
                                                    <th>Comissão</th>
                                                    <th>Taxa Adm</th>
                                                    <th>Embalagem</th>
                                                    <th>Despesas</th>
                                                    <th>Frete</th>
                                                    <th>Custo Total</th>
                                                    <th>Lucro (%)</th>
                                                    <th>Lucro</th>
                                                    <th>Venda</th>
                                                    <th>S/IPI</th>
                                                    <th>Total</th>
                                                    <th>Observação</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-products-view">

                                            </tbody>
                                        </table>

                                </div>
                            </div>
                            <div class="text-xs-right mt-2">
                                <button type="submit" class="btn btn-info rounded-pill px-4">Proximo</button>
                                <a href="javascript:void(0)" onclick="previousTab();">
                                    <button type="button" class="btn btn-secondary rounded-pill px-4">
                                        Voltar
                                    </button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
  <!-- Column -->
</div>

<!-- Modal adicionar cheques -->
<div id="modal-delete-product" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-id_quotation_product">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Produto
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um produto, todos os dados atrelados a ele serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteProduct()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal adicionar cheques -->
<div id="modal-check" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Dados de pagamento via cheque
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-store-check">
                @csrf
                <div class="modal-body" id="div-modal-check">
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="storeCheck()" class="btn btn-info font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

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
        $("#form-quotation input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();

            if($type == 0)
                createQuotation();
            else if($type == 1)
                createServiceSale();
            else if($type == 2)
                createSingleSale();
            
          }
        });
    })(window, document, jQuery);

    
    $("#has_seller").on('change', function(){
        
        if($("#has_seller").is(':checked')){
            $("#id_seller").prop('required', false)
            $("#id_seller").attr('disabled', true)
        }
        else{
            $("#id_seller").attr('disabled', false)
            $("#id_seller").prop('required', true)
        }
    });

    $(function(){
        $type = {{$type}}
        $(".select2").select2();
        tab = 1;

        $(".calculateTotal").on('keyup', function(){
            calculateTotalProduct();
        })

        var $code = "NQCV-"+generateCode();
        $("#quotation_code").val($code);
        $("#quotation_code_ex").val($code);

        $('#quotation_validation_date').on('change', function(){
            var agora = new Date();
            var escolhida = new Date(this.value);
            
            if (escolhida < agora){
                this.value = [agora.getFullYear(),
                agora.getMonth() + 1,
                agora.getDate()].map(v => v < 10 ? '0' + v : v).join('-');
            }
        });

        $("#id_seller").select2({
            placeholder: 'Escolha um vendedor',
            ajax: {
            url: '{{route("users.getSellers")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function(obj) {
                        return { id: obj.id, text: obj.name };
                    })
                };
            },
            cache: true
            }
        });

        $("#id_shipping").select2({
            placeholder: 'Escolha uma transportadora',
            ajax: {
            url: '{{route("shippings.getShippings")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function(obj) {
                        return { id: obj.id, text: obj.name };
                    })
                };
            },
            cache: true
            }
        });

        $("#id_shipping").on('change', function(){
            $.ajax({
                url : "/shippings/"+$(this).val()+"/show",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                $("#shipping_cnpj").val(data.shipping_cnpj).change();
                $("#shipping_ie").val(data.shipping_ie).change();
                $("#shipping_contact_name").val(data.shipping_contact_name).change();
                $("#shipping_contact_phone").val(data.shipping_contact_phone).change();
                $("#shipping_contact_email").val(data.shipping_contact_email).change();
                $("#shipping_address").val(data.shipping_address_street+", "+data.shipping_address_number+" - "+data.shipping_address_district+" - "+data.shipping_address_state).change();
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        })

        $("#id_client").select2({
            placeholder: 'Escolha um cliente',
            ajax: {
            url: '{{route("clients.getClients")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function(obj) {
                        return { id: obj.id, text: obj.name };
                    })
                };
            },
            cache: true
            }
        });

        $("#id_client").on('change', function(){
            $.ajax({
                url : "/clients/"+$(this).val()+"/show",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                $("#client_cnpj").val(data.client_cnpj).change();
                $("#client_ie").val(data.client_ie).change();
                $("#client_contact_name").val(data.client_contact_name).change();
                $("#client_contact_phone").val(data.client_contact_phone).change();
                $("#client_contact_email").val(data.client_contact_email).change();
                $("#client_address").val(data.client_address_street+", "+data.client_address_number+" - "+data.client_address_district+" - "+data.client_address_state).change();
                $("#client_state").val(data.client_address_state);
                
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        })

        // $("#quotation_payment_method").on('change', function(){
        //     var $select = this;

        //     if($($select).val() == 6){
        //         var terms = $("#quotation_payment_terms").val();
        //         terms = terms.split('/');
        //         generateCheque(terms.length)
        //     }
        // });

        $("#id_product").select2({
            placeholder: 'Escolha um produto',
            ajax: {
                url: '/products/getProductsToSelling/',
                type: 'get',
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function(obj) {
                            return { id: obj.id, text: obj.name };
                        })
                    };
                },
                cache: true
            }
        });

        $("#id_product").on('change', function(){
            var input = this;

            // pegar os dados do produto.
            $.ajax({
                url : "/products/"+$(input).val()+"/show",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                $("#quotation_product_cest").val(data.product_cest);
                $("#quotation_product_cst").val(data.product_cst);
                $("#quotation_product_cfop").val(data.product_cfop);
                $("#quotation_product_ipi").val(data.product_ipi);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });

            // pegar a taxa icms do produto.
            var state = $("#client_state").val();
            $.ajax({
                url : "/products/"+$(input).val()+"/getStateTax/"+state,
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                console.log(data);
                $("#quotation_product_icms").val(data.product_tax_value);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });

            // trazer os lotes que possuem esse produto.
            $("#id_product_batch").select2({
                placeholder: 'Escolha um lote',
                ajax: {
                    url: '/product_batches/getProductBatchesToSelling/'+$(input).val(),
                    type: 'get',
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {
                        return {
                            results: $.map(data, function(obj) {
                                return { id: obj.id, text: obj.name };
                            })
                        };
                    },
                    cache: true
                }
            });
        });

        $("#id_product_batch").on('change', function(){
            var input = this;
            
            // pegar os dados do lote.
            $.ajax({
                url : "/product_batches/"+$(input).val()+"/getProductionValue",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                $("#quotation_product_purchase_price").val(data.production_value);

            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        });

        // if($type == 1){
        $("#id_service").select2({
            placeholder: 'Escolha um serviço',
            ajax: {
                url: '/services/getServices/',
                type: 'get',
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function(obj) {
                            return { id: obj.id, text: obj.name };
                        })
                    };
                },
                cache: true
            }
        });

        $("#id_service").on('change', function(){
            var input = this;

            // pegar os dados do serviço.
            $.ajax({
                url : "/services/"+$(input).val()+"/show",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                $("#service_taxes").val(data['service_taxes']).change()
                $("#service_inss").val(data['service_inss']).change()
                $("#service_total_price").val(0).change()
                $("#service_profit").val(0).change()
                $("#service_percentage").val(data['service_percentage']).change()

            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });

            var html = "";
            // pegar os produtos do serviço.
            $.ajax({
                url : "/services/"+$(input).val()+"/getProducts",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                $("#div-service-products").html("");

                $.each(data, function(index, value){
                    html = 
                        '<hr>'
                        +'<div class="col-md-12" id="div-product_serivce-'+index+'">'
                            +'<div class="row">'
                                +'<input type="hidden" name="id_service_expense[]" value="'+value['id_service_expense']+'">';

                                if(value['id_product'] != null){
                                    html+=
                                    '<div class="col-md-3 mb-3 form-group">'
                                        +'<label>Produto</label>'
                                        +'<input type="text" readonly class="form-control" value="'+value['product_name']+'">'
                                        +'<input type="hidden" value="'+value['id_product']+'" readonly name="id_product[]">'
                                    +'</div>'
                                    +'<div class="col-md-3 mb-3 form-group">'
                                        +'<label>Lote</label>'
                                        +'<select class="form-control" data-id="'+index+'" id="sale_service_expense_id_batch-'+index+'" name="sale_service_expense_id_batch['+index+']">'
                                        +'</select>'
                                    +'</div>'
                                    +'<div class="col-md-2 mb-3 form-group">'
                                        +'<label>Preço</label>'
                                        +'<input class="form-control service_price" readonly type="number" data-id="'+index+'" id="sale_service_expense_purchase_price-'+index+'" name="sale_service_expense_purchase_price[]" value="0">'
                                    +'</div>';
                                }
                                else{
                                    html+=
                                    '<div class="col-md-3 mb-3 form-group">'
                                        +'<label>Nome</label>'
                                        +'<input type="text" readonly class="form-control" value="'+value['service_expense_name']+'">'
                                        +'<input type="hidden" value="'+value['id_product']+'" readonly name="id_product[]">'
                                    +'</div>'
                                    +'<div class="col-md-2 mb-3 form-group">'
                                        +'<label>Preço</label>'
                                        +'<input class="form-control service_price" readonly type="number" data-id="'+index+'" id="sale_service_expense_purchase_price-'+index+'" name="sale_service_expense_purchase_price[]" value="'+value['service_expense_medium']+'">'
                                    +'</div>';
                                }
                                
                                html+=
                                '<div class="col-md-2 mb-3 form-group">'
                                    +'<label>Qtd Necessaria.</label>'
                                    +'<input class="form-control" readonly onKeyup="calcServicePrice('+index+');" type="number" data-id="'+index+'" id="sale_service_expense_quantity-'+index+'" name="sale_service_expense_quantity[]" value="'+value['service_expense_qty']+'">'
                                +'</div>'
                                +'<div class="col-md-2 mb-3 form-group">'
                                    +'<label>Frete</label>'
                                    +'<input class="form-control" onKeyup="calcServicePrice('+index+');" type="number" data-id="'+index+'" id="sale_service_expense_packing_price-'+index+'" name="sale_service_expense_packing_price[]" value="0">'
                                +'</div>'
                                +'<div class="col-md-3 mb-3 form-group">'
                                    +'<label>Comissão Vendedor</label>'
                                    +'<input class="form-control" onKeyup="calcServicePrice('+index+');" type="number" data-id="'+index+'" id="sale_service_expense_seller_commission-'+index+'" name="sale_service_expense_seller_commission[]" value="0">'
                                +'</div>'
                                +'<div class="col-md-3 mb-3 form-group">'
                                    +'<label>Taxa Administrativa (%)</label>'
                                    +'<input class="form-control" onKeyup="calcServicePrice('+index+');" type="number" data-id="'+index+'" id="sale_service_expense_admin_tax-'+index+'" name="sale_service_expense_admin_tax[]" value="0">'
                                +'</div>'
                                +'<div class="col-md-3 mb-3 form-group">'
                                    +'<label>Despesas Extras</label>'
                                    +'<input class="form-control" onKeyup="calcServicePrice('+index+');" type="number" data-id="'+index+'" id="sale_service_expense_expenses-'+index+'" name="sale_service_expense_expenses[]" value="0">'
                                +'</div>'
                                +'<div class="col-md-3 mb-3 form-group">'
                                    +'<label>Custo Total</label>'
                                    +'<input class="form-control" type="text" disabled data-id="'+index+'" id="sale_service_expense_total_price_view-'+index+'" value="">'
                                    +'<input class="form-control" type="hidden" data-id="'+index+'" id="sale_service_expense_total_price-'+index+'" name="sale_service_expense_total_price[]" value="0">'
                                +'</div>'
                            +'</div>'
                        +'</div>'

                    $("#div-service-products").append(html);

                    if(value['id_product'] != null){
                        $('#sale_service_expense_id_batch-'+index).select2({
                            placeholder: 'Escolha um lote',
                            ajax: {
                                url: '/product_batches/getProductBatchesToSelling/'+value['id_product'],
                                type: 'get',
                                dataType: 'json',
                                delay: 250,
                                processResults: function (data) {
                                    return {
                                        results: $.map(data, function(obj) {
                                            return { id: obj.id, text: obj.name };
                                        })
                                    };
                                },
                                cache: true
                            }
                        });

                        $('#sale_service_expense_id_batch-'+index).on('change', function(){
                            var input = this;
                            
                            // pegar os dados do lote.
                            $.ajax({
                                url : "/product_batches/"+$(input).val()+"/getProductionValue",
                                type : 'get',
                                beforeSend : function(){
                                    // chamar loading.
                                }
                            })
                            .done(function(data){
                                // chamar função de acerto.
                                $('#sale_service_expense_purchase_price-'+index).val(data.production_value);

                            })
                            .fail(function(jqXHR, textStatus, msg){
                                // chamar função de erro
                                errormsg();
                            });
                        });
                    }
                });
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        })
        // }
    });

    function calcServicePrice(index){
        var price = parseFloat(($("#sale_service_expense_purchase_price-"+index).val() == '' ? 0 : $("#sale_service_expense_purchase_price-"+index).val()));
        var quantity = parseFloat(($("#sale_service_expense_quantity-"+index).val() == '' ? 0 : $("#sale_service_expense_quantity-"+index).val()));
        var shipping = parseFloat(($("#sale_service_expense_packing_price-"+index).val() == '' ? 0 : $("#sale_service_expense_packing_price-"+index).val()));
        var comission = parseFloat(($("#sale_service_expense_seller_commission-"+index).val() == '' ? 0 : $("#sale_service_expense_seller_commission-"+index).val()));
        var tax = parseFloat(($("#sale_service_expense_admin_tax-"+index).val() == '' ? 0 : $("#sale_service_expense_admin_tax-"+index).val()));
        var expenses = parseFloat(($("#sale_service_expense_expenses-"+index).val() == '' ? 0 : $("#sale_service_expense_expenses-"+index).val()));

        service_price = price * quantity;
        var total_price = service_price;
        total_price += service_price * (tax / 100);
        total_price += service_price * (comission / 100);
        total_price += expenses + shipping;
        var price_formated = total_price.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});

        $("#sale_service_expense_total_price_view-"+index).val(price_formated);
        $("#sale_service_expense_total_price-"+index).val(total_price);
        calcTotalService();
    }

    function calcTotalService(){
        total = 0;

        $.each($(".service_price"), function(index, input){
            var $id = $(input).data('id');
            total += parseFloat($("#sale_service_expense_total_price-"+$id).val());
        });

        var percentage = $("#service_percentage").val();
        var profit = total * (percentage / 100);
        var selling = profit + total;

        var formated_total = total.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
        var formated_profit = profit.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
        var formated_selling = selling.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});

        $("#service_total_price").val(formated_total);
        $("#service_profit").val(formated_profit);
        $("#selling_price").val(formated_selling);
    }

    function generateCheque(quantity){
        $("#modal-check").modal("show");

        var html = "";
        for(i = 0; i < quantity; i++){
            html += "<div class='row mb-2'>"
                        +"<h5>Chceque #"+(i+1)+"</h5>"
                        +"<div class='col-md-4 form-group'>"
                            +"<label>Numero</label>"
                            +"<input type='text' class='form-control' name='check[]' placeholder='Insira o numero do cheque'>"
                        +"</div>"
                        +"<div class='col-md-4 form-group'>"
                            +"<label>Valor</label>"
                            +"<input type='number' class='form-control' name='check_value[]' placeholder='Insira o valor do cheque'>"
                        +"</div>"
                        +"<div class='col-md-4 form-group'>"
                            +"<label>Data estimada</label>"
                            +"<input type='date' class='form-control' name='check_date[]' placeholder='Insira a data do cheque'>"
                        +"</div>"
                    +"</div>"
        }
        
        $("#div-modal-check").html(html);
    }

    function calculateTotalProduct(){
        var v_compra = parseFloat($("#quotation_product_purchase_price").val() == '' ? 0 : $("#quotation_product_purchase_price").val()),
        diluicao = parseFloat($("#quotation_product_dilution").val() == '' ? 0 : $("#quotation_product_dilution").val()),
        comissao = parseFloat($("#quotation_product_seller_commission").val() == '' ? 0 : $("#quotation_product_seller_commission").val()),
        adm = parseFloat($("#quotation_product_admin_tax").val() == '' ? 0 : $("#quotation_product_admin_tax").val()),
        embalagem = parseFloat($("#quotation_product_packing_price").val() == '' ? 0 : $("#quotation_product_packing_price").val()),
        extra = parseFloat($("#quotation_product_expenses").val() == '' ? 0 : $("#quotation_product_expenses").val()),
        frete = parseFloat($("#quotation_product_shipping_price").val() == '' ? 0 : $("#quotation_product_shipping_price").val()),
        v_venda = parseFloat($("#quotation_product_sale_price").val() == '' ? 0 : $("#quotation_product_sale_price").val()),
        icms = parseFloat($("#quotation_product_icms").val() == '' ? 0 : $("#quotation_product_icms").val()),
        ipi = parseFloat($("#quotation_product_ipi").val() == '' ? 0 : $("#quotation_product_ipi").val()),
        sipi = 0;

        var custo = 0;
        icms = parseFloat(v_venda - (v_venda / (1 + (icms / 100))));
        sipi = parseFloat(v_venda / (1 + (ipi / 100)));
        ipi = parseFloat(v_venda - sipi);
        diluicao = parseFloat(v_compra * (diluicao / 100));

        if(comissao != 0)
            comissao = parseFloat(v_venda - (v_venda / (1 + (comissao / 100))));

        var comissao_2 = parseFloat(v_venda - (v_venda / (1 + (2.5 / 100))));
        adm = parseFloat(v_venda - (v_venda / (1 + (adm / 100))));
        custo = parseFloat(embalagem + extra + frete - diluicao + comissao + comissao_2 + adm + v_compra + ipi + icms);

        var lucro = v_venda - custo;
        var p_lucro = (lucro / v_venda) * 100;

        $("#quotation_product_total_price_view").val(custo);
        $("#quotation_product_total_price").val(custo);

        $("#quotation_product_val_icms").val(icms);
        $("#quotation_product_val_ipi").val(ipi);

        $("#quotation_product_val_icms_view").val(icms);
        $("#quotation_product_val_ipi_view").val(ipi);

        $("#quotation_product_profit_percentage_view").val(p_lucro.toFixed(2));
        $("#quotation_product_profit_percentage").val(p_lucro.toFixed(2));

        $("#quotation_product_profit_view").val(lucro);
        $("#quotation_product_profit").val(lucro);

        $("#sipi").val(sipi);
    }

    function storeCheck(){
        var $id = $("#id_quotation").val();
        var $url = "";

        if($type == 0)
            $url = "/quotations/"+$id+"/storeCheck";
        else
            $url = "/sales/"+$id+"/storeCheck";

        $.ajax({
            url : "/quotations/"+$id+"/storeCheck",
            type : 'post',
            data : $("#form-store-check").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            successmsg("Salvo com sucesso!!!");
            $("#modal-check").modal("hide");
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function addProduct(){
        var $id = $("#id_quotation").val();
        $.ajax({
            url : "/quotations/"+$id+"/addProduct",
            type : 'post',
            data : $("#form-quotation").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            successmsg("Salvo com sucesso!!!");
            // adicionar o produto na table.
            addProductTable(data);
            
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function addProductTable(data){
        var html = "";
        var html_view = "";

        $.each(data, function(index, value){
            html += '<tr id="tr-'+value['id_quotation_product']+'">'
                    +'<td>'+value['products']['product_sku']+'-'+value['products']['product_name']+'</td>'
                    +'<td>'+(value['batchs'] ? value['batchs']['product_batch_name'] : 'Produzir')+'</td>'
                    +'<td>'+value['quotation_product_order_number']+'</td>'
                    +'<td>'+value['quotation_product_number']+'</td>'
                    +'<td>'+value['quotation_product_cest']+'</td>'
                    +'<td>'+value['quotation_product_cfop']+'</td>'
                    +'<td>'+value['quotation_product_gtin']+'</td>'
                    +'<td>'+value['quotation_product_cst']+'</td>'
                    +'<td>'+value['quotation_product_quantity']+'</td>'
                    +'<td>'+value['quotation_product_volume']+'</td>'
                    +'<td>'+value['quotation_product_purchase_price']+'</td>'
                    +'<td>'+value['quotation_product_dilution']+'</td>'
                    +'<td>'+value['quotation_product_icms']+'</td>'
                    +'<td>'+value['quotation_product_val_icms']+'</td>'
                    +'<td>'+value['quotation_product_ipi']+'</td>'
                    +'<td>'+value['quotation_product_val_ipi']+'</td>'
                    +'<td>'+value['quotation_product_seller_commission']+'</td>'
                    +'<td>'+value['quotation_product_admin_tax']+'</td>'
                    +'<td>'+value['quotation_product_packing_price']+'</td>'
                    +'<td>'+value['quotation_product_expenses']+'</td>'
                    +'<td>'+value['quotation_product_shipping_price']+'</td>'
                    +'<td>'+value['quotation_product_total_price']+'</td>'
                    +'<td>'+value['quotation_product_profit_percentage']+'%</td>'
                    +'<td>'+value['quotation_product_profit']+'</td>'
                    +'<td>'+value['quotation_product_sale_price']+'</td>'
                    +'<td>'+(value['quotation_product_sale_price'] - value['quotation_product_val_ipi']) +'</td>'
                    +'<td>'+(value['quotation_product_sale_price'] * value['quotation_product_quantity'])+'</td>'
                    +'<td>'+value['quotation_product_observation']+'</td>'
                    +'<td>'
                        +'<div class="action-btn" style="float: right; font-size: 22px;">'
                            +'<a href="javascript:void(0);" onclick="editProduct('+value['id_quotation_product']+')" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                            +'</a>'
                            +'<a href="javascript:void(0);" onclick="openModalDeleteProduct('+value['id_quotation_product']+')" class="text-danger delete ">'
                                +'<i class="mdi mdi-delete"></i>'
                            +'</a>'
                        +'</div>'
                    +'</td>'
                +'</tr>';

            html_view += '<tr id="tr-'+value['id_quotation_product']+'">'
                            +'<td>'+value['products']['product_sku']+'-'+value['products']['product_name']+'</td>'
                            +'<td>'+(value['batchs'] ? value['batchs']['product_batch_name'] : 'Produzir')+'</td>'
                            +'<td>'+value['quotation_product_order_number']+'</td>'
                            +'<td>'+value['quotation_product_number']+'</td>'
                            +'<td>'+value['quotation_product_cest']+'</td>'
                            +'<td>'+value['quotation_product_cfop']+'</td>'
                            +'<td>'+value['quotation_product_gtin']+'</td>'
                            +'<td>'+value['quotation_product_cst']+'</td>'
                            +'<td>'+value['quotation_product_quantity']+'</td>'
                            +'<td>'+value['quotation_product_volume']+'</td>'
                            +'<td>'+value['quotation_product_purchase_price']+'</td>'
                            +'<td>'+value['quotation_product_dilution']+'</td>'
                            +'<td>'+value['quotation_product_icms']+'</td>'
                            +'<td>'+value['quotation_product_val_icms']+'</td>'
                            +'<td>'+value['quotation_product_ipi']+'</td>'
                            +'<td>'+value['quotation_product_val_ipi']+'</td>'
                            +'<td>'+value['quotation_product_seller_commission']+'</td>'
                            +'<td>'+value['quotation_product_admin_tax']+'</td>'
                            +'<td>'+value['quotation_product_packing_price']+'</td>'
                            +'<td>'+value['quotation_product_expenses']+'</td>'
                            +'<td>'+value['quotation_product_shipping_price']+'</td>'
                            +'<td>'+value['quotation_product_total_price']+'</td>'
                            +'<td>'+value['quotation_product_profit_percentage']+'%</td>'
                            +'<td>'+value['quotation_product_profit']+'</td>'
                            +'<td>'+value['quotation_product_sale_price']+'</td>'
                            +'<td>'+(value['quotation_product_sale_price'] - value['quotation_product_val_ipi']) +'</td>'
                            +'<td>'+(value['quotation_product_sale_price'] * value['quotation_product_quantity'])+'</td>'
                            +'<td>'+value['quotation_product_observation']+'</td>'
                        +'</tr>';
        });

        $("#id_product").html("")
        $("#id_product_batch").html("")
        $("#quotation_product_cest").val("")
        $("#quotation_product_cfop").val("")
        $("#quotation_product_gtin").val("");
        $("#quotation_product_cst").val("")
        $("#quotation_product_quantity").val("")
        $("#quotation_product_purchase_price").val("")
        $("#quotation_product_dilution").val("")
        $("#quotation_product_icms").val("");
        $("#quotation_product_val_icms").val("");
        $("#quotation_product_val_icm_views").val("");
        $("#quotation_product_ipi").val("");
        $("#quotation_product_val_ipi_view").val("");
        $("#quotation_product_seller_commission").val("")
        $("#quotation_product_admin_tax").val("")
        $("#quotation_product_packing_price").val("")
        $("#quotation_product_expenses").val("")
        $("#quotation_product_shipping_price").val("")
        $("#quotation_product_total_price").val("")
        $("#quotation_product_total_price_view").val("")
        $("#quotation_product_profit_percentage").val("")
        $("#quotation_product_profit_percentage_view").val("")
        $("#quotation_product_profit").val("")
        $("#quotation_product_profit_view").val("")
        $("#quotation_product_sale_price").val("").change();
        $("#quotation_product_order_number").val("").change();
        $("#quotation_product_number").val("").change();
        $("#quotation_product_volume").val("").change();
        $("#quotation_product_observation").val("").change();
        $("#sipi").val("").change();

        $("#table-products").html(html);
        $("#table-products-view").html(html_view);

        $(".products").val("").change();
        $("#id_product").val(null).change();
        $("#id_product_batch").val(null).change();
    }

    function editProduct($id){
        // pegar os dados do lote.
        $.ajax({
            url : "/quotations/"+$id+"/editProduct",
            type : 'get',
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            $("#tr-"+$id).remove();
            // chamar função de acerto.
            $("#id_quotation_product").val(data.id_quotation_product);
            $("#id_product").html("<option value='"+data.products.id_product+"' selected>"+data.products.product_name+"</option>")

            if(data.batchs){
                $("#id_product_batch").html("<option value='"+data.batchs.id_product_batch+"' selected>"+data.batchs.product_batch_name+"</option>")
            }
            else{
                $("#id_product_batch").html("<option value='produzir' selected>Produzir</option>")
            }

            $("#quotation_product_cest").val(data.quotation_product_cest)
            $("#quotation_product_cfop").val(data.quotation_product_cfop)
            $("#quotation_product_gtin").val(data.quotation_product_gtin)
            $("#quotation_product_cst").val(data.quotation_product_cst)
            $("#quotation_product_quantity").val(data.quotation_product_quantity)
            $("#quotation_product_purchase_price").val(data.quotation_product_purchase_price)
            $("#quotation_product_dilution").val(data.quotation_product_dilution)
            $("#quotation_product_icms").val(data.quotation_product_icms);
            $("#quotation_product_ipi").val(data.quotation_product_ipi);
            $("#quotation_product_seller_commission").val(data.quotation_product_seller_commission)
            $("#quotation_product_admin_tax").val(data.quotation_product_admin_tax)
            $("#quotation_product_packing_price").val(data.quotation_product_packing_price)
            $("#quotation_product_expenses").val(data.quotation_product_expenses)
            $("#quotation_product_shipping_price").val(data.quotation_product_shipping_price)
            $("#quotation_product_total_price").val(data.quotation_product_total_price)
            $("#quotation_product_total_price_view").val(data.quotation_product_total_price)
            $("#quotation_product_profit_percentage").val(data.quotation_product_profit_percentage)
            $("#quotation_product_profit_percentage_view").val(data.quotation_product_profit_percentage)
            $("#quotation_product_profit").val(data.quotation_product_profit)
            $("#quotation_product_profit_view").val(data.quotation_product_profit)
            $("#quotation_product_val_icms").val(data.quotation_product_val_icms);
            $("#quotation_product_val_ipi").val(data.quotation_product_val_ipi);
            $("#quotation_product_val_icms_view").val(data.quotation_product_val_icms);
            $("#quotation_product_val_ipi_view").val(data.quotation_product_val_ipi);
            $("#quotation_product_order_number").val(data.quotation_product_order_number).change();
            $("#quotation_product_number").val(data.quotation_product_number).change();
            $("#quotation_product_volume").val(data.quotation_product_volume).change();
            $("#quotation_product_observation").val(data.quotation_product_observation).change();
            $("#sipi").val(data.quotation_product_sale_price - data.quotation_product_val_ipi).change();

            $("#quotation_product_sale_price").val(data.quotation_product_sale_price).change();

            $("#btn-add-product").hide();
            $("#btn-update-product").show();

        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function updateProduct(){
        var $id = $("#id_quotation_product").val();

        $.ajax({
            url : "/quotations/"+$id+"/updateProduct",
            type : 'post',
            data : $("#form-quotation").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            $("#btn-add-product").show();
            $("#btn-update-product").hide();
            successmsg("Atualizado com sucesso!!!");
            // adicionar o produto na table.
            addProductTable(data);

        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function openModalDeleteProduct($id){
        $("#modal-id_quotation_product").val($id).change();
        $("#modal-delete-product").modal('show');
    }

    function deleteProduct(){
        var $id = $("#modal-id_quotation_product").val();

        $.ajax({
            url : "/quotations/"+$id+"/deleteProduct",
            type : 'delete',
            data : $("#form-quotation").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            successmsg("Deletado com sucesso!!!");
            $("#modal-delete-product").modal('hide');
            // adicionar o produto na table.
            addProductTable(data);
            
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function nextTab(){
        if(tab == 6){
            window.location.replace("{{route('quotations.index')}}")
            return true;
        }

        $("#tab-"+tab).removeClass("show").removeClass("active");
        $("#menu-"+tab).removeClass('active');
        tab++;

        if(tab == 6){
            $("#quotation_code_ex_view").val($("#quotation_code_ex").val());
            $("#quotation_date_view").val($("#quotation_date").val());
            $("#quotation_validation_date_view").val($("#quotation_validation_date").val());
            $("#id_seller_view").val($("#id_seller option:selected").text());
            $("#quotation_financial_regime_view").val($("#quotation_financial_regime").val());
            $("#id_client_view").val($("#id_client option:selected").text());
            $("#client_contact_name_view").val($("#client_contact_name").val());
            $("#client_contact_phone_view").val($("#client_contact_phone").val());
            $("#client_contact_email_view").val($("#client_contact_email").val());
            $("#client_address_view").val($("#client_address").val());
            $("#quotation_delivery_method_view").val($("#quotation_delivery_method").val());
            $("#quotation_delivery_time_view").val($("#quotation_delivery_time").val());
            $("#quotation_delivery_price_view").val($("#quotation_delivery_price").val());
            $("#id_shipping_view").val($("#id_shipping option:selected").text());
            $("#quotation_payment_terms_view").val($("#quotation_payment_terms").val());
            $("#quotation_payment_method_view").val($("#quotation_payment_method").val());
            $("#quotation_payment_discount_view").val($("#quotation_payment_discount").val());
        }

        $("#tab-"+tab).addClass("show").addClass("active");
        $("#menu-"+tab).addClass('active');
    }

    function previousTab(){
        if(tab == 1){
            window.location.replace("{{route('quotations.index')}}")
            return true;
        }

        $("#tab-"+tab).removeClass("show").removeClass("active");
        $("#menu-"+tab).removeClass('active');
        tab--;
        $("#tab-"+tab).addClass("show").addClass("active");
        $("#menu-"+tab).addClass('active');
    }

    function generateCode(final = null){
        var now = new Date($.now());
        var md5 = $.md5(now);
        
        if(final)
            return md5.substring(final-8, final).toUpperCase()

        return md5.substring(10,18).toUpperCase()
    }

    function createQuotation(){
        $.ajax({
            url : "{{route('quotations.store')}}",
            type : 'post',
            data : $("#form-quotation").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            $("#id_quotation").val(data);
            nextTab();
            successmsg("Salvo com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function createServiceSale(){
        console.log("teste");
        $.ajax({
            url : "{{route('sales.storeService')}}",
            type : 'post',
            data : $("#form-quotation").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            $("#id_quotation").val(data);
            nextTab();
            successmsg("Salvo com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function createSingleSale(){
        $.ajax({
            url : "{{route('sales.storeSingle')}}",
            type : 'post',
            data : $("#form-quotation").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            // chamar função de acerto.
            $("#id_quotation").val(data);
            nextTab();
            successmsg("Salvo com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }
    </script>
@endpush
