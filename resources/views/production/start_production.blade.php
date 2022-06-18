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
          <h4 class="card-title">Iniciar Produção</h4>
        </div>
        <form autocomplete="off" class="mt-4" novalidate id="form-production">
            <div class="row mt-3">
                @csrf
                <div class="col-md-12">
                    @foreach($products as $index => $data)
                    <div class="custom-card">
                        <h5><b>Produto:</b> {{$data['product_name']}}</h5>
                        <div class="row">
                            <div class="col-md-2">
                                <p>Lote:</p>
                                <label>{{$data['production_product_batch']}}</label>
                            </div>
                            <div class="col-md-1">
                                <p>Qtd:</p>
                                <label>{{$data['production_product_qty']}}</label>
                            </div>
                            <div class="col-md-3">
                                <p>Embalagem:</p>
                                <label>{{$data['packing_name']}}</label>
                            </div>
                            <div class="col-md-2">
                                <p>Status:</p>
                                <label>
                                    @if($data['production_product_status'] == 1)
                                        Aguardando
                                    @elseif($data['production_product_status'] == 2)
                                        Em produção
                                    @else
                                        Finalizado
                                    @endif
                                </label>
                            </div>
                            <div class="col-md-4">
                                @if($data['production_product_status'] == 1)
                                <a href="javascript:void(0)" onclick="startProduction({{$data['id_production_product']}})">
                                    <button type="button" class="btn btn-info rounded-pill px-4">
                                        Iniciar Produção
                                    </button>
                                </a>
                                @endif
                            </div>
                            <div class="col-md-12 mt-2">
                                <p>Descrição:</p>
                                <label>{{$data['production_product_description']}}</label>
                            </div>
                        </div>
                        <h5 class="mt-3"><b>Componentes:</b></h5>
                        @foreach($data['composition'] as $idx => $value)
                            <p>{{$value['composition_name']." (".$value['product_composition_qty']."".$value['product_unit']." p/un | Total necessário: ".($value['product_composition_qty']*$data['production_product_qty']).$value['product_unit'].")"}}</p>
                        @endforeach
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered no-wrap">
                                <thead>
                                    <tr>
                                        <th>Componente</th>
                                        <th>Lote</th>
                                        <th>Qtd</th>
                                        <th>UN</th>
                                        <th>
                                            @if($data['production_product_status'] == 1)
                                            <a href="javascript:void(0)" onclick="addProduct({{$data['id_product']}}, {{$index}});" class="btn btn-sm btn-outline-secondary delete ms-2">
                                                <i class="mdi mdi-plus"></i>
                                            </a>
                                            @endif
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="table-body">
                                    @foreach($data['product_composition'] as $idx => $value)
                                    <tr>
                                        <td class="col-md-6">
                                            <select disabled class="form-control">
                                                <option selected>{{$value['composition_name']}}</option>
                                            </select>
                                        </td>
                                        <td class="col-md-3">
                                            <select disabled class="form-control">
                                                <option selected>{{$value['product_batch_name']}}</option>
                                            </select>
                                        </td>
                                        <td class="col-md-1">
                                            <input type="text" disabled class="form-control" value="{{$value['production_composition_qty']}}">
                                        </td>
                                        <td class="col-md-1">
                                            <input type="text" disabled class="form-control" value="{{$value['product_unit']}}">
                                        </td>
                                        <td>
                                            
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="text-xs-right mt-4">
                    <a href="{{route('production.index')}}">
                      <button type="button" class="btn btn-secondary rounded-pill px-4">
                        Voltar
                      </button>
                    </a>
                    @if($production->production_status == 1)
                    <a href="javascript:void(0)" onclick="modalCancelProduction();">
                        <button type="button" class="btn btn-danger rounded-pill px-4">
                            Cancelar Produção
                        </button>
                    </a>
                    @endif
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal delete production -->
<div id="modal-cancel-production" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Cancelar Produção
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao cancelar uma produção ela não poderá ser reaberta.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="cancelProduction()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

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
        count_products = [];
    });

    function startProduction(id){
        $.ajax({
            url : "/production/startProduction/"+id,
            type : 'post',
            data : $("#form-production").serialize(),
        })
        .done(function(msg){
            // chamar função de acerto.
            successmsg("Produção iniciada com sucesso!!!");
            setTimeout(() => {
                window.location.replace("{{route('production.viewProduction', $production->id_production)}}")
            }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg(jqXHR.responseJSON.message);
        });
    }

    function modalCancelProduction(){
        $("#modal-cancel-production").modal('show');
    };

    function cancelProduction(){
        $.ajax({
            url : "/production/cancelProduction/{{$production->id_production}}",
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
        })
        .done(function(msg){
            // chamar função de acerto.
            successmsg("Produção cancelada com sucesso!!!");
            setTimeout(() => {
                window.location.replace("{{route('production.index')}}")
            }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function addProduct(id, product_idx){
        var html = "";
        if(!count_products[id])
            count_products[id] = 0;

        html += '<tr id="tr-product-'+id+'-'+count_products[id]+'">'
                    +'<td class="col-md-6">'
                        +'<select data-sub_id="'+count_products[id]+'" data-id="'+id+'" id="select-product_id-'+id+'-'+count_products[id]+'" name="product_id['+id+'][]" class="form-control">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +'</td>'
                    +'<td class="col-md-3">'
                        +'<select id="select-batch_id-'+id+'-'+count_products[id]+'" name="batch_id['+id+'][]" class="form-control">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<input id="product_qtd-'+id+'-'+count_products[id]+'" name="product_qtd['+id+'][]" type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td class="col-md-1">'
                        +'<input id="product_unity-'+id+'-'+count_products[id]+'" disabled type="text" class="form-control" value="">'
                    +'</td>'
                    +'<td>'
                        +'<a href="javascript:void(0)" onclick="deleteProduct('+id+', '+count_products[id]+')" style="font-size: 21px;" class="text-danger delete ms-2">'
                            +'<i class="mdi mdi-delete"></i>'
                        +'</a>'
                    +'</td>'
                +'</tr>';

        $("#table-body").append(html);

        $("#select-product_id-"+id+"-"+count_products[id]).select2({
            placeholder: 'Escolha uma embalagem',
            ajax: {
                url: '/production/getProductComposition/'+id,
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

        $("#select-product_id-"+id+"-"+count_products[id]).on('change', function(){
            var input = this;
            var id = $(input).data("id");
            var sub_id = $(input).data("sub_id");

            if($(input).val() == '')
                return false;

            $.ajax({
                url : "/products/"+$(this).val()+"/show",
                type : 'get',
            })
            .done(function(data){
                $("#product_unity-"+id+"-"+sub_id).val(data['product_unit']).change();
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });

            $("#select-batch_id-"+id+"-"+sub_id).select2({
                placeholder: 'Escolha um lote',
                ajax: {
                    url: '/product_batches/getProductBatches/'+$(input).val(),
                    type: 'get',
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {
                        console.log(data);
                        return {
                            results: $.map(data, function(obj) {
                                return { id: obj.id, text: obj.name };
                            })
                        };
                    },
                    cache: true
                }
            });
        })

        count_products[id]++;
    }

    function deleteProduct(id, sub_id){
        $("#tr-product-"+id+"-"+sub_id).remove();
    }
</script>


@endpush
