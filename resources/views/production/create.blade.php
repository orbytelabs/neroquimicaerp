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
            <form autocomplete="off" class="mt-4" novalidate id="form-production">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label>Nº da solicitação</label>
                        <input name="solicitation_number" id="solicitation_number" type="text" class="form-control" value="">
                    </div>

                    <div class="col-md-3">
                        <label>Prazo maximo</label>
                        <input name="solicitation_maxdate" required data-validation-required-message="Esse campo é obrigatório" id="solicitation_maxdate" type="date" class="form-control" value="">
                    </div>

                    <div class="col-md-3">
                        <label>Estoque<span class="text-danger"></span></label>
                        <select id="id_stock" required data-validation-required-message="Esse campo é obrigatório" name="id_stock" class="form-control select2" required data-validation-required-message="Esse campo é obrigatório"></select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <table class="table table-striped table-bordered no-wrap">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Embalagem</th>
                                    <th>Lote</th>
                                    <th>Qtd</th>
                                    <th>UN</th>
                                    <th>Cuidados</th>
                                    <th>
                                        <a href="javascript:void(0)" onclick="addProduct();" class="btn btn-sm btn-outline-secondary delete ms-2">
                                            <i class="mdi mdi-plus"></i>
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="table-body">

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <textarea class="form-control" name="description">Avisos:

                        </textarea>
                    </div>
                </div>
                
                <div class="text-xs-right mt-4">
                    <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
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
                store();
            }
        });
    })(window, document, jQuery);

    $(function(){
        count_products = 0;

        $("#solicitation_number").val("NQPRD-"+generateCode(8))

        $('#solicitation_maxdate').on('change', function(){
            var agora = new Date();
            var escolhida = new Date(this.value);
            
            if (escolhida < agora){
                this.value = [agora.getFullYear(),
                agora.getMonth() + 1,
                agora.getDate()].map(v => v < 10 ? '0' + v : v).join('-');
            }
        });

        $("#id_stock").select2({
            placeholder: 'Escolha um estoque',
            ajax: {
            url: '{{route("stocks.getToSelect")}}',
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

        addProduct()
    });

    function store(){
        $.ajax({
            url : "{{route('production.store')}}",
            type : 'post',
            data : $("#form-production").serialize(),
        })
        .done(function(msg){
            // chamar função de acerto.
            successmsg("Solicitação criada com sucesso!!!");
            setTimeout(() => {
                window.location.replace("{{route('production.create')}}")
            }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function generateCode(final = null){
        var now = new Date($.now());
        var md5 = $.md5(now);
        console.log(final)
        if(final)
            return md5.substring(final-8, final).toUpperCase()

        return md5.substring(10,18).toUpperCase()
    }

    function addProduct(){
        var html = "";

        html += '<tr id="tr-product-'+count_products+'">'
                    +'<td class="col-md-3">'
                        +'<select data-id="'+count_products+'" id="select-product_id-'+count_products+'" name="product_id[]" class="form-control">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +'</td>'
                    +'<td class="col-md-2">'
                        +'<select id="select-packing_id-'+count_products+'" name="packing_id[]" class="form-control">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +'</td>'
                    +'<td class="col-md-2">'
                        +'<input id="product_batch-'+count_products+'" name="product_batch[]" type="text" class="form-control" value="NQPL-'+generateCode()+'">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<input id="product_qtd-'+count_products+'" name="product_qtd[]" type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<input id="product_unity-'+count_products+'" disabled type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td class="col-md-3">'
                        +'<input id="product_description-'+count_products+'" name="product_description[]" type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td>'
                        +'<a href="javascript:void(0)" onclick="deleteProduct('+count_products+')" style="font-size: 21px;" class="text-danger delete ms-2">'
                            +'<i class="mdi mdi-delete"></i>'
                        +'</a>'
                    +'</td>'
                +'</tr>';

        $("#table-body").append(html);

        $("#select-packing_id-"+count_products).select2({
            placeholder: 'Escolha uma embalagem',
            ajax: {
                url: '/products/getPackingProducts/',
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

        $("#select-product_id-"+count_products).select2({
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

        $("#select-product_id-"+count_products).on('change', function(){
            var input = this;

            if($(input).val() == '')
                return false;

            $.ajax({
                url : "/products/"+$(this).val()+"/show",
                type : 'get',
            })
            .done(function(data){
                var id = $(input).data("id");
                $("#product_unity-"+id).val(data['product_unit']).change();
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        })

        count_products++;
    }

    function deleteProduct(id){
        $("#tr-product-"+id).remove();
    }
</script>


@endpush
