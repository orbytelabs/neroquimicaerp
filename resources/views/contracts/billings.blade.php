@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
    <div class="card">
        <div class="border-bottom title-part-padding">
            <h4 class="card-title mb-0">Faturamento de contrato</h4>
        </div>
         <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-contract-expenses">
                @csrf
                <div class="mb-5 row">
                    <div class="col-md-4 form-group">
                      <label>Cliente <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                            autocomplete="off"
                            type="text"
                            name="id_client"
                            id="id_client"
                            class="form-control"
                            value="{{$contracts->name}}"
                            required
                            data-validation-required-message="Esse campo é obrigatório"
                            disabled
                          />
                      </div>
                    </div>
                    <div class="col-md-4 form-group">
                      <label>Valor Mensal <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="value_month_contract"
                          id="value_month_contract"
                          class="form-control"
                          value="{{$contracts->value_month_contract}}"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Vencimento <span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="date"
                              name="contract_expiration"
                              value="{{date_format($contracts->contract_expiration, 'Y-m-d')}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                              readonly
                            />
                        </div>
                    </div>
                </div>
                    <div class="accordion" id="accordionExample">
                        @for($i=1 ; $i <= $qty_months; $i++)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{$i}}" aria-expanded="" aria-controls="collapseOne-{{$i}}">
                                @php $a = date('F/Y', strtotime($contracts->created_at.'+'.$i.' Months')); $a = str_replace('January','Janeiro',$a); @endphp
                                @php $a = str_replace('February','Fevereiro',$a); @endphp
                                @php $a = str_replace('March','Março',$a); @endphp
                                @php $a = str_replace('April','Abril',$a); @endphp
                                @php $a = str_replace('May','Maio',$a); @endphp
                                @php $a = str_replace('June','Junho',$a); @endphp
                                @php $a = str_replace('July','Julho',$a); @endphp
                                @php $a = str_replace('August','Agosto',$a); @endphp
                                @php $a = str_replace('September','Setembro',$a); @endphp
                                @php $a = str_replace('October','Outubro',$a); @endphp
                                @php $a = str_replace('November','Novembro',$a); @endphp
                                @php $a = str_replace('December','Dezembro',$a); @endphp
                                {{$a}}
                               
                                </button>
                            </h2>
                            <div id="collapse-{{$i}}" class="accordion-collapse collapse " aria-labelledby="heading-{{$i}}" data-bs-parent="#accordionExample-{{$i}}">
                                <div class="accordion-body">
                                            <table id="list-expenses-{{$i}}" class="table table-bordered nowrap display">
                                            <thead>
                                                    <tr>
                                                        <th class= "col-sm-3">Despesas</th>
                                                        <th class= "col-sm-2">Lote</th>
                                                        <th class= "col-sm-2">Data</th>
                                                        <th class= "col-sm-2">Valor</th>
                                                        <th>
                                                            <button type="button" id="buttonPlus" class="addProductlist" onclick="AddsProduct({{$i}});"><i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-clipboard-check'></i></button>
                                                            <button type="button" id="buttonPlus" class="addProductlist" onclick="AddService({{$i}});"><i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-clipboard-account'></i></button>
                                                        </th>
                                                    
                                                    </tr>
                                            </thead>
                                            <tbody id="table-body-{{$i}}">
                                                @foreach($expenses as $expense)
                                                    @if($expense['contract_expense_order'] == $i)
                                                        @if($expense['id_product'])
                                             <script>
                                                    document.addEventListener("DOMContentLoaded", function(event) {
                                                        AddsProduct("{{$i}}", "{{$expense['id_product']}}");
                                                    });
                                            </script>
                                                        @else
                                            <script>
                                                    document.addEventListener("DOMContentLoaded", function(event) {
                                                        AddService("{{$i}}","{{$expense['name_expense_service']}}");
                                                    });
                                            </script>
                                                        @endif 
                                                    @endif  
                                                @endforeach
                                           

                                            </tbody>
                                        </table>
                                </div>
                            </div>
                        </div>
                    @endfor
                    <div class="text-xs-right mt-5">
                        <button type="submit" class="btn btn-info rounded-pill px-4">
                            Salvar
                        </button>
                    </div>  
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
          NewExpenses();
        }
      });
    })(window, document, jQuery);
 

    function NewExpenses(){
        
    $.ajax({

        url : "{{route('contracts.billingsStore', $contracts->id_contract)}}",
        type : 'post',
        data: $('#form-contract-expenses').serialize(),

        beforeSend: function(){
            //nothing todo
        }

    })
    .done(function(msg){

        successmsg("despesas salvas com sucesso!! ");
        setTimeout(() => {
            window.location.replace("{{route('contracts.index')}}")
          }, 1500);
    })
    .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg(msg);
    });
    }
   // $(function(){
       var order = 0;
    //});

    function AddsProduct(i=null, value=null){

        if(i)
        {
            order++;
                var html = "";
                    html +=  '<tr id="tr-service-product-'+order+'">' 
                                    +'<td class= "col-sm-3">' 
                                        +'<select id="select-product-'+order+'" name="name_expense[]" class="form-control select-products" data-order="'+order+'" >'
                                            +'<option>Selecionar</option>'
                                        +'</select>'
                                    +' </td>'
                                    +'<td class= "col-sm-2"> '
                                        +' <select id="select-batch-'+order+'" name="batch_expense[]" class="form-control select-batches batch-'+order+'" data-order="'+order+'" onchange="qtyBatch('+order+')">'
                                            +'<option selected>Selecionar</option>'
                                        +'</select>'
                                    +' </td>'
                                    +'<td class= "col-sm-1">'
                                        +'<input type="text" readonly class="form-control-plaintext">'
                                    +'</td>'
                                    +'<td class= "col-sm-1">'
                                        +'<input type="text" readonly class="form-control-plaintext">'
                                    +'</td>'
                                    +'<td>'
                                        +'<a href="javascript:void(0)" onclick="openModalDeleteProductService('+order+')" class="text-danger delete ">'
                                            +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                                        +'</a>'
                                    +'</td>'
                                +' </tr>';

                    $("#table-body-"+i).append(html);

                    $("#select-product-"+order).select2({
                        
                            placeholder: 'Escolha um produto',
                            ajax: {
                            url: '/products/getFeedstock/',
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
                    if(value){
                        setTimeout(() => {
                            $("#select-product-"+order).val(value).trigger('change');
                        }, 500);
                    }
                    
                    $("#select-product-"+order).on('change', function(){
                    $("#select-batch-"+order).select2();

                        $.ajax({

                            url : "/products/getFeedstock/",
                            type: 'get',
                            data: {'_token': "{{csrf_token()}}"},
                            beforeSend : function(){
                                // chamar loading.
                            }
                        })
                            .done(function(data){
                                $("#medium-"+order).val(data['medium']).change();
                                $("#unit-"+order).val(data['product_unit']).change();
                            })
                            .fail(function(jqXHR, textStatus, msg){
                                // chamar função de erro
                                errormsg();
                            });
            });
            load_eventos();
        }
 
    }

    function AddService(i=null,servico=''){
        if(i)
        {
            order++;
            var html = "";
                html +=  '<tr id="tr-service-'+order+'">' 
                                +'<td class= "col-sm-3">'
                                    +'<input type="text" value="'+servico+'" class="form-control qtd qtd-'+order+'" aria-label="Nome do serviço" id="service-'+order+'" name="name_expense_service[]" aria-describedby="basic-addon1">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="text" readonly class="form-control-plaintext">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="date"  class="form-control date-service"  name="date_expense[]"  id="date-service-'+order+'">'
                                +'</td>'
                                +'<td class= "col-sm-2">'
                                    +'<input type="number"  class="form-control service_value" name="value[]" id="service_value-'+order+'" data-ordem="'+order+'">'
                                +'</td>'
                                +'<td>'
                                    +'<a href="javascript:void(0)" onclick="openModalDeleteProduct-service('+order+')" class="text-danger delete ">'
                                        +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                                    +'</a>'
                                +'</td>'
                            +' </tr>';

                $("#table-body-"+i).append(html);

                load_eventos(); 
        }      
    }



    function openModalDeleteProductService(id_service_product){
          $("#modal-delete-service_product").modal('show');
          $("#modal-delete-service-product-id_service_product").val(id_service_product);
        }

    function deleteRow(){

       id = $("#modal-delete-service-product-id_service_product").val();
        $("#modal-delete-service_product").modal('hide');

      $("#tr-service-product-"+id).remove();
      
    }

    function load_eventos(){
        $(".service_value, .qtd-service").on("keyup change",function(e){
            calcularSubtotal(this);
        });
    }


    load_eventos();
</script>

@endpush