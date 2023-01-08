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
          <h4 class="card-title">Composição</h4>
        </div>
        <div class="row">
            <form autocomplete="off" class="mt-1" novalidate id="form-product_composition">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label>Produto</label>
                        <select id='select-product_id' name='id_product' class='form-control'>"
                            <option selected>Selecionar</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3" id="composition-div" style="display: none;">
                    <div class="col-md-12">
                        <h5>Composição</h5>
                        <table class="table table-striped table-bordered no-wrap">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Qtd</th>
                                    <th>UN</th>
                                    <th>
                                        <a href="#" onclick="addComposition();" class="btn btn-sm btn-outline-secondary delete ms-2">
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
                
                <div class="text-xs-right mt-4">
                    <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
                    <a href="{{route('purchase_budget.index')}}">
                        <button type="button" class="btn btn-danger rounded-pill px-4">Voltar</button>
                    </a>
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
        count = 0;
        //$("#composition-div").show();

        $("#select-product_id").select2({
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

        $("#select-product_id").on('change', function(){
            if($(this).val() == "")
                return false;

            $.ajax({
                url : "/product_composition/getComposition/"+$(this).val(),
                type : 'get',
            })
            .done(function(data){
                // chamar função de acerto.
                if(data.length == 0){
                    addComposition()
                }
                else{
                    generateComposition(data)
                }
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });

            $("#composition-div").show();
        })
    });

    function generateComposition(data){
        var html = "";

        $.each(data, function(index, value){
            html = "";

            html += '<tr id="tr-composition-'+count+'">'
                    +'<td>'
                        +'<select data-position="'+count+'" id="select-id_composition-'+count+'" name="id_composition[]" class="form-control">'
                            +'<option>Selecionar</option>'
                            +'<option value="'+value['id_composition']+'" selected>'+value['composition_name']+'</option>'
                        +'</select>'
                    +'</td>'
                    +'<td class="col-md-2">'
                        +'<input id="product_composition_qty-'+count+'" name="product_composition_qty[]" type="text" class="form-control" value="'+value['product_composition_qty']+'">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<input id="product_unity-'+count+'" disabled type="text" class="form-control" value="'+value['product_unit']+'">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<a href="javascript:void(0)" onclick="deleteComposition('+count+')" style="font-size: 21px;" class="text-danger delete ms-2">'
                            +'<i class="mdi mdi-delete"></i>'
                        +'</a>'
                    +'</td>'
                +'</tr>';

            $("#table-body").append(html);

            $("#select-id_composition-"+count).select2({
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

            $("#select-id_composition-"+count).on('change', function(){
                if($(this).val() == '')
                    return false;

                var $input = this;

                $.ajax({
                    url : "/products/"+$(this).val()+"/show",
                    type : 'get',
                })
                .done(function(data){
                    var id = $($input).data("position");
                    $("#product_unity-"+id).val(data['product_unit']).change();
                })
                .fail(function(jqXHR, textStatus, msg){
                    // chamar função de erro
                    errormsg();
                });

            })

            count++;
        });
    }

    function addComposition(){
        var html = "";

        html += '<tr id="tr-composition-'+count+'">'
                    +'<td>'
                        +'<select data-position="'+count+'" id="select-id_composition-'+count+'" name="id_composition[]" class="form-control">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +'</td>'
                    +'<td class="col-md-2">'
                        +'<input id="product_composition_qty-'+count+'" name="product_composition_qty[]" type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<input id="product_unity-'+count+'" disabled type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<a href="javascript:void(0)" onclick="deleteComposition('+count+')" style="font-size: 21px;" class="text-danger delete ms-2">'
                            +'<i class="mdi mdi-delete"></i>'
                        +'</a>'
                    +'</td>'
                +'</tr>';

        $("#table-body").append(html);

        $("#select-id_composition-"+count).select2({
            placeholder: 'Escolha um produto',
            ajax: {
                url: '/products/getFeedstock/',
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

        $("#select-id_composition-"+count).on('change', function(){
            if($(this).val() == '')
                return false;

            var $input = this;

            $.ajax({
                url : "/products/"+$(this).val()+"/show",
                type : 'get',
            })
            .done(function(data){
                var id = $($input).data("position");
                $("#product_unity-"+id).val(data['product_unit']).change();
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });

        })

        count++;
    }

    function deleteComposition(id){
        $("#tr-composition-"+id).remove();
    }

    function store(){
        $.ajax({
          url : "{{route('product_composition.store')}}",
          type : 'post',
          data : $("#form-product_composition").serialize(),
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Composição atualizada com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
    }
</script>


@endpush
