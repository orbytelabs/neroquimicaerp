@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
   <div class="card">
      <div class="border-bottom title-part-padding">
         <h4 class="card-title mb-0">Aprovação solicitação ao Estoque</h4>
      </div>
      <div class="card-body">
         <form autocomplete="off" class="mt-4" novalidate id="form-product_request_approve">
         @csrf
         <input type="hidden" id="stock_requisition_destiny" name="stock_requisition_destiny" value="{{$requesition['stock_requisition_destiny']}}" class="form-control select-products" >
         <div class="mb-3 row">
            <div class="col-md-3">
               <fieldset disabled>
                  <div class="mb-2 form-group">
                     <label for="stock_requisition_requester">Solicitante</label>
                     <input type="text" id="stock_requisition_requester" class="form-control" value="{{$requesition['requester']}}" placeholder= "">
                  </div>
            </div>
            </fieldset>
            <div class="col-md-3">
               <fieldset disabled>
                  <div class="mb-2 form-group">
                     <label for="disabledTextInput">Estoque origem</label>
                     <input type="text"  class="form-control" value="{{$requesition['origin']}}" placeholder= "{{$requesition['origin']}}">
                     <input type="hidden" id="stock_requisition_origin" name="stock_requisition_origin" value="{{$requesition['stock_requisition_origin']}}" class="form-control select-products" >
                  </div>
            </div>
            </fieldset>
            <div class="col-md-3">
               <fieldset disabled>
                  <div class="mb-2 form-group">
                     <label for="disabledTextInput">Estoque Destino</label>
                     <input type="text" class="form-control" value="{{$requesition['destiny']}}" placeholder= "{{$requesition['destiny']}}">
                  </div>
            </div>
            </fieldset>
         </div>
         <div class="mb-3 row">
            <div class="col-md-6 form-group">
               <label>Observações<span class="text-danger"></span></label>
               <div class="controls">
                  <textarea
                     autocomplete="off"
                     type="text"
                     id="stock_requisition_obs"
                     name="stock_requisition_obs"
                     class="form-control "
                     rows="6"
                     value="{{$requesition['stock_requisition_obs']}}"
                     readonly>
                  {{$requesition['stock_requisition_obs']}}
                  </textarea>
               </div>
            </div>
         </div>
         <input type="hidden" id="stock_requisition_requester" name="stock_requisition_requester" value="{{$requesition['stock_requisition_requester']}}">
         <table id="list-products" class="table table-bordered nowrap display">
            <thead>
               <tr>
                  <th class= "col-sm-5">Produto</th>
                  <th class= "col-sm-5">Lote</th>
                  <th class= "col-sm-1">Quantidade Solicitada</th>
                  <th class= "col-sm-1">Quantidade</th>
               </tr>
            </thead>
            <tbody id="table-body">
               @foreach($products as $index => $product)
               <tr id="tr-approve-product-{{$index}}">
                  <td> 
                     <input type="text" value="{{$product['product_name']}}" class="form-control select-products" disabled>
                     <input type="hidden" id="product-{{$index}}" name="id_product[]" value="{{$product['id_product']}}" class="form-control select-products">
                  </td>
                  <td> 
                     <input type="text"  value="{{$product['product_batch_name']}}" class="form-control select-products" disabled>
                     <input type="hidden" id="id_product_batch-{{$index}}" name="id_product_batch[]" value="{{$product['id_product_batch']}}" class="form-control select-products" >
                  </td>
                  <td>
                     <input type="number" class="form-control" aria-label="Quantidade"value ="{{$product['stock_requisition_product_qty']}}" aria-describedby="basic-addon1" disabled>
                  </td>
                  <td >
                     <input type="number" class="form-control" aria-label="Quantidade" id="qtyNew-{{$index}}" name="qtyNew[]" value="{{$product['stock_requisition_product_qty']}}" aria-describedby="basic-addon1" >
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
         <div class="text-xs-right mt-4">
            <button type="submit" class="btn btn-info rounded-pill px-4">
            Salvar
            </button>
            <a href="{{route('stock_request.create')}}">
            <button type="button" class="btn btn-danger rounded-pill px-4">
            Voltar
            </button>
            </a>
         </div>
      </div>
   </div>
</div>
<!-- Modal delete Tipo de produto -->
<div id="modal-delete-approve_product" class="modal fade" tabindex="-1"
   aria-labelledby="danger-header-modalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <input type="hidden" id="modal-delete-request-product-id_approve_product">
         <div class="modal-header modal-colored-header bg-danger text-white">
            <h4 class="modal-title" id="danger-header-modalLabel">Deseja cancelar produto?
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
            <button type="button" onclick="deleteRequest()" class="btn btn-danger font-medium">SIM</button>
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
          ApproveRequest();
        }
      });
    })(window, document, jQuery);
    

    function ApproveRequest(){

        $.ajax({

            url: "{{route('stock_request.approvestore')}}",
            type: "post",
            data: $('#form-product_request_approve').serialize(),

            beforeSend: function() {
            
            }
        }).done(function(msg){

            
            successmsg("Solicitação aprovada!");
            setTimeout(() => {
               window.location.replace("{{route('stock_request.indexrequest')}}")
            }, 500);
           
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel aprovar a solicitação");
            setTimeout(() => {
               window.location.replace("{{route('stock_request.indexrequest')}}")
            }, 500);
          });
        

    }

    function openModalDeleteRequest(id_approve_product){
          $("#modal-delete-approve_product").modal('show');
          $("#modal-delete-request-product-id_approve_product").val(id_approve_product);
        }


    function deleteRequest(){
         
          var id = $("#modal-delete-request-product-id_approve_product").val();
          $.ajax({
            url : "/stock_request/"+ id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-products').DataTable().destroy()
            $("#modal-delete-approve_product").modal('hide');
            successmsg("Produto cancelado!");
            setTimeout(() => {
            }, 500);
           
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel cancelar a solicitação");
          });
        }

</script>

@endpush