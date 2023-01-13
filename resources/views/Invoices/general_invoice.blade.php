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
              <div class="col-md-3 form-group">
                <label>ID NFe: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="id" id="id" class="form-control " required data-validation-required-message="Esse campo é obrigatório" value="NQNF-{{substr(strtoupper(md5(date('d/m/Y h:i:s'))),0,5)}}" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>natureza da operação: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="naturezaOperacao" id="naturezaOperacao" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>tipo da operação: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="tipoOperacao" id="tipoOperacao">
                    <option selected>selecione a operação</option>
                    <option value="1">Saida</option>
                    <option value="2">Entrada</option>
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
                    <option selected>selecione a finalidade</option>
                    <option value="1">Venda</option>
                    <option value="2">Compra</option>
                  </select>
                  <br />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Condição de pagamento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="condicaoPagamento" id="condicaoPagamento" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Método de pagamento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="formasTipo" id="formasTipo">
                    <option selected>Selecione o método</option>
                    <option value="1">Dinheiro</option>
                    <option value="2">Boleto</option>
                    <option value="3">PIX</option>
                    <option value="4">Cheque</option>
                  </select>
                  <br />
                </div>
              </div>
              <br />
              <hr>
              <br />
              {{-- Dados do transporte da nota fiscal --}}
              <div class="d-flex no-block align-items-center">
                <h1 class="card-title">Dados do transporte</h1>
              </div>
              {{-- Check boxs  --}}
              <div class="col-12 mt-1">
                <label class="control-label "></label>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="dadosDoTrasnporte" name="dadosDoTrasnporte" value="1">
                  <label class="form-check-label" for="flexSwitchCheckDefault">A nero vai entregar?</label>
                </div>
                <br />
                <div class="col-md-3 mb-2" id="transporte1">
                  <label>Modalidade do frete: <span class="text-danger">*</span>
                  </label>
                  <div class="controls">
                    <select class="form-select" aria-label="Default select example" name="modalidade" id="modalidade">
                      <option selected>selecione o tipo</option>
                      <option value="1">Por conta do emitinte</option>
                      <option value="2">Por conta do destinatário</option>
                    </select>
                    <br />
                  </div>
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
              <div class="col-md-3 mb-2" id="transporte2">
                <label>CNPJ: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="transportadoracpfCnpj" id="transportadoracpfCnpj" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório" />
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
              <div class="col-md-3 mb-2" id="transporte5">
                <label>Endereço completo: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="enderecoCompleto" id="enderecoCompleto" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="transporte6">
                <label>UF: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" disabled type="text" name="transportadorauf" id="transportadorauf" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2" id="transporte7">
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
              <div class="col-md-3 mb-2">
                <label>CNPJ: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="clientecpfCnpj" id="clientecpfCnpj" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Inscrição Estadual: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" disabled name="clienteinscricaoEstadual" id="clienteinscricaoEstadual" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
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
                  <input autocomplete="off" type="text" disabled name="clienteuf" id="clienteuf" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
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
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Itens</h5>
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
                  <input class="form-check-input" onclick="showElement('#check_person')" type="checkbox" id="check_nominal" name="check_nominal" value="1">
                  <label class="form-check-label" for="flexSwitchCheckDefault">Enviar NF para cliente?</label>
                </div>
                <label class="control-label "></label>
              </div>
            </div>
        </div>
        <div class="text-xs-right">
            <button type="submit" class="btn btn-info rounded-pill px-4">
              Salvar
            </button>
            <a href="{{route('clients.index')}}">
              <button type="button" class="btn btn-danger rounded-pill px-4">
                Cancelar
              </button>
            </a>
          </div>
      </div>
    </div>


{{-- Modal Botão MAIS + --}}

<div id="primary-header-modal" class="modal fade" tabindex="-1" aria-labelledby="primary-header-modalLabel"  aria-modal="true" role="dialog">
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
                        <input autocomplete="off" type="text" name="produtocodigo" id="produtocodigo" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>
        <div class="col-md-6 mb-3 form-group">
          <label>Produto</label>
          <select class="form-control select2" id="id_product" name="id_product">
              
          </select>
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

        <div class="col-md-4 mb-2">
                    <label>Quantidade: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="number" step="0.000001" name="produtoquantidade" id="produtoquantidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-4 mb-2">
                    <label>Valor unitário: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="number" step="0.000001" name="produtovalorUnitario" id="produtovalorUnitario" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-4 mb-2">
                    <label>Valor Total: <span class="text-danger">*</span></label>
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
                        <input autocomplete="off" type="number" step="0.01" name="produtoicms" id="produtoicms" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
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
                        <input autocomplete="off" type="number" step="0.01" name="produtoipi" id="produtoipi" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-12 mt-1">
          <label class="control-label "></label>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="dadosEnderecoDaEntrega" name="dadosEnderecoDaEntrega" value="1">
            <label class="form-check-label" for="flexSwitchCheckDefault">Usar IPI na BC do ICMS?</label>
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
    }
})

$("#dadosEnderecoDaEntrega").click(function(){
    if($("#dadosEnderecoDaEntrega").is(':checked')){
        $('#entrega1').hide(200);
        $('#entrega2').hide(200);
        $('#entrega3').hide(200);
        $('#entrega4').hide(200);
        $('#entrega5').hide(200);
        $('#entrega6').hide(200);
        $('#entrega7').hide(200);
        $('#entrega8').hide(200);
    }else{
        $('#entrega1').show(200);
        $('#entrega2').show(200);
        $('#entrega3').show(200);
        $('#entrega4').show(200);
        $('#entrega5').show(200);
        $('#entrega6').show(200);
        $('#entrega7').show(200);
        $('#entrega8').show(200);
    }
})

$(function(){
        count = 0;
        //$("#composition-div").show();

        $("#id_product").select2({
            placeholder: 'Escolha um produto',
            ajax: {
                url: '/products/getProductsToProduction/',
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
        })
        
    });

// adiciona produto na variável post
const itens = [] ;

function adicionaProduto(){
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
         +'<td>'+$('#produtovalorUnitario').val()+'</td>'
         +'<td>'+$('#produtocodigo').val()+'</td>'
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
      "quantidade":  $('#produtoquantidade').val(),
      "unidadeMedida":  $('#produtounidadeMedida').val(),
      "valorUnitario":  $('#produtosvalorunitario').val(),
      "frete": 0,
      "impostos": {
        "percentualAproximadoTributos": {
         "detalhado": {
            "percentualFederal":  $('#produtoipi').val(),
            "percentualEstadual":  $('#produtoicms').val(),
            "percentualMunicipal": 0
          },
          "fonte": "IBPT"
        },
        "icms": {
          "situacaoTributaria":  $('#produtocst').val(),
          "origem": 0,
          "aliquota":  $('#produtoicms').val(),
          "baseCalculo":  $('#produtobcicms').val()
        },
        "pis": {
          "situacaoTributaria": "08"
          
        },
        "cofins": {
          "situacaoTributaria": "08"
          
        },
        "ipi": {
          "situacaoTributaria": "00",
          "porAliquota": {
            "aliquota": $('#produtoipi').val()
          }
        }
      }
    },
  console.log(itens)

}



</script>


@endpush
