@extends('layouts.layout')
@push('css')
<style>
    .custom-card{
        border: 1px solid #c1c1c1;
        border-radius: 7px;
        padding: 10px 15px;
    }
</style>
@endpush
@section('content')
<div class="row">
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Emitir Nota Fiscal Eletrônica</h4>
        </div>
        <div class="d-flex no-block align-items-center mb-4">
          <h5 class="card-title">Cabeçalho da nota</h5>
        </div>
        {{-- Cabeçalho da nota --}}
        <div class="row">
          <form autocomplete="off" class="mt-4" novalidate id="form-generate_nf"> @csrf <div class="mb-3 row">
              <div class="col-md-2 form-group">
                <label>ID NFe: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" value="NQNF-{{substr(strtoupper(md5(date('d/m/Y h:i:s'))),0,5)}}" type="text" name="id" id="id" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-4 mb-2">
                <label>natureza da operação: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="naturezaOperacao" id="naturezaOperacao" required required data-validation-required-message="Esse campo é obrigatório" >
                    <option value="Compra para Comercializacao" selected>Compra para Comercialização</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>tipo da operação: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="tipoOperacao" id="tipoOperacao">
                    <option selected value="Entrada">Entrada</option>
                  </select>
                  <br />
                  {{-- <input autocomplete="off" type="text" name="" id="" class="form-control " required data-validation-required-message="Esse campo é obrigatório"
                        /> --}}
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Finalidade: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="finalidade" id="finalidade">
                    <option value="Normal" selected>Normal</option>
                  </select>
                  <input autocomplete="off" type="hidden"  value="0" name="condicaoPagamento" id="condicaoPagamento" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                  <br />
                </div>
              </div>
              {{-- <div class="col-md-3 mb-2">
                <label>Condição de pagamento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                </div>
              </div> --}}
              <div class="col-md-3 mb-2">
                <label>Método de pagamento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="formasTipo" id="formasTipo">
                    <option selected>Selecione o método</option>
                    <option value="Dinheiro" selected >Dinheiro</option>
                    <option value="BoletoBancario">Boleto</option>
                    <option value="Dinheiro" >PIX</option>
                    <option value="Cheque" >Cheque</option>
                  </select>
                  <input autocomplete="off" type="hidden" value="0" name="desconto" id="desconto" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                  <br />
                </div>
              </div>
               {{-- <div class="col-md-3 mb-2">
                <label>Desconto: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                </div>
              </div> --}}
              <br />
              <hr>
              <br />
              {{-- Dados do transporte da nota fiscal --}}
              <div class="d-flex no-block align-items-center">
                <h1 class="card-title">Dados do transporte</h1>
              </div>
              {{-- Check boxs  --}}
              
                <div class="col-md-3 mb-2" id="transporte1">
                  <label>Modalidade do frete: <span class="text-danger">*</span>
                  </label>
                  <div class="controls">
                    <select class="form-select" aria-label="Default select example" name="modalidade" id="modalidade">
                      <option selected>selecione o tipo</option>
                      <option value="PorContaDoEmitente" >Por conta do emitinte</option>
                      <option value="PorContaDoDestinatario" >Por conta do destinatário</option>
                    </select>
                  </div>
                </div>
              <div class="col-md-3 mb-2" id="transporte10">
                <label>Valor do Frete: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="number"  step="0.01" name="valorFrete" id="valorFrete" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                  <br />
                </div>
              </div>
              {{-- <div class="col-md-3 mb-2">
                    <label>Tipo de personalidade: 
                        <span class="text-danger">*</span>
                    </label>
                    <div class="controls">
                        <select class="form-select" aria-label="Default select example">
                            <option selected>selecione a natureza</option>
                            <option value="1">Pessoa Jurídica</option>
                            <option value="2">Pessoa Física</option>
                        </select>
                        <br />
                    </div>
                </div> --}}
              {{-- Dados transportadora --}}
              <div class="col-md-6">
            </div>
              <div class="col-md-6" id="transporte11">
                <div class="mb-3 form-group">
                    <label>Transportadora <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="id_shipping" name="id_shipping" class="form-control">
                            <option selected >Selecione a transportadora</option>
                        </select>
                    </div>
                </div>
            </div>
              <div class="col-md-3 mb-2" id="transporte2">
                <label>CNPJ: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="transportadoracpfCnpj" id="transportadoracpfCnpj" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="transporte3">
                <label>Inscrição Estadual: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="transportadorainscricaoEstadual" id="transportadorainscricaoEstadual" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="transporte4">
                <label>Nome: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="transportadoranome" id="transportadoranome" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-6 mb-2" id="transporte5">
                <label>Endereço completo: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="enderecoCompleto" id="enderecoCompleto" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-1 3 mb-2" id="transporte6">
                <label>UF: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="transportadorauf" id="transportadorauf" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-2 mb-2" id="transporte7">
                <label>Cidade: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="transportadoracidade" id="transportadoracidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="transporte8">
                <label>Placa Veículo: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="placa" id="placa" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="transporte9">
                <label>UF Veículo: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="veiculouf" id="veiculouf" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
                <br />
              </div>
              <div class="d-flex no-block align-items-center">
                <p class="card-title">Dados do endereço de entrega</p>
              </div>
              {{-- Dados endereço de entrega --}}
              {{-- Check boxs  --}}
              <div class="col-12 mt-1">
                <label class="control-label "></label>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="dadosEnderecoDaEntrega" name="dadosEnderecoDaEntrega" value="1">
                  <label class="form-check-label" for="flexSwitchCheckDefault">O mesmo do cliente?</label>
                </div>
                <br />
                <br />
              </div>
              <div class="col-md-3 mb-2" id="entrega1">
                <label>pais: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregapais" id="entregapais" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega2">
                <label>UF: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregauf" id="entregauf" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega3">
                <label>Cidade: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregacidade" id="entregacidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega4">
                <label>Logradouro: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregalogadouro" id="entregalogadouro" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega5">
                <label>Número: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entreganumero" id="entreganumero" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega6">
                <label>Complemento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregacomplemento" id="entregacomplemento" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega7">
                <label>bairro: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregabairro" id="entregabairro" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="entrega8">
                <label>CEP: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="entregacep" id="entregacep" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <br />
              <hr>
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Volume</h5>
              </div>
              <div class="col-md-3 mb-2">
                <label>Quantidade: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="quantidade" id="quantidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Espécie: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="especie" id="especie" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Marca: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="marca" id="marca" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Numeração: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="numeracao" id="numeracao" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Peso Bruto: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="pesoBruto" id="pesoBruto" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Peso Líquido: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="pesoLiquido" id="pesoLiquido" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <br />
              <hr>
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Dados do Cliente</h5>
              </div>
              <div class="col-md-6" id="transporte11">
                <div class="mb-3 form-group">
                    <label>Cliente <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="id_client" name="id_client" class="form-control">
                            <option selected >Selecione o Cliente</option>
                        </select>
                    </div>
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>CNPJ: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="clientecpfCnpj" id="clientecpfCnpj" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Inscrição Estadual: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clienteinscricaoEstadual" id="clienteinscricaoEstadual" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <label>Nome: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientenome" id="clientenome" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>E-mail: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="email" id="email" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Telefone: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="telefone" id="telefone" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Pais: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientepais" id="clientepais" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>UF: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled  name="clienteuf" id="clienteuf" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Cidade: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientecidade" id="clientecidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Logradouro: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientelogadouro" id="clientelogadouro" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Número: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientenumero" id="clientenumero" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Complemento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientecomplemento" id="clientecomplemento" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Bairro: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientebairro" id="clientebairro" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>CEP: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clientecep" id="clientecep" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <br />
              <hr>
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Informações Adicionais:</h5>
              </div>
              <div class="col-md-12 mb-2">
                <textarea autocomplete="off" rows="5" type="text" name="informacoesAdicionais" id="informacoesAdicionais" class="form-control " required data-validation-required-message="Esse campo é obrigatório"></textarea>
              </div>
              <br />
              <hr>
              {{-- Declaração Importação --}}
            <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Declarações de Importação:</h5>
            </div>

            <div class="col-md-3 mb-2">
                <label>Número: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="importation_number" id="importation_number" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Data: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="date" name="importation_date" id="importation_date" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Local do Desembargo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="importation_clearance" id="importation_clearance" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF Desembargo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="uf_clearance" id="uf_clearance" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Data Desembargo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="date" name="date_clearance" id="date_clearance" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Via de Transporte: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="transport_route" id="transport_route" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Valor AFRMM: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="number" name="value_afrmm" id="value_afrmm" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Tipo de intermédio: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="intermed_type" id="intermed_type" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>CNPJ: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="importation_cnpj" id="importation_cnpj" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF Terceiro: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="uf_third" id="uf_third" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Código Exportador: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="export_code" id="export_code" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>
            <hr>
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Produtos</h5>
              </div>
              <div class="col-md-12 mb-2">
                <table class="table table-striped table-bordered no-wrap" id="tabelaProdutos">
                  <thead>
                    <tr>
                      <th>Código</th>
                      <th>Descrição</th>
                      <th>NCM/SH</th>
                      <th>CST</th>
                      <th>CFOP</th>
                      <th>UN</th>
                      <th>Quantidade</th>
                      <th>Valor Unitário</th>
                      <th>Valor Total</th>
                      <th>
                        <button type="button" class="btn btn-light-primary text-primary  btn-lg px-4 fs-4 font-weight-medium" data-bs-toggle="modal" data-bs-target="#primary-header-modal">
                          <i class="mdi mdi-plus"></i>
                        </button>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="table-body">
                   
                  </tbody>
                </table>
              </div>
              <br />
              <hr>
              {{-- Check boxs  --}}
              <div class="col-12">
                <label class="control-label "></label>
                <div class="form-check form-switch">
                  <input class="form-check-input" onclick="showElement('#check_person')" type="checkbox" id="enviaNF" name="enviaNF" value="1">
                  <label class="form-check-label" for="flexSwitchCheckDefault">Enviar NF para cliente?</label>
                </div>
                <label class="control-label "></label>
              </div>
            </div>
          </form>
        </div>
        <div class="text-xs-right">
            <button type="button" onclick="emitirNF()" class="btn btn-info rounded-pill px-4">
              Emitir Espelho
            </button>
            <button type="button" onclick="$('#confirmaNfModal').modal('show')" class="btn btn-warning rounded-pill px-4">Forçar Emissão</button>
            <a href="{{route('invoices.index')}}">
              <button type="button" class="btn btn-danger rounded-pill px-4">
                Cancelar
              </button>
            </a>
          </div>
      </div>
    </div>


{{-- Modal Botão MAIS + --}}

<div id="primary-header-modal" class="modal fade"  aria-labelledby="primary-header-modalLabel"  aria-modal="true" role="dialog">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header modal-colored-header bg-primary text-white">
        <h4 class="modal-title" id="primary-header-modalLabel">Adicionar Produto </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- body do modal --}}
      <div class="modal-body">

        {{-- <h5 class="mt-0">Dados do produto</h5> --}}
        <div class="mb-3 row">
          


        <div class="col-md-2 mb-2">
          <label>Código: <span class="text-danger">*</span></label>
          <div class="controls">
              <input autocomplete="off" disabled type="number" name="produtocodigo" id="produtocodigo" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
          </div>
        </div> 
            <div class="col-md-4">
                <div class="mb-3 form-group">
                    <label>Produto <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="id_product" name="id_product" class="form-control">
                            <option selected>Selecionar</option>
                        </select>
                    </div>
                </div>
            </div>

        <div class="col-md-6 mb-2" style="display:none">
            <label>Descrição: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtodescricao" id="produtodescricao" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>UN: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled  name="produtounidadeMedida" id="produtounidadeMedida" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>Qtd: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" onchange="calculate()" type="number" step="0.000001" name="produtoquantidade" id="produtoquantidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>Val UN: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" onchange="calculate()" type="number" step="0.000001" name="produtovalorUnitario" id="produtovalorUnitario" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>Val s/IPI: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="number" step="0.000001" name="val_s_ipi" id="val_s_ipi" class="form-control"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>Despesas Extras: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" onchange="calculate()" type="number" step="0.000001" name="product_expenses" id="product_expenses" class="form-control"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>Total Produtos: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="number" disabled step="0.01" name="produtovalortotal" id="produtovalortotal" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2" style="display:none">
            <label>SKU: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtosku" id="produtosku" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>CFOP: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtocfop" id="produtocfop" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>CST: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtocst" id="produtocst" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>NCM / SH: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtoncm" id="produtoncm" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>CEST: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtocest" id="produtocest" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        {{-- <div class="col-md-3 mb-2">
            <label>Frete: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" disabled name="produtofrete" id="produtofrete" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div> --}}

        <div class="col-md-3 mb-2">
            <label>BC ICMS: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" disabled type="number" step="0.000001" name="produtobcicms" id="produtobcicms" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-3 mb-2">
            <label>Alic ICMS: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" onchange="calculate()" type="number" step="0.01" name="produtoicms" id="produtoicms" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        {{-- <div class="col-md-3 mb-2">
            <label>BC IPI: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="number" step="0.000001" name="produtobcipi" id="produtobcipi" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div> --}}

        <div class="col-md-3 mb-2">
            <label>ALIC IPI: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" onchange="calculate()" type="number" step="0.01" name="produtoipi" id="produtoipi" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

         <div class="col-md-3 mb-2">
            <label>Total c/ ipi: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="number" disabled step="0.01" name="produtoImp" id="produtoImp" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        {{-- Dados da importação --}}

        <div class="d-flex no-block align-items-center mt-4 mb-2">
            <h5 class="card-title">Dados da importação:</h5>
        </div>

        <div class="col-md-6 mb-2">
            <label>Código do Fabricante: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" name="product_fabrication_code" id="product_fabrication_code" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-6 mb-2">
            <label>Número DrawBack: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="text" name="product_drawback_number" id="product_drawback_number" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-md-6 mb-2">
            <label>Descontos: <span class="text-danger">*</span></label>
            <div class="controls">
                <input autocomplete="off" type="number" name="product_discounts" id="product_discounts" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
            </div>
        </div>

        <div class="col-12 mt-1">
          <label class="control-label "></label>
          <div class="form-check form-switch">
            <input class="form-check-input" onclick="calculate()" type="checkbox" id="usaipi" name="usaipi" value="1">
            <label class="form-check-label" for="flexSwitchCheckDefault">Remover IPI na BC do ICMS?</label>
          </div>
        </div>

      </div>
      </div>

      {{-- Footer do Modal --}}
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
        <button type="button" onclick="adicionaProduto()"class="btn btn-light-primary text-primary font-weight-medium">Adicionar</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>


{{-- Modal Botão MAIS + --}}

<div id="confirmaNfModal" class="modal fade"  aria-labelledby="primary-header-modalLabel"  aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header modal-colored-header bg-warning text-white">
        <h4 class="modal-title" id="primary-header-modalLabel">Validação da NF </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- body do modal --}}
      <div class="modal-body">

        {{-- <h5 class="mt-0">Dados do produto</h5> --}}
        <div class="mb-3 row">
          <p>Ao clicar em Emitir NF-e, você confirma que validou todos os campos da nota de Homologação e que está pronto para emitir a nota fiscal</p>
          <p>Caso ainda restem duvidas quanto aos dados da nota, clique em cancelar e verifique novamente os campos</p>
          <p>Essa ação não poderá ser desfeita e será necessário cancelar a nota</p>
        </div>
      </div>

      {{-- Footer do Modal --}}
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" onclick="ConfirmaNF()"class="btn btn-light-primary text-primary font-weight-medium">Emitir NF-e</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>


<!-- Modal -->
<div class="modal fade" id=""  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title" id="exampleModalLabel">Validação da NF-e</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Ao clicar em Emitir NF-e, você confirma que validou todos os campos da nota de Homologação e que está pronto para emitir a nota fiscal</p>
        <p>Caso ainda restem duvidas quanto aos dados da nota, clique em cancelar e verifique novamente os campos</p>
        <p>Essa ação não poderá ser desfeita e será necessário cancelar a nota</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary">Emitir NF-e</button>
      </div>
    </div>
  </div>
</div>

@endsection
@push('scripts')
<script src="{{url('/js/libs/jquery/dist/jquery.min.js')}}"></script>
<script src="{{url('/js/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('/js/app.min.js')}}"></script>
<script src="{{url('/js/app.init.js')}}"></script>
<script src="{{url('/js/app-style-switcher.js')}}"></script>
<script src="{{url('/js/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
<script src="{{url('/js/extra-libs/sparkline/sparkline.js')}}"></script>
<script src="{{url('/js/waves.js')}}"></script>
<script src="{{url('/js/sidebarmenu.js')}}"></script>
<script src="{{url('/js/feather.min.js')}}"></script>
<script src="{{url('/js/custom.min.js')}}"></script>
<script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
<!-- Datatables -->
<script src="{{url('/js/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="{{url('/js/pages/datatable/datatable-advanced.init.js')}}"></script>
<!-- Toast mensages -->
<script src="{{url('/js/extra-libs/toastr/dist/build/toastr.min.js')}}"></script>
<script src="{{url('/js/extra-libs/toastr/toastr-init.js')}}"></script>
<script src="{{url('/js/notification-toast.js')}}"></script>
<script src="{{url('/js/jquery.md5.js')}}"></script>
 <!-- mask cep -->
<script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
<script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>

<script>

!(function (window, document, $) {
        "use strict";
  })(window, document, jQuery);


$("#dadosDoTrasnporte").click(function(){
    if($("#dadosDoTrasnporte").is(':checked')){
        $('#transporte1').hide(200);
        $('#transporte2').hide(200);
        $('#transporte3').hide(200);
        $('#transporte4').hide(200);
        $('#transporte5').hide(200);
        $('#transporte6').hide(200);
        $('#transporte7').hide(200);
        $('#transporte8').hide(200);
        $('#transporte9').hide(200);
        $('#transporte10').hide(200);
        $('#transporte11').hide(200);
    }else{
        $('#transporte1').show(200);
        $('#transporte2').show(200);
        $('#transporte3').show(200);
        $('#transporte4').show(200);
        $('#transporte5').show(200);
        $('#transporte6').show(200);
        $('#transporte7').show(200);
        $('#transporte8').show(200);
        $('#transporte9').show(200);
        $('#transporte10').show(200);
        $('#transporte11').show(200);
    }
})

{{-- $("#dadosEnderecoDaEntrega").click(function(){
    if($("#dadosEnderecoDaEntrega").is(':checked')){
        $('#entrega1').hide(200);
        $('#entrega2').hide(200);
        $('#entrega3').hide(200);
        $('#entrega4').hide(200);
        $('#entrega5').hide(200);
        $('#entrega6').hide(200);
        $('#entrega7').hide(200);
        $('#entrega8').hide(200);
        $('#entrega9').hide(200);
    }else{
        $('#entrega1').show(200);
        $('#entrega2').show(200);
        $('#entrega3').show(200);
        $('#entrega4').show(200);
        $('#entrega5').show(200);
        $('#entrega6').show(200);
        $('#entrega7').show(200);
        $('#entrega8').show(200);
        $('#entrega9').show(200);
    }
}) --}}

$(function(){
        $("#id_product").select2({
            placeholder: 'Escolha um produto',
            ajax: {
                url: '/products/getProducts/',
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
            $.ajax({
                    url : "/products/"+$(this).val()+"/show",
                    type : 'get',
                })
                .done(function(data){
                    $("#produtocodigo").val(data['id_product']).change();
                    $("#produtounidadeMedida").val(data['product_unit']).change();
                    $("#produtodescricao").val(data['product_name']).change();
                    $("#produtocfop").val(data['product_cfop']).change();
                    $("#produtocst").val(data['product_cst']).change();
                    $("#produtoncm").val(data['product_ncm']).change();
                    $("#produtosku").val(data['product_sku']).change();
                    $("#produtocest").val(data['product_cest']).change();
                    $("#produtoipi").val(data['product_ipi']).change();
                })
                .fail(function(jqXHR, textStatus, msg){
                    // chamar função de erro
                    errormsg();
                });

          // pegar a taxa icms do produto.
            var state = $("#clienteuf").val();
            if(state){
              $.ajax({
                url : "/products/"+$('#id_product').val()+"/getStateTax/"+state,
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
              })
              .done(function(data){
                  // chamar função de acerto.
                  console.log(data);
                  $("#produtoicms").val(data.product_tax_value);
              })
              .fail(function(jqXHR, textStatus, msg){
                  // chamar função de erro
                  errormsg();
              });
            }
        })
        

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
                $("#transportadoracpfCnpj").val(data.shipping_cnpj).change();
                $("#transportadorainscricaoEstadual").val(data.shipping_ie).change();
                $("#transportadoranome").val(data.shipping_corporate_name).change();

                // Endereço
                $("#enderecoCompleto").val(data.shipping_address_street+", "+data.shipping_address_number+", "+data.shipping_address_district).change();
                $("#transportadorauf").val(data.shipping_address_state).change();
                $("#transportadoracidade").val(data.shipping_address_city).change();


                $("#shipping_contact_email").val(data.shipping_contact_email).change();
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
                $("#clientecpfCnpj").val(data.client_cnpj).change();
                $("#clienteinscricaoEstadual").val(data.client_ie).change();
                $("#clientenome").val(data.client_corporate_name).change();
                $("#email").val(data.client_contact_email).change();
                $("#telefone").val(data.client_contact_phone).change();
                $("#clientepais").val(data.client_address_country).change();
                $("#clientecidade").val(data.client_address_city).change();
                $("#clientelogadouro").val(data.client_address_street).change();
                $("#clientenumero").val(data.client_address_number).change();
                $("#clientebairro").val(data.client_address_district);
                $("#clientecep").val(data.client_cep);
                $("#clienteuf").val(data.client_address_state);

                if($('#dadosEnderecoDaEntrega').is(':checked')){
                  $("#entregapais").val(data.client_address_country).change();
                  $("#entregacidade").val(data.client_address_city).change();
                  $("#entregalogadouro").val(data.client_address_street).change();
                  $("#entreganumero").val(data.client_address_number).change();
                  $("#entregabairro").val(data.client_address_district);
                  $("#entregacep").val(data.client_cep);
                  $("#entregauf").val(data.client_address_state);
                }
                
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        })
    });

//dados do cliente
$('#dadosEnderecoDaEntrega').click(function(){
  if($('#dadosEnderecoDaEntrega').is(':checked')){
    $("#entregapais").val($('#clientepais').val()).change();
    $("#entregacidade").val($('#clientecidade').val()).change();
    $("#entregalogadouro").val($('#clientelogadouro').val()).change();
    $("#entreganumero").val($('#clientenumero').val()).change();
    $("#entregabairro").val($('#clientebairro').val());
    $("#entregacep").val($('#clientecep').val());
    $("#entregauf").val($('#clienteuf').val());
  }
})

//Calculos

function calculate(){
  qtd = parseFloat($('#produtoquantidade').val() ? $('#produtoquantidade').val() : 0)
  vu = parseFloat($('#produtovalorUnitario').val() ? $('#produtovalorUnitario').val() : 0)
  despesas = parseFloat($("#product_expenses").val() ? $("#product_expenses").val() : 0);
  ipi = vu*(parseFloat($('#produtoipi').val() ? $('#produtoipi').val() : 0)/100);

  // $('#produtovalorUnitario').val(vu)

  total = qtd*vu;

  if($('#usaipi').is(':checked'))
    bicms = qtd*(vu)+despesas;
  else
    bicms = qtd*(vu+ipi)+despesas;

  icms = bicms*(parseFloat($('#produtoicms').val() ? $('#produtoicms').val() : 0)/100);
  // total += icms;

  vs_ipi = vu-ipi
  
  $("#produtobcicms").val(bicms);
  $('#produtovalortotal').val((total));
  $('#produtoImp').val(total+(ipi*qtd));
  $("#val_s_ipi").val(vs_ipi);
}

// adiciona produto na variável post
const itens = [] ;

function adicionaProduto(){
  $('#primary-header-modal').modal('hide')
  row = $("#tabelaProdutos tr").length;
  row = row - 1;
  body = '<tr id="produto-'+row+'">'
         +'<td>'+$('#produtocodigo').val()+'</td>'
         +'<td>'+$('#produtosku').val()+' - '+ $('#produtodescricao').val()+'</td>'
         +'<td>'+$('#produtoncm').val()+'</td>'
         +'<td>'+$('#produtocst').val()+'</td>'
         +'<td>'+$('#produtocfop').val()+'</td>'
         +'<td>'+$('#produtounidadeMedida').val()+'</td>'
         +'<td>'+$('#produtoquantidade').val()+'</td>'
         +'<td>'+Number($('#produtovalorUnitario').val()).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})+'</td>'
         +'<td>'+Number($('#produtovalortotal').val()).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})+'</td>'
         +'<td>'
          +'<a href="javascript:void(0)" onclick="removerProdutos('+row+')" class="text-danger delete ">'
              +'<i class="mdi mdi-delete"></i>'
          +'</a>'
          +'</td>'
         +'</tr>'

  $('#table-body').append(body)

  itens[row]=
    {
      "cfop": $('#produtocfop').val(),
      "codigo": $('#produtocodigo').val(),
      "descricao": $('#produtosku').val() +" - "+ $('#produtodescricao').val(),
      "sku":  $('#produtosku').val(),
      "ncm":  $('#produtoncm').val(),
      "cest":  $('#produtocest').val(),
      "product_fabrication_code": $('#product_fabrication_code').val(),
      "product_drawback_number": $('#product_drawback_number').val(),
      "product_discounts": $('#product_discounts').val(),
      "quantidade":  Number($('#produtoquantidade').val()),
      "unidadeMedida":  $('#produtounidadeMedida').val(),
      "valorUnitario":  Number($('#produtovalorUnitario').val()),
      "DespesasExtras": Number($("#product_expenses").val()),
      "frete": 0,
      "impostos": {
        "percentualAproximadoTributos": {
         "detalhado": {
            "percentualFederal":  Number($('#produtoipi').val()),
            "percentualEstadual":  Number($('#produtoicms').val()),
            "percentualMunicipal": Number(0)
          },
          "fonte": "IBPT"
        },
        "icms": {
          "situacaoTributaria":  $('#produtocst').val().substring(1),
          "origem": Number($('#produtocst').val().substring(0,1)),
          "aliquota":  Number($('#produtoicms').val()),
          "baseCalculo":  Number($('#produtobcicms').val())
        },
        "pis": {
          "situacaoTributaria": "08"
          
        },
        "cofins": {
          "situacaoTributaria": "08"
          
        },
        "ipi": {
          "situacaoTributaria": "50",
          "porAliquota": {
            "aliquota": $('#produtoipi').val()
          }
        }
      }
    };
  
  $('#produtocodigo').val("")
  $('#produtosku').val("")
  $('#produtoncm').val("")
  $('#produtocst').val("")
  $('#produtocfop').val("")
  $('#produtounidadeMedida').val("")
  $('#produtoquantidade').val("")
  $('#produtovalorUnitario').val("")
  $("#product_expenses").val("");
  $("#val_s_ipi").val("");
  $('#produtovalortotal').val("")
  $('#produtoicms').val("")
  $('#produtobcicms').val("")
  $('#produtoipi').val("")
  $('#produtobcipi').val("")
  $('#produtocest').val("")
  $('#product_fabrication_code').val("");
  $('#product_drawback_number').val("");
  $('#product_discounts').val("");
}

function removerProdutos(row){
  $('#produto-'+row).remove()

  itens.splice(row, 1);
  console.log('#produto-'+row)
}

function emitirNF(){
  //teste Backend

  $.ajax({
    url : "/invoices/nfe/importation/Pregen",
    type : 'post',
    data : {
        '_token': "{{csrf_token()}}",
        "itens" : itens,
        "id" : $('#id').val(),
        "naturezaOperacao" : $('#naturezaOperacao').val(),
        "tipoOperacao" : $('#tipoOperacao').val(),
        "finalidade" : $('#finalidade').val(),
        "condicaoPagamento" : $('#condicaoPagamento').val(),
        "formasTipo" : $('#formasTipo').val(),
        "desconto" : $('#desconto').val(),
        "modalidade" : $('#modalidade').val(),
        "valorFrete" : $('#valorFrete').val(),
        "transportadoracpfCnpj" : $('#transportadoracpfCnpj').val(),
        "transportadorainscricaoEstadual" : $('#transportadorainscricaoEstadual').val(),
        "transportadoranome" : $('#transportadoranome').val(),
        "enderecoCompleto" : $('#enderecoCompleto').val(),
        "transportadorauf" : $('#transportadorauf').val(),
        "transportadoracidade" : $('#transportadoracidade').val(),
        "placa" : $('#placa').val(),
        "veiculouf" : $('#veiculouf').val(),
        "clientepais" : $('#clientepais').val(),
        "clienteuf" : $('#clienteuf').val(),
        "clientecidade" : $('#clientecidade').val(),
        "clientelogadouro" : $('#clientelogadouro').val(),
        "clientenumero" : $('#clientenumero').val(),
        "clientecomplemento" : $('#clientecomplemento').val(),
        "clientebairro" : $('#clientebairro').val(),
        "clientecep" : $('#clientecep').val(),
        "clientecpfCnpj" : $('#clientecpfCnpj').val(),
        "clienteinscricaoEstadual" : $('#clienteinscricaoEstadual').val(),
        "clientenome" : $('#clientenome').val(),
        "email" : $('#email').val(),
        "telefone" : $('#telefone').val(),
        "clientecep" : $('#clientecep').val(),
        "entregapais" : $('#entregapais').val(),
        "entregauf" : $('#entregauf').val(),
        "entregacidade" : $('#entregacidade').val(),
        "entregalogadouro" : $('#entregalogadouro').val(),
        "entreganumero" : $('#entreganumero').val(),
        "entregacomplemento" : $('#entregacomplemento').val(),
        "entregabairro" : $('#entregabairro').val(),
        "entregacep" : $('#entregacep').val(),
        "quantidade" : $('#quantidade').val(),
        "especie" : $('#especie').val(),
        "marca" : $('#marca').val(),
        "numeracao" : $('#numeracao').val(),
        "pesoBruto" : $('#pesoBruto').val(),
        "pesoLiquido" : $('#pesoLiquido').val(),
        "informacoesAdicionais" : $('#informacoesAdicionais').val(),
        "enviaNF" : $('#enviaNF').is(':checked'),
        "dadosEnderecoDaEntrega" : $('#dadosEnderecoDaEntrega').is(':checked'),
        "dadosDoTrasnporte" : $('#dadosDoTrasnporte').is(':checked'),
        "importation_number": $("#importation_number").val(),
        "importation_date": $("#importation_date").val(),
        "importation_clearance": $("#importation_clearance").val(),
        "uf_clearance": $("#uf_clearance").val(),
        "date_clearance": $("#date_clearance").val(),
        "transport_route": $("#transport_route").val(),
        "value_afrmm": $("#value_afrmm").val(),
        "intermed_type": $("#intermed_type").val(),
        "importation_cnpj": $("#importation_cnpj").val(),
        "uf_third": $("#uf_third").val(),
        "export_code": $("#export_code").val(),
    },
    beforeSend : function(){
        // chamar loading.
        $(".preloader").show()
    }
  })
  .done(function(data){
      // chamar função de acerto.
      Json = $.parseJSON(data)
      console.log(Json);
      if(Json.status == 'Autorizada'){
        window.open(Json.linkDanfe, '_blank');
        $('#confirmaNfModal').modal('show')
      }
      if(Json.status == 'Negada'){
        errormsg(Json.motivoStatus);
      }

      if(Json.status != 'Negada' && Json.status != 'Autorizada'){
        errormsg(Json.motivoStatus);
      }
      
      $(".preloader").hide()
  })
  .fail(function(jqXHR, textStatus, msg){
      // chamar função de erro
      $(".preloader").hide()
      console.log(jqXHR.responseJSON.message.split(':')[5])
      errormsg(jqXHR.responseJSON.message.split(':')[5]);
  });

  }

function ConfirmaNF(){
  $('#confirmaNfModal').modal('hide')
   $.ajax({
    url : "/invoices/nfe/importation/gen",
    type : 'post',
    data : {
        '_token': "{{csrf_token()}}",
        "itens" : itens,
        "id" : $('#id').val(),
        "id_client" : $('#id_client').val(),
        "id_shipping" : $('#id_shipping').val(),
        "naturezaOperacao" : $('#naturezaOperacao').val(),
        "tipoOperacao" : $('#tipoOperacao').val(),
        "finalidade" : $('#finalidade').val(),
        "condicaoPagamento" : $('#condicaoPagamento').val(),
        "formasTipo" : $('#formasTipo').val(),
        "desconto" : $('#desconto').val(),
        "modalidade" : $('#modalidade').val(),
        "valorFrete" : $('#valorFrete').val(),
        "transportadoracpfCnpj" : $('#transportadoracpfCnpj').val(),
        "transportadorainscricaoEstadual" : $('#transportadorainscricaoEstadual').val(),
        "transportadoranome" : $('#transportadoranome').val(),
        "enderecoCompleto" : $('#enderecoCompleto').val(),
        "transportadorauf" : $('#transportadorauf').val(),
        "transportadoracidade" : $('#transportadoracidade').val(),
        "placa" : $('#placa').val(),
        "veiculouf" : $('#veiculouf').val(),
        "clientepais" : $('#clientepais').val(),
        "clienteuf" : $('#clienteuf').val(),
        "clientecidade" : $('#clientecidade').val(),
        "clientelogadouro" : $('#clientelogadouro').val(),
        "clientenumero" : $('#clientenumero').val(),
        "clientecomplemento" : $('#clientecomplemento').val(),
        "clientebairro" : $('#clientebairro').val(),
        "clientecep" : $('#clientecep').val(),
        "clientecpfCnpj" : $('#clientecpfCnpj').val(),
        "clienteinscricaoEstadual" : $('#clienteinscricaoEstadual').val(),
        "clientenome" : $('#clientenome').val(),
        "email" : $('#email').val(),
        "telefone" : $('#telefone').val(),
        "clientecep" : $('#clientecep').val(),
        "entregapais" : $('#entregapais').val(),
        "entregauf" : $('#entregauf').val(),
        "entregacidade" : $('#entregacidade').val(),
        "entregalogadouro" : $('#entregalogadouro').val(),
        "entreganumero" : $('#entreganumero').val(),
        "entregacomplemento" : $('#entregacomplemento').val(),
        "entregabairro" : $('#entregabairro').val(),
        "entregacep" : $('#entregacep').val(),
        "quantidade" : $('#quantidade').val(),
        "especie" : $('#especie').val(),
        "marca" : $('#marca').val(),
        "numeracao" : $('#numeracao').val(),
        "pesoBruto" : $('#pesoBruto').val(),
        "pesoLiquido" : $('#pesoLiquido').val(),
        "informacoesAdicionais" : $('#informacoesAdicionais').val(),
        "enviaNF" : $('#enviaNF').is(':checked'),
        "dadosEnderecoDaEntrega" : $('#dadosEnderecoDaEntrega').is(':checked'),
        "dadosDoTrasnporte" : $('#dadosDoTrasnporte').is(':checked'),
        "importation_number": $("#importation_number").val(),
        "importation_date": $("#importation_date").val(),
        "importation_clearance": $("#importation_clearance").val(),
        "uf_clearance": $("#uf_clearance").val(),
        "date_clearance": $("#date_clearance").val(),
        "transport_route": $("#transport_route").val(),
        "value_afrmm": $("#value_afrmm").val(),
        "intermed_type": $("#intermed_type").val(),
        "importation_cnpj": $("#importation_cnpj").val(),
        "uf_third": $("#uf_third").val(),
        "export_code": $("#export_code").val(),
    },
    beforeSend : function(){
        // chamar loading.
        $(".preloader").show()
    }
  })
  .done(function(data){
      // chamar função de acerto.
      Json = $.parseJSON(data)
      console.log(Json);
       if(Json.status == 'Autorizada'){
        successmsg('Nota fiscal emitida com sucesso!')
        setTimeout(() => {
          window.location.replace("{{route('invoices.index')}}")
        }, 1500);
      }
      if(Json.status == 'Negada'){
        errormsg(json.motivoStatus);
      }

      if(Json.status != 'Negada' && Json.status != 'Autorizada'){
        errormsg(Json);
      }
  })
  .fail(function(jqXHR, textStatus, msg){
      // chamar função de erro
      $(".preloader").hide()
      errormsg(textStatus);
  });

}

</script>


@endpush
