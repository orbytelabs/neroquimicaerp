@extends('layouts.layout')
@push('css')

@endpush
@section('content')
<div class="col-12 mx-2">
  <div class="card">
    <div class="border-bottom title-part-padding">
      <h4 class="card-title mb-0">Nova Solicitação de compra</h4>
    </div>
    <div class="card-body">
      <form autocomplete="off" class="mt-4" novalidate id="form-create-purchase_request">
        @csrf

        <div class="mb-3 row">
            <div class="col-md-2 form-group">
                <label>Data Limite <span class="text-danger">*</span></label>
                <div class="controls">
                    <input
                        autocomplete="off"
                        type="date"
                        id="purchase_request_maxdate"
                        name="purchase_request_maxdate"
                        class="form-control "
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                    />
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3 form-group">
                    <label>Comprador <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="select-user_id" name="purchase_request_buyer" class="form-control">
                            <option selected value="0">Selecionar</option>
                            @foreach($users as $user)
                                <option value="{{$user->id_user}}">{{$user->user_f_name." ".$user->user_s_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3 form-group">
                    <label>Estoque <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="select-id_stock" name="id_stock" class="form-control">
                            <option selected value="0">Selecionar</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3 form-group">
                    <label>Motivo da compra <span class="text-danger">*</span></label>
                    <div class="controls">
                        <select id="select-id_purchase_reason" name="id_purchase_reason" class="form-control">
                            <option selected value="0">Selecionar</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mt-3" id="div-new-products" style="display:none ;">
              <div class="col-md-12">
                  <table class="table table-striped table-bordered no-wrap">
                      <thead>
                          <tr>
                              <th class="col-md-5">Produto</th>
                              <th class="col-md-5">Quantidade</th>
                              <th class="col-md-1">UN</th>
                              <th>
                                  <a href="javascript:void(0)" onclick="newProduct();"  class="btn btn-sm btn-outline-secondary delete ms-2">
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
        <div class="text-xs-right">
          <button type="submit" class="btn btn-info rounded-pill px-4">
            Salvar
          </button>
          <a href="{{route('purchase_request.index')}}">
            <button type="button" class="btn btn-danger rounded-pill px-4">
              Cancelar
            </button>
          </a>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Modal delete product -->
<div id="modal-delete-product" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-product-id_product">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar produto da solicitação
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um produto da solicitação, todos os dados atrelados a ela serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
              <button type="button" onclick="deleteProduct()" class="btn btn-danger font-medium">SIM</button>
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
                    create();
                }
            });
        })(window, document, jQuery);

        $(function(){
            $("#select-user_id").select2();
            $("#select-id_purchase_reason").on('change', function(){
               
                count = 0
                $("#div-new-products").show()
                $("#new-product-button").show();
             
            })

            // $("#purchase_request_maxdate").inputmask("99/99/9999");  //static mask

            $('#purchase_request_maxdate').on('change', function(){
                var agora = new Date();
                var escolhida = new Date(this.value);
                
                if (escolhida < agora){
                    this.value = [agora.getFullYear(),
                    agora.getMonth() + 1,
                    agora.getDate()].map(v => v < 10 ? '0' + v : v).join('-');
                }
            });

            $("#select-id_stock").select2({
                placeholder: 'Escolha o estoque',
                // minimumInputLength: 1,
                ajax: {
                    url: '{{route("stocks.getByUserPermissionToPurchaseRequest")}}',
                    type: 'get',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function (data) {
                        global_data = data;
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
            })

            $("#select-id_purchase_reason").select2({
                placeholder: 'Escolha o estoque',
                // minimumInputLength: 1,
                ajax: {
                    url: '{{route("purchase_reason.getToSelect")}}',
                    type: 'get',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function (data) {
                        global_data = data;
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
            })
        })
      
        function create(){
            $.ajax({
                url : "{{route('purchase_request.store')}}",
                type : 'post',
                data : $("#form-create-purchase_request").serialize(),
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(msg){
                // chamar função de acerto.
                successmsg("Solicitação cadastrada com sucesso!!!");
                setTimeout(() => {
                    window.location.replace("{{route('purchase_request.index')}}")
                }, 1500);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        }

        function newProduct(){
            err = 0;
            if($("#select-user_id").val() < 1){
                    
                    err = 1

                }

                if($("#select-id_stock").val() < 1){

                    err = 1

                }

                if($("#purchase_request_maxdate").val() == ''){

                    err = 1

                }

                if(err == 0){
                    var html = "";
                    var stock_id = $("#select-id_stock").val();

                    html += '<tr id="tr-product-'+count+'">'
                            +'<td class="col-md-5">'
                                +'<select data-id="'+count+'" id="select-product_id-'+count+'" name="product_id[]" class="form-control select-stock_id">'
                                +"<option selected value=''>Selecione</option>"
                                +'</select>'
                            +'</td>'
                            +'<td class="col-md-5">'
                                +'<input id="product_quantity-'+count+'" type="number" step="0.000001" name="quantity[]" class="form-control">'
                            +'</td>'
                            +'<td class="col-md-1">'
                                +'<input id="product_unity-'+count+'" type="text" class="form-control" disabled>'
                            +'</td>'
                            +'<td>'
                            +"<a href='javascript:void(0)' onclick='openModalDeleteProduct("+count+")' class='text-danger delete'>"
                            +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                            +"</a>"
                            +'</td>'
                        +'</tr>';

                    $("#table-body").append(html)
                    $("#select-product_id-"+count).select2({
                        placeholder: 'Escolha um produto',
                        ajax: {
                            url: '/products/getByStockPermission/'+stock_id,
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

                    $("#select-product_id-"+count).on('change', function(){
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

                    count++;
            }else{
                errormsg('Você não selecionou todos os campos. Para adicionar um produto é necessário o preenchimento de todos os campos.');
            }
            
        }

        function openModalDeleteProduct(product_id){
            $("#modal-delete-product").modal('show');
            $("#modal-delete-product-id_product").val(product_id);
        }

        function deleteProduct(){
            $id = $("#modal-delete-product-id_product").val();
            $("#modal-delete-product").modal('hide');

            $("#tr-product-"+$id).remove();
        }

    </script>
@endpush
