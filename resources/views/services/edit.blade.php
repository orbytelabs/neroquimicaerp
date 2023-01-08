@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
    <div class="card">
        <div class="border-bottom title-part-padding">
            <h4 class="card-title mb-0">Nova Serviço</h4>
        </div>
         <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-services">
                                     @csrf
                                     <div class="mb-3 row">
                                            <div class="col-md-3">
                                                <div class="mb-2 form-group">
                                                    <label for="disabledTextInput">Informe o serviço</label>
                                                    <input type="text" id="service_name" class="form-control" value="{{$services->service_name}}" name= "service_name">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-2 form-group">
                                                    <label for="disabledTextInput">Lucro (%)</label>
                                                    <input type="text" id="service_percentage" class="form-control" value="{{$services->service_percentage}}" name= "service_percentage">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-2 form-group">
                                                    <label for="disabledTextInput">Imposto</label>
                                                    <input type="text" id="service_taxes" class="form-control" value="{{$services->service_taxes}}" name= "service_taxes">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-2 form-group">
                                                    <label for="disabledTextInput">INSS</label>
                                                    <input type="text" id="service_inss" class="form-control" value="{{$services->service_inss}}" name= "service_inss">
                                                </div>
                                            </div>
                                      </div>
                                     <div class="mb-3 row">
                                            <div class="col-md-12 form-group">
                                                <label>Descrição do serviço<span class="text-danger"></span></label>
                                                <div class="controls">
                                                    <textarea
                                                        autocomplete="off"
                                                        type="text"
                                                        id="service_description"
                                                        value="{{$services->service_description}}"   
                                                        name="service_description"
                                                        class="form-control "
                                                        rows="4"
                                                    >{{$services->service_description}}</textarea>
                                                </div>
                                            </div>
                                     </div>
                                            <table id="list-service_expenses" class="table table-bordered nowrap display">
                                            <thead>
                                                <tr>
                                                    <th class= "col-sm-3">Despesas</th>
                                                    <th class= "col-sm-1">Quantidade</th>
                                                    <th class= "col-sm-2">UN</th>
                                                    <th class= "col-sm-2">Preço</th>
                                                    <th class= "col-sm-2">Total</th>
                                                    <th>
                                                        <button type="button" id="buttonPlus" class="addProductlist" onclick="AddProduct();"><i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-clipboard-check'></i></button>
                                                        <button type="button" id="buttonPlus" class="addProductlist" onclick="AddService();"><i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-clipboard-account'></i></button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-body-service">
                                                @foreach($expenses as $index => $data)
                                                        @if (!$data['service_expense_name'] == "")  
                                                        <tr id="tr-services-expense-{{$index}}">
                                                                    <td>
                                                                        <input type="text"  id="service-{{$index}}" name="service_expense_name[]" value="{{$data['service_expense_name']}}" class="form-control">
                                                                    </td>
                                                                    <td> 
                                                                        <input type="number"  id="quantidade-{{$index}}" onkeyup="calc({{$index}})" value="{{$data['service_expense_qty']}}" name="service_expense_qty[]"class="form-control" >
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control" id="unit-{{$index}}"aria-label="Unidade" name ="service_expense_unit[]" value="{{$data['service_expense_unit']}}" aria-describedby="basic-addon1" >
                                                                    </td>
                                                                    <td >
                                                                        <input type="text" class="form-control" aria-label="Preco media" id="medium-{{$index}}" name="service_expense_medium[]" value="{{$data['service_expense_medium']}}" aria-describedby="basic-addon1" >
                                                                    </td>
                                                                    <td >
                                                                        <input type="text" class="form-control" aria-label="Total" id="total-{{$index}}" name="service_expense_total[]" value="{{$data['service_expense_total']}}" aria-describedby="basic-addon1" readonly>
                                                                    </td>
                                                        </tr>
                                                        @elseif(!$data['products'] == "")
                                                        <tr id="tr-services-products-{{$index}}">
                                                            <td>
                                                                <select id="select-products-{{$index}}" name="products[]" onchange="getProduct({{$index}})" class="form-control select-products" >
                                                                        <option selected value="{{$data['id_product']}}">{{$data['products']}}</option>
                                                                </select>
                                                            </td>
                                                            <td> 
                                                                <input type="number"  id="quantidade-{{$index}}" onkeyup="calc({{$index}})" value="{{$data['service_expense_qty']}}" name="pservice_expense_qty[]"class="form-control" >
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" id="unit-{{$index}}"aria-label="Unidade" name ="pservice_expense_unit[]" value="{{$data['service_expense_unit']}}" aria-describedby="basic-addon1" >
                                                            </td>
                                                            <td >
                                                                <input type="text" class="form-control" aria-label="Preco media" id="medium-{{$index}}" name="pservice_expense_medium[]" value="{{$data['service_expense_medium']}}" aria-describedby="basic-addon1" >
                                                            </td>
                                                            <td >
                                                                <input type="text" class="form-control" aria-label="Total" id="total-{{$index}}" name="pservice_expense_total[]" value="{{$data['service_expense_total']}}" aria-describedby="basic-addon1" readonly>
                                                            </td>
                                                        </tr>

                                                        @endif
                                                    @endforeach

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
<div id="modal-delete-service_product" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-service-product-id_service_product">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deseja excluir o produto da lista ?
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
                <button type="button" onclick="deleteProductRow()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal delete Serviços -->
<div id="modal-delete-service" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-service-product-id_service">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deseja excluir o serviço da lista ?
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
                <button type="button" onclick="deleteServiceRow()" class="btn btn-danger font-medium">SIM</button>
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
          NewSevices();
        }
      });
    })(window, document, jQuery);
 

    function NewSevices(){
        
    $.ajax({

        url : "{{route('services.store')}}",
        type : "POST",
        data: $('#form-services').serialize(),

        beforeSend: function(){
            //nothing todo
        }

    })
    .done(function(msg){

        successmsg("Serviço feito com sucesso!! ");
        setTimeout(() => {
            window.location.replace("{{route('services.create')}}")
          }, 1500);
    })
    .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg(msg);
    });
    }
    $(function(){

        order = {{count($expenses)}};

        $(".select-products").select2({
        placeholder: 'Escolha um produto',
        ajax: {
          url: '{{route("services.getServiceFeedstock")}}',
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
    });



    function AddProduct(){
      var html = "";
                html +=  '<tr id="tr-service-product-'+order+'">' 
                                +'<td class= "col-sm-3">' 
                                    +'<select id="select-product-'+order+'" name="products[]" onchange="getProduct('+order+')" class="form-control" data-order="'+order+'" >'
                                        +'<option selected>Selecionar</option>'
                                    +'</select>'
                                +' </td>'
                                +'<td class= "col-sm-1">'
                                    +'<input type="number" class="form-control qtd qtd-'+order+'" name="pservice_expense_qty[]" aria-label="Quantidade" onkeyup="calc('+order+')" id="quantidade-'+order+'" name="stock_requisition_product_qty[]" aria-describedby="basic-addon1">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="text" readonly class="form-control-plaintext unit"  value="" name="pservice_expense_unit[]"  id="unit-'+order+'" value="" >'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="text" readonly class="form-control-plaintext medium " name="pservice_expense_medium[]" value="" id="medium-'+order+'" >'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="text" readonly class="form-control-plaintext subtotal" name="pservice_expense_total[]" id="total-'+order+'" >'
                                +'</td>'
                                +'<td>'
                                    +'<a href="javascript:void(0)" onclick="openModalDeleteProductService('+order+')" class="text-danger delete ">'
                                        +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                                    +'</a>'
                                +'</td>'
                            +' </tr>';

                $("#table-body-service").append(html);
                
                $("#select-product-"+order).select2({
                    
                    placeholder: 'Escolha um produto',
                    ajax: {
                    url: '/services/getServiceFeedstock/',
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
      load_eventos();
    }

    function AddService(){
      var html = "";
            html = "";
                html +=  '<tr id="tr-service-'+order+'">' 
                                +'<td class= "col-sm-3">'
                                    +'<input type="text" class="form-control" aria-label="Nome do serviço" id="service-'+order+'" name="service_manual[]" aria-describedby="basic-addon1">'
                                +'</td>'
                                +'<td class= "col-sm-1">'
                                    +'<input type="number" class="form-control qtd-service qtd-'+order+'" aria-label="Quantidade" id="service_qty-'+order+'" name="service_manual_qty[]" aria-describedby="basic-addon1">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="text"  class="form-control unit-service"  name="unit_service_manual[]"  id="unit-service-'+order+'">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="number"  class="form-control service_value" name="service_manual_value[]" id="service_value-'+order+'">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="number"  class="form-control-plaintext total "  id="subtotal-'+order+'" name="service_manual_total[]" disabled>'
                                +'</td>'
                                +'<td>'
                                    +'<a href="javascript:void(0)" onclick="openModalDeleteservice('+order+')" class="text-danger delete ">'
                                        +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                                    +'</a>'
                                +'</td>'
                            +' </tr>';

                $("#table-body-service").append(html);
                

      order++;
      load_eventos();

    }

    function load_eventos(){
        $(".service_value, .qtd-service").on("keyup change",function(e){
            calcularSubtotal(this);
        });
    }


    function openModalDeleteProductService(id_service_product){
          $("#modal-delete-service_product").modal('show');
          $("#modal-delete-service-product-id_service_product").val(id_service_product);
        }

    function deleteProductRow(){

       id = $("#modal-delete-service-product-id_service_product").val();
        $("#modal-delete-service_product").modal('hide');

      $("#tr-service-product-"+id).remove();
      
    }

    function openModalDeleteservice(id_service){
          $("#modal-delete-service").modal('show');
          $("#modal-delete-service-product-id_service").val(id_service);
        }

    function deleteServiceRow(){

        id = $("#modal-delete-service-product-id_service").val();
        $("#modal-delete-service").modal('hide');

        $("#tr-service-"+id).remove();

    }
    function removeCifrao(val='R$ 0,00'){
        return val.toString().replace('R$','').replace(',','.').replace(' ','');
    }
    function calcularSubtotal(ele){
        let ordem = $(ele).data("ordem");
        var preco= $("#service_value-"+ordem).val();
        var qtd= $("#service_qty-"+ordem).val();
        

       $("#subtotal-"+ordem).val(removeCifrao(Moeda(preco * qtd)));
    }
    
    function Moeda(val=0,cifrao=true){
        //val= parseFloat(val).toFixed(2);
       // val= parseFloat(val);
        if(cifrao){
            return val.toLocaleString('pt-br',{style: 'currency', currency: 'BRL', minimumFractionDigits: 2, maximumFractionDigits: 2});
        }else{
            //sem R$
            return val.toLocaleString('pt-br', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        } 
    }

    function getProduct(select){
        id = $('#select-product-'+select).val()
        console.log('select-product-'+select);
        $.ajax({
        url : "/products/"+id+"/show",
        type : 'get',
        data:{'_token': "{{csrf_token()}}"},
        beforeSend: function(){
            //nothing todo
        }

        })
        .done(function(data){
            $('#unit-'+select).val(data.product_unit)
            $('#medium-'+select).val(data.preco_medio)
        })
        .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg(msg);
        });
    }

    function calc(campo){
        qtd = $('#quantidade-'+campo).val()
        preco = $('#medium-'+campo).val().replace("R$ ", "").replace(",",".")
        $('#total-'+campo).val('R$ '+(qtd*preco).toFixed(2))
        console.log(qtd)
        console.log(preco)
        console.log('R$ '+(qtd*preco))
    }
</script>

@endpush