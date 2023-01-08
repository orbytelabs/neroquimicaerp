@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
    <div class="card">
        <div class="border-bottom title-part-padding">
            <h4 class="card-title mb-0">Nova Solicitação ao Estoque</h4>
        </div>
         <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-product_request">
                                     @csrf
                                        <div class="mb-3 row">
                                            <div class="col-md-3">
                                            <fieldset disabled>
                                                <div class="mb-2 form-group">
                                                    <label for="disabledTextInput">Usuario</label>
                                                    <input type="text" id="disabledTextInput" class="form-control" placeholder= "{{Auth::user()->user_f_name}} {{Auth::user()->user_s_name}}">
                                                </div>
                                            </fieldset>
                                            </div>

                                            <div class="col-md-3">
                                                    <div class="mb-2 form-group">
                                                        <label>Estoque origem <span class="text-danger">*</span></label>
                                                        <div class="controls">
                                                            <select id="select-stock_requisition_origin" name="stock_requisition_origin" class="form-control">
                                                                <option selected>Selecionar</option>
                                                                @foreach($stocks as $stock)
                                                                    @if($stock->id_stock > 3)
                                                                        <option value="{{$stock->id_stock}}">{{$stock->stock_name}}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-3">
                                                    <div class="mb-2 form-group">
                                                        <label>Estoque destino <span class="text-danger">*</span></label>
                                                        <div class="controls">
                                                            <select id="select-stock_requisition_destiny" name="stock_requisition_destiny" class="form-control">
                                                            <option selected>Selecionar</option>
                                                            @foreach($stocks as $stock)
                                                                    @if($stock->id_stock > 3)
                                                                        <option value="{{$stock->id_stock}}">{{$stock->stock_name}}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                                <div class="col-md-3 form-group">
                                                        <label>Data</label>
                                                            <div class="controls">
                                                                <input
                                                                    autocomplete="off"
                                                                    type="datetime-local"
                                                                    id="data_request"
                                                                    name="data_request"
                                                                    class="form-control "
                                                                    required
                                                                    data-validation-required-message="Esse campo é obrigatório"
                                                                    value ="{{date('Y-m-d')}}T{{date('H:i:s')}}"
                                                                    disabled
                                                                />
                                                            </div>
                                                </div>
                                        </div>

                                        <div class="mb-3 row">
                                            
                                            <div class="col-md-12 form-group">
                                                <label>Observações<span class="text-danger"></span></label>
                                                <div class="controls">
                                                    <textarea
                                                        autocomplete="off"
                                                        type="text"
                                                        id="stock_requisition_obs"
                                                        name="stock_requisition_obs"
                                                        class="form-control "
                                                        rows="4"
                                                    ></textarea>
                                                </div>
                                            </div>


                                        </div>
                                        <table id="list-products" class="table table-bordered nowrap display">
                                            <thead>
                                                <tr>
                                                    <th>Produto</th>
                                                    <th>Lote</th>
                                                    <th>Quantidade</th>
                                                    <th>UN</th>
                                                    <th>Disponivel</th>
                                                    <th><button type="button" id="buttonPlus" class="btn btn-outline-dark addProductlist" onclick="AddsProduct()" disabled >+</button></th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body">
                                                    

                                            </tbody>
                                            </table>

                                        
                                        <div class="text-xs-right mt-4">
                                            <button type="submit" class="btn btn-info rounded-pill px-4">
                                                Salvar
                                            </button>
                                        </div>  
                                        
        </div>
    </div>
</div>
</form>

<!-- Modal delete Tipo de produto -->
<div id="modal-delete-request_product" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-request-product-id_request_product">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deseja apagar o item ?
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteRow()" class="btn btn-danger font-medium">SIM</button>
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
<!-- mask cpf -->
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
      $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
        preventSubmit: true,
        submitSuccess: function($form, event){
          event.preventDefault();
          NewRequestProduct();
        }
      });
    })(window, document, jQuery);
 

    function NewRequestProduct(){
        
    $.ajax({

        url : "{{route('stock_request.store')}}",
        type : "POST",
        data: $('#form-product_request').serialize(),

        beforeSend: function(){
            //nothing todo
        }

    })
    .done(function(msg){

        successmsg("Solicitação feita com sucesso!! ");
        setTimeout(() => {
            window.location.replace("{{route('stock_request.create')}}")
          }, 1500);
    })
    .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg(msg);
    });
    }
    $(function(){
        
        $("#select-stock_requisition_origin").select2();
        $("#select-stock_requisition_destiny").select2();

        $("#select-stock_requisition_destiny" ).on('change', function(){
        $('#buttonPlus').prop('disabled', false);

        })

      $("#select-stock_requisition_origin" ).on('change', function(){
        $('#update').prop('disabled', true);
        var $id = $(this).val();
        order =0;
        $.ajax({
          url : "/stock_request/stock_product/"+$id+"/getStockProduct",
          type : 'get',
          data : {'_token': "{{csrf_token()}}"},
          beforeSend : function(){
            // chamar loading.
        }
        })
        .done(function(data){
            
          console.log(data);
              
          $(".select-products").html(data);
          $(".select-products").select2(); 

        
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      })
    })

function selectLotes(order){

    var idProduct = $("#select-product-"+order).val();

    $.ajax({

        url : "/stock_request/stock_product/"+idProduct+"/getBatch",
        type: 'get',
        data: {
            '_token': "{{csrf_token()}}",
            'stock' : $("#select-stock_requisition_origin").val()
        },
        beforeSend : function(){
            // chamar loading.
        }
    })
    .done(function(data){
        console.log(data);
        $("#select-batch-"+order).html(data);
        $("#select-batch-"+order).select2(); 
    })
    .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg();
    });
}
function qtyBatch(order){
    let qtd=  $('#select-batch-'+order).find(':selected').attr('qtd')
    let unit=  $('#select-batch-'+order).find(':selected').attr('unit')
    console.log(unit);
    console.log(qtd);
    $('#qty-stock-'+order).val(qtd+' '+ unit);
    $('#unit-'+order).val(unit);
    $('#quantidade-'+order).attr('max', qtd);
}


function AddsProduct(){


   

    var id = $("#select-stock_requisition_origin").val();
      var html = "";
      
      html +=  '<tr id="tr-request-product-'+order+'">' 
                    +'<td class= "col-sm-3">' 
                        +'<select id="select-product-'+order+'" name="products[]" class="form-control select-products" data-order="'+order+'" onchange="selectLotes('+order+')">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +' </td>'
                    +'<td class= "col-sm-3"> '
                        +' <select id="select-batch-'+order+'" name="batches[]" class="form-control select-batches batch-'+order+'" data-order="'+order+'" onchange="qtyBatch('+order+')">'
                            +'<option selected>Selecionar</option>'
                        +'</select>'
                    +' </td>'
                    +'<td class= "col-sm-1">'
                        +'<input type="number" class="form-control qtd qtd-'+order+'" aria-label="Quantidade" id="quantidade-'+order+'" name="stock_requisition_product_qty[]" aria-describedby="basic-addon1">'
                    +'</td>'
                    +'<td class= "col-sm-2">'
                        +'<input type="text" readonly class="form-control-plaintext unit "  id="unit-'+order+'" disabled>'
                    +'</td>'
                    +'<td class= "col-sm-2">'
                        +'<input type="text" readonly class="form-control-plaintext stock " id="qty-stock-'+order+'" disabled>'
                    +'</td>'
                    +'<td>'
                        +'<a href="javascript:void(0)" onclick="openModalDeleteRequest('+order+')" class="text-danger delete ">'
                             +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                        +'</a>'
                    +'</td>'
                +' </tr>';

      $("#table-body").append(html);
      $("#select-product-"+order).select2({
        placeholder: 'Escolha um produto',
        ajax: {
          url: "/stock_request/stock_product/"+id+"/getStockProduct",
          type: 'get',
          dataType: 'json',
          data:{'_token': "{{csrf_token()}}"},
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

      order++;
    }

    function openModalDeleteRequest(id_request_product){
          $("#modal-delete-request_product").modal('show');
          $("#modal-delete-request-product-id_request_product").val(id_request_product);
        }

    function deleteRow(){

       id = $("#modal-delete-request-product-id_request_product").val();
        $("#modal-delete-request_product").modal('hide');

      $("#tr-request-product-"+id).remove();
      
    }

</script>

@endpush