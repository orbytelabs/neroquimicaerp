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
            <form autocomplete="off" class="mt-4" novalidate id="form-generate_nf">
                @csrf


                <div class="mb-3 row">
                    <div class="col-md-3 form-group">
                      <label>ID NFe: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                </div>

                <div class="col-md-3 mb-2">

                      <label>Ambiente de emissão: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                </div>

                <div class="col-md-3 mb-2">

                      <label>natureza da operação: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                </div>

                <div class="col-md-3 mb-2">

                      <label>tipo da operação: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <select class="form-select" aria-label="Default select example">
                            <option selected>selecione a operação</option>
                            <option value="1">Saida</option>
                            <option value="2">Entrada</option>
                        </select>
                        <br />
                        {{-- <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"
                        /> --}}
                      </div>
                </div>

                <div class="col-md-3 mb-2">

                      <label>Finalidade: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <select class="form-select" aria-label="Default select example">
                            <option selected>selecione a finalidade</option>
                            <option value="1">Venda</option>
                            <option value="2">Compra</option>
                        </select>
                        <br />
                      </div>
                </div>

                <div class="col-md-3 mb-2">

                      <label>Condição de pagamento: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                </div>

                <div class="col-md-3 mb-2">

                      <label>Método de pagamento: <span class="text-danger">*</span></label>
                      <div class="controls">
                        <select class="form-select" aria-label="Default select example">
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
                            <input class="form-check-input" onclick="showElement('#check_person')" type="checkbox" id="check_nominal" name="check_nominal" value="1">
                            <label class="form-check-label" for="flexSwitchCheckDefault">A nero vai enviar?</label>
                        </div>
                        <br />
                <div class="col-md-3 mb-2">
                        <label>Modalidade do frete: <span class="text-danger">*</span></label>
                        <div class="controls">
                        <select class="form-select" aria-label="Default select example">
                            <option selected>selecione o tipo</option>
                            <option value="1">Por conta do emitinte</option>
                            <option value="2">Por conta do destinatário</option>
                        </select>
                        <br />
                        </div>
                </div>
            </div>


            {{-- <div class="col-md-3 mb-2">
                <label>Tipo de personalidade: <span class="text-danger">*</span></label>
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



            <div class="col-md-3 mb-2">
                <label>CNPJ: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Inscrição Estadual: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" disabled type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Nome: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" disabled type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Endereço completo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" disabled type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>


            <div class="col-md-3 mb-2">
                <label>UF: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" disabled type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Cidade: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" disabled type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Placa Veículo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF Veículo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div><br />
            </div>

            <div class="d-flex no-block align-items-center">
            <p class="card-title">Dados do endereço de entrega</p>
            </div>

            {{-- Dados endereço de entrega --}}


            {{-- Check boxs  --}}
                 <div class="col-12 mt-1">
                        <label class="control-label "></label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" onclick="showElement('#check_person')" type="checkbox" id="check_nominal" name="check_nominal" value="1">
                            <label class="form-check-label" for="flexSwitchCheckDefault">O mesmo do cliente?</label>
                        </div>
                        <br /><br />
                 </div>



            <div class="col-md-3 mb-2">
                <label>pais: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Cidade: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Logradouro: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Número: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Complemento: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>bairro: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>CEP: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>
            <br />
            <hr>

        <div class="d-flex no-block align-items-center mb-4">
            <h5 class="card-title">Volume</h5>
        </div>

            <div class="col-md-3 mb-2">
                <label>Quantidade: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Espécie: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Marca: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Numeração: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Peso Bruto: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Peso Líquido: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>
            <br />
            <hr>

        <div class="d-flex no-block align-items-center mb-4">
            <h5 class="card-title">Dados do Cliente</h5>
        </div>

            <div class="col-md-3 mb-2">
                <label>CNPJ: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Inscrição Estadual: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Nome: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>E-mail: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>


            <div class="col-md-3 mb-2">
                <label>Telefone: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Pais: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Cidade: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Logradouro: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Número: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Complemento: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Bairro: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>CEP: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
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
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Data: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="date" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Local do Desembargo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF Desembargo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Data Desembargo: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="date" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Via de Transporte: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Valor AFRMM: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Tipo de intermédio: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>CNPJ: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>UF Terceiro: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <label>Código Exportador: <span class="text-danger">*</span></label>
                <div class="controls">
                    <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                </div>
            </div>



            {{-- Informações Adicionais --}}
            <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Informações Adicionais:</h5>
            </div>
            <div class="col-md-12 mb-2">
                <textarea autocomplete="off" rows="5" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"></textarea>
            </div>
            <br />
            <hr>

        <div class="d-flex no-block align-items-center mb-4">
            <h5 class="card-title">Itens</h5>
        </div>

            <div class="col-md-12 mb-2">
                        <table class="table table-striped table-bordered no-wrap">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Descrição</th>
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
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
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
                            <label class="form-check-label" for="flexSwitchCheckDefault">Enviar nfe por e-mail?</label>
                        </div>
                        <label class="control-label "></label>
                 </div>
      </div>
    </div>
  </div>
</div>

{{-- Modal Botão MAIS + --}}

<div id="primary-header-modal" class="modal fade" tabindex="-1" aria-labelledby="primary-header-modalLabel"  aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header modal-colored-header bg-primary text-white">
        <h4 class="modal-title" id="primary-header-modalLabel">Modal Heading </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- body do modal --}}
      <div class="modal-body">

        <h5 class="mt-0">Dados do produto</h5>
        <div class="mb-3 row">


        <div class="col-md-6 mb-2">
                    <label>Código: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>UN: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Quantidade: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Valor unitário: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Valor Total: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>SKU: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>NCM: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>CEST: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Frete: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>BC ICMS: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Alic ICMS: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>BC IPI: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>ALIC IPI: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-12 mb-2">
                    <label>Descrição: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>


        <br /> <hr>

        {{-- Dados da importação --}}

        <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Dados da importação:</h5>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Número: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Código do Fabricante: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Número DrawBack: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-6 mb-2">
                    <label>Descontos: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" name="" id="" class="form-control cnpj-inputmask" required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>






      </div>
      </div>

      {{-- Footer do Modal --}}
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
        <button type="button" class="btn btn-light-primary text-primary font-weight-medium">Adicionar</button>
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
        $(".select2").select2();
    })


</script>


@endpush
