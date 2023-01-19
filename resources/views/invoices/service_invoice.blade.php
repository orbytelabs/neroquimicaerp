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
          <h4 class="card-title">Entrada de NF de Serviço</h4>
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
                  <input autocomplete="off" type="text" name="invoice_service_code" id="invoice_service_code" class="form-control " required data-validation-required-message="Esse campo é obrigatório" value="NQNF-{{substr(strtoupper(md5(date('d/m/Y h:i:s'))),0,5)}}" />
                </div>
              </div>
              <div class="col-md-3 form-group">
                <label>Numero da NF: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="invoice_service_number" id="invoice_service_number" class="form-control " required data-validation-required-message="Esse campo é obrigatório"  />
                </div>
              </div>
              <div class="col-md-3 form-group">
                <label>Serie: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="invoice_service_serie" id="invoice_service_serie" class="form-control " required data-validation-required-message="Esse campo é obrigatório"  />
                </div>
              </div>
               <div class="col-md-3 form-group">
                <label>Chamve de acesso: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" name="invoice_service_access_key" id="invoice_service_access_key" class="form-control " required data-validation-required-message="Esse campo é obrigatório"  />
                </div>
              <br />
              <br />

              </div>
              <div class="col-md-3 mb-2">
                <label>Condição de pagamento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="text" onchange="faturas()" name="invoice_service_payment_condition" id="invoice_service_payment_condition" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <div class="col-md-3 mb-2">
                <label>Método de pagamento: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <select class="form-select" aria-label="Default select example" name="invoice_service_payment_method" id="invoice_service_payment_method">
                    <option selected>Selecione o método</option>
                    <option value="1">Dinheiro</option>
                    <option value="2">Boleto</option>
                    <option value="3">PIX</option>
                    <option value="6">Cheque</option>
                  </select>
                  <br />
                </div>
              </div>
              <br />
              <hr>
              <br />
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Dados do Fornecedor</h5>
              </div>
              <div class="col-md-6" id="transporte11">
                <div class="mb-3 form-group">
                    <label>Fornecedor <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="id_provider" name="id_provider" class="form-control">
                            <option selected value="0">Selecionar</option>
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
                <h5 class="card-title">Boletos</h5>
              </div>
              <div class="col-md-2 mb-2">
                <label>Numero: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="number" disabled name="billet_number" id="billet_number" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              
              <div class="col-md-2 mb-2">
                <label>Codigo de Barras: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="number" disabled name="billet_number_barcode" id="billet_number_barcode" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <label>Valor: <span class="text-danger">*</span>
                </label>
                <div class="controls">
                  <input autocomplete="off" type="number" step="0.0001" name="billet_value" id="billet_value" class="form-control " required data-validation-required-message="Esse campo é obrigatório" />
                </div>
              </div>
              <hr>
              <div class="d-flex no-block align-items-center mb-4">
                <h5 class="card-title">Serviços</h5>
              </div>
              <div class="col-md-12 mb-2">
                <table class="table table-striped table-bordered no-wrap" id="tabelaProdutos">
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
        </div>
        <div class="text-xs-right">
            <button type="button" onclick="emitirNF()" class="btn btn-info rounded-pill px-4">
              Salvar NF-s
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

<div id="primary-header-modal" class="modal fade"  aria-labelledby="primary-header-modalLabel"  aria-modal="true" role="dialog">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header modal-colored-header bg-primary text-white">
        <h4 class="modal-title" id="primary-header-modalLabel">Adicionar Serviço </h4>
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
            <div class="col-md-7">
                <div class="mb-3 form-group">
                    <label>Serviço <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="id_product" name="id_product" class="form-control">
                            <option selected value="0">Selecionar</option>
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

        <div class="col-md-4 mb-2">
                    <label>Quantidade: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" onchange="calculate()" type="number" step="0.000001" name="produtoquantidade" id="produtoquantidade" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-4 mb-2">
                    <label>Valor unitário: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" onchange="calculate()" type="number" step="0.000001" name="produtovalorUnitario" id="produtovalorUnitario" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-4 mb-2">
                    <label>Valor Total Produtos: <span class="text-danger">*</span></label>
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

        <div class="col-md-3 mb-2"style="display:none">
                    <label>CFOP: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" disabled name="produtocfop" id="produtocfop" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-3 mb-2"style="display:none">
                    <label>CST: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" disabled name="produtocst" id="produtocst" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-3 mb-2"style="display:none">
                    <label>NCM / SH: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="text" disabled name="produtoncm" id="produtoncm" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-3 mb-2"style="display:none">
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

        <div class="col-md-3 mb-2"style="display:none">
                    <label>BC ICMS: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" disabled type="number" step="0.000001" name="produtobcicms" id="produtobcicms" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-md-3 mb-2"style="display:none">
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

        <div class="col-md-3 mb-2"style="display:none">
                    <label>ALIC IPI: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" onchange="calculate()" type="number" step="0.01" name="produtoipi" id="produtoipi" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

         <div class="col-md-3 mb-2" style="display:none">
                    <label>Total c/ ipi: <span class="text-danger">*</span></label>
                    <div class="controls">
                        <input autocomplete="off" type="number" disabled step="0.01" name="produtoImp" id="produtoImp" class="form-control " required data-validation-required-message="Esse campo é obrigatório"/>
                    </div>
        </div>

        <div class="col-12 mt-1" style="display:none">
          <label class="control-label "></label>
          <div class="form-check form-switch">
            <input class="form-check-input" onclick="removerIPI()" type="checkbox" id="usaipi" name="usaipi" value="1">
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


{{-- Modal Botão faturas + --}}

<div id="faturas" class="modal fade"  aria-labelledby="primary-header-modalLabel"  aria-modal="true" role="dialog">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header modal-colored-header bg-primary text-white">
        <h4 class="modal-title" id="primary-header-modalLabel">Adicionar Serviço </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- body do modal --}}
      <div class="modal-body">

        {{-- <h5 class="mt-0">Dados do produto</h5> --}}
        <div class="mb-3 row" id="faturasCorpo">
          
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


$(function(){
        $("#id_product").select2({
            placeholder: 'Escolha um produto',
            ajax: {
                url: '/products/getProductsService/',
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
            $.ajax({
                url : "/products/"+$('#id_product').val()+"/getStateTax/MG",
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

        $("#id_provider").select2({
            placeholder: 'Escolha um cliente',
            ajax: {
            url: '{{route("providers.getProviders")}}',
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

        $("#id_provider").on('change', function(){
            $.ajax({
                url : "/providers/"+$(this).val()+"/show2",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                $("#clientecpfCnpj").val(data.provider_cnpj).change();
                $("#clienteinscricaoEstadual").val(data.provider_ie).change();
                $("#clientenome").val(data.provider_corporate_name).change();
                $("#clientepais").val(data.provider_address_country).change();
                $("#clientecidade").val(data.provider_address_city).change();
                $("#clientelogadouro").val(data.provider_address_street).change();
                $("#clientenumero").val(data.provider_address_number).change();
                $("#clientebairro").val(data.provider_address_district);
                $("#clientecep").val(data.provider_cep);
                $("#clienteuf").val(data.provider_address_state);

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
  qtd = $('#produtoquantidade').val()
  vu = $('#produtovalorUnitario').val()

  $('#produtovalorUnitario').val(vu)

  total = qtd*vu
  
  $('#produtovalortotal').val(total)
  $('#produtoImp').val(total)
}

function removerIPI(){

  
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
      "quantidade":  Number($('#produtoquantidade').val()),
      "unidadeMedida":  $('#produtounidadeMedida').val(),
      "valorUnitario":  Number($('#produtovalorUnitario').val()),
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
          "situacaoTributaria":  Number($('#produtocst').val().substring(1)),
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
    },
  console.log(itens)
  $('#produtocodigo').val("")
  $('#produtosku').val("")
  $('#produtoncm').val("")
  $('#produtocst').val("")
  $('#produtocfop').val("")
  $('#produtounidadeMedida').val("")
  $('#produtoquantidade').val("")
  $('#produtovalorUnitario').val("")
  $('#produtovalortotal').val("")
  $('#produtoicms').val("")
  $('#produtobcicms').val("")
  $('#produtoipi').val("")
  $('#produtobcipi').val("")
  $('#produtocest').val("")

}

function removerProdutos(row){
  $('#produto-'+row).remove()

  itens.splice(row, 1);
  console.log('#produto-'+row)
}

function emitirNF(){
  //teste Backend

  $.ajax({
    url : "/invoices/nfe/service/gen",
    type : 'post',
    data : {
        '_token': "{{csrf_token()}}",
        "itens" : itens,
        "invoice_service_code" : $('#invoice_service_code').val(),
        "invoice_service_payment_condition" : $('#invoice_service_payment_condition').val(),
        "invoice_service_payment_method" : $('#invoice_service_payment_method').val(),
        "invoice_service_number" : $('#invoice_service_number').val(),
        "invoice_service_serie" : $('#invoice_service_serie').val(),
        "invoice_service_access_key" : $('#invoice_service_access_key').val(),
        "id_provider" : $('#id_provider').val(),
    },
    beforeSend : function(){
        // chamar loading.
    }
  })
  .done(function(data){
      // chamar função de acerto.
       successmsg("NF cadastrada com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('invoices.nfeService')}}")
          }, 1500);
  })
  .fail(function(jqXHR, textStatus, msg){
      // chamar função de erro
      errormsg(msg);
  });

  }

function faturas(){

  body = '';

  {{-- nFaturas =  --}}
  console.log($('#invoice_service_payment_condition').split('/').length)
}
  
</script>


@endpush
