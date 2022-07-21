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
          <h4 class="card-title">Solicitar Produção</h4>
        </div>
        <div class="row">
            <form autocomplete="off" class="mt-4" novalidate id="form-generate_nf">
                @csrf
                <div class="row">
                    <div class="col mb-2-md-3">
                        <label>Nº da cotação</label>
                        <input id="sale_code" disabled type="text" class="form-control" value="{{$sale->sale_code}}">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label>Cliente</label>
                        <input id="client_name" disabled type="text" class="form-control" value="{{$sale->client_name}}">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label>CNPJ</label>
                        <input id="client_cnpj" disabled type="text" class="form-control" value="{{$sale->client_cnpj}}">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label>Telefone</label>
                        <input name="client_contact_phone" type="hidden" class="form-control" value="{{$sale->client_contact_phone}}">
                        <input id="client_contact_phone" disabled type="text" class="form-control" value="{{$sale->client_contact_phone}}">
                    </div>

                    <div class="col-md-8 mb-2">
                        <label>Endereço</label>
                        <input id="client_contact_address" disabled type="text" class="form-control" value="{{$sale->client_address_street.', '.$sale->client_address_number.' - '.$sale->client_address_district.' - '.$sale->client_address_state}}">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Condição de pagamento</label>
                        <input id="sale_payment_terms" name="sale_payment_terms" type="text" value="{{$sale->sale_payment_terms}}" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label>Forma de entrega<span class="text-danger"></span></label>
                        <select id="sale_delivery_method" name="sale_delivery_method" required data-validation-required-message="Esse campo é obrigatório" class="form-control select2" required data-validation-required-message="Esse campo é obrigatório">
                            <option {{$sale->sale_delivery_method == 1 ? 'selected' : ''}} value="1"> Frete FOP</option>
                            <option {{$sale->sale_delivery_method == 2 ? 'selected' : ''}} value="2">Frete CIF</option>
                        </select>
                    </div>

                    <div class="col-md-8 mb-2">
                        <label>CST ICMS<span class="text-danger"></span></label>
                        <select id="icms_situation" name="icms_situation" required data-validation-required-message="Esse campo é obrigatório" class="form-control select2" required data-validation-required-message="Esse campo é obrigatório">
                            <option value="00">Tributada integralmente</option>
                            <option value="01">Tributada pelo Simples Nacional sem permissão de crédito</option>
                            <option value="10">Tributada com ICMS devido por substituição tributária, relativo às operações e prestações subsequentes</option>
                            <option value="11">Tributada pelo Simples Nacional sem permissão de crédito e com ICMS devido por substituição tributária relativo às operações e prestações subsequentes</option>
                            <option value="12">Tributada com ICMS devido por substituição tributária relativo às operações e prestações antecedentes</option>
                            <option value="13">Tributada com ICMS devido por substituição tributária relativo às operações e prestações concomitantes</option>
                            <option value="14">Tributada pelo Simples Nacional sem permissão de crédito e com ICMS devido por substituição tributária relativo às operações e prestações concomitantes</option>
                            <option value="20">Tributada com redução de base de cálculo ou redução do imposto</option>
                            <option value="21">Tributada pelo Simples Nacional com redução do imposto e sem permissão de crédito</option>
                            <option value="30">Isenta ou não tributada com ICMS devido por substituição tributária</option>
                            <option value="40">Isenta</option>
                            <option value="41">Não tributada</option>
                            <option value="50">Suspensão</option>
                            <option value="51">Diferimento</option>
                            <option value="52">Diferimento com ICMS devido por substituição tributária relativo às operações e prestações subsequentes</option>
                            <option value="60">ICMS cobrado anteriormente por substituição tributária ou por antecipação com encerramento de tributação</option>
                            <option value="70">Tributada com redução de base de cálculo ou redução do imposto e com ICMS devido por substituição tributária relativo às operações e prestações subsequentes</option>
                            <option value="71">Tributada pelo Simples Nacional com redução do imposto, sem permissão de crédito e com ICMS devido por substituição tributária relativo às operações e prestações subsequentes</option>
                            <option value="72">Tributada com redução de base de cálculo ou com redução do imposto e com ICMS devido por substituição tributária relativo às operações e prestações antecedentes</option>
                            <option value="73">Tributada pelo Simples Nacional com redução do imposto, sem permissão de crédito e com ICMS devido por substituição tributária relativo às operações e prestações antecedentes</option>
                            <option value="74">Tributada com redução de base de cálculo ou com redução do imposto e com ICMS devido por substituição tributária relativo às operações e prestações concomitantes</option>
                            <option value="75">Tributada pelo Simples Nacional com redução do imposto, sem permissão de crédito e com ICMS devido por substituição tributária relativo às operações e prestações concomitantes</option>
                            <option value="90">Outras</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>IPI ICMS<span class="text-danger"></span></label>
                        <select id="ipi_situation" name="ipi_situation" required data-validation-required-message="Esse campo é obrigatório" class="form-control select2" required data-validation-required-message="Esse campo é obrigatório">
                            <option value="50">Saída Tributada</option>
                            <option value="51">Saída Tributável com Alíquota Zero</option>
                            <option value="52">Saída Isenta</option>
                            <option value="53">Saída Não-Tributada</option>
                            <option value="54">Saída Imune</option>
                            <option value="55">Saída com Suspensão</option>
                            <option value="99">Outras Saídas</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Prazo de entrega</label>
                        <input id="sale_delivery_time" name="sale_delivery_time" type="number" value="{{$sale->sale_delivery_time}}" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Volume</label>
                        <input id="volume" name="volume" type="number" value="1" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Peso Bruto (KG)</label>
                        <input id="weight" name="weight" type="number" value="" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Peso Liquído (KG)</label>
                        <input id="liquid_weight" name="liquid_weight" type="number" value="" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Natureza da operação</label>
                        <input id="nature" name="nature" type="text" value="Venda" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Chave NF-e (Para devolução)</label>
                        <input id="nfe_key" name="nfe_key" type="text" value="" placeholder="Preencher somente em caso de devolução" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Outras Despesas</label>
                        <input id="expenses" name="expenses" type="number" value="" required data-validation-required-message="Esse campo é obrigatório" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12 mb-2">
                        <table class="table table-striped table-bordered no-wrap">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Lote</th>
                                    <th>NCM</th>
                                    <th>CFOP</th>
                                    <th>CEST</th>
                                    <th>CSOSN</th>
                                    <th>Valor</th>
                                    <th>Quantidade</th>
                                    <th>Montante</th>
                                </tr>
                            </thead>
                            <tbody id="table-body">
                                @foreach($products as $index => $data)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="id_product[]" value="{{$data['id_product']}}">
                                            <label>{{$data['product_name']}}</label>
                                        </td>
                                        <td>
                                            <label>{{$data['product_batch_name']}}</label>
                                        </td>
                                        <td>
                                            <label>{{$data['product_ncm']}}</label>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" name="product_cfop[]" value="{{$data['sale_product_cfop']}}">
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" name="product_cest[]" value="{{$data['sale_product_cest']}}">
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" name="product_csosn[]" value="{{$data['sale_product_csosn']}}">
                                        </td>
                                        <td>
                                            <label>{{$data['sale_product_sale_price']}}</label>
                                        </td>
                                        <td>
                                            <label>{{$data['sale_product_quantity']}}</label>
                                        </td>
                                        <td>
                                            <label>{{$data['sale_product_sale_price'] * $data['sale_product_quantity']}}</label>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <label>Descrição</label>
                        <textarea class="form-control" name="description"></textarea>
                    </div>
                </div>
                
                <div class="text-xs-right mt-4">
                    <a href="{{route('sales.index')}}">
                        <button type="button" class="btn btn-secondary rounded-pill px-4">
                            Voltar
                        </button>
                    </a>
                    <a href="{{route('sales.mirrorNF')}}" onclick="mirrorNF()" class="btn btn-info rounded-pill px-4">Ver espelho da NF</a>
                    <button type="submit" id="generateNF" class="btn btn-info rounded-pill px-4">Gerar NF</button>
                </div>
            </form>
        </div>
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

    function generateNF(){
        $.ajax({
            url : "{{route('sales.generateNF', $sale->id_sale)}}",
            type : 'post',
            data : $("#form-generate_nf").serialize(),
        })
        .done(function(msg){
            // chamar função de acerto.
            successmsg("NF criada com sucesso!!!");
            setTimeout(() => {
                window.location.replace("{{route('sales.index')}}")
            }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

</script>


@endpush
