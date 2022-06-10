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
          <h4 class="card-title">Gerar orçamento para compra de produtos</h4>
        </div>
        <div class="row">
            <form autocomplete="off" class="mt-4" novalidate id="form-purchase_budget">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3 form-group">
                            <label>Fornecedor<span class="text-danger">*</span></label>
                            <div class="controls">
                                <select id="select-provider_id" class="form-control">
                                    <option value="" selected>Selecionar</option>
                                    @foreach($providers as $provider)
                                        <option value="{{$provider->id_provider}}">{{$provider->provider_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button style="margin-top: 24px" id="new-provider-button" type="button" onclick="newProvider();" class="btn btn-success rounded-pill px-4">Adicionar</button>
                    </div>
                </div>
                <div id="div-new-provider">
                    
                </div>
                <div id="div-justify" class="mt-2" style="display: none">
                    <label>Justificativa</label>
                    <textarea class="form-control" id="textarea-justify" name="justify"></textarea>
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

<!-- Modal delete product -->
<div id="modal-delete-product" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar produto
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao seguir com a ação, o produto sera retirado do orçamento.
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

<!-- Modal delete provider -->
<div id="modal-delete-provider" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Fornecedor
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao seguir com a ação, o fornecedor sera retirado do orçamento.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
              <button type="button" onclick="deleteProvider()" class="btn btn-danger font-medium">SIM</button>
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

<script>
    !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
            event.preventDefault();
            createPurchaseBudget();
            }
        });
    })(window, document, jQuery);

    $(function(){
        count_provider = 0;
        count_product = [];
        $("#select-provider_id").select2();

    });

    function createPurchaseBudget(){
        if(count_provider < 3 && $("#textarea-justify").val() == ''){
            alert("favor preencher o motivo de ter menos de 3 fornecedores.")
            $("#div-justify").show();

            return false;
        }

        $.ajax({
            url : "{{route('purchase_budget.store', $purchase_request_id)}}",
            type : 'post',
            data : $("#form-purchase_budget").serialize(),
            beforeSend : function(){
            // chamar loading.
            }
        })
        .done(function(msg){
            // chamar função de acerto.
            successmsg("Orçamento criado com sucesso!!!");
            setTimeout(() => {
            window.location.replace("{{route('purchase_budget.index')}}")
            }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

    function newProvider(){
        var $id_provider = $("#select-provider_id").val();
        var $provider_name = $('#select-provider_id :selected').text()
        var html = "";

        if($id_provider == "")
            return false;

        count_product[count_provider] = 0;

        html += '<div id="div-provider-'+count_provider+'" class="custom-card mb-2">'
                    +'<div class="row">'
                        +'<input id="id_provider-'+count_provider+'" type="hidden" name="id_provider[]" value="'+$id_provider+'">'
                        +'<h4>Fornecedor: '+$provider_name
                            +'<a href="javascript:void(0)" onclick="openModalDeleteProvider('+count_provider+')" class="text-danger delete ms-2">'
                                +'<i style="font-size: 21px;" class="mdi mdi-delete"></i>'
                            +'</a>'
                        +'</h4>'
                        +'<div class="col-md-3">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Tempo de entrega <span class="text-danger">*</span></label>'
                                +'<div class="controls">'
                                    +'<input class="form-control" type="number" name="purchase_budget_deliverytime[]">'
                                +'</div>'
                            +'</div>'
                        +'</div>'
                        +'<div class="col-md-3">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Data limite <span class="text-danger">*</span></label>'
                                +'<div class="controls">'
                                    +'<input type="date" class="form-control" id="purchase_budget_maxdate-'+count_provider+'" name="purchase_budget_maxdate[]">'
                                +'</div>'
                            +'</div>'
                        +'</div>'
                        +'<div class="col-md-2">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Frete <span class="text-danger">*</span></label>'
                                +'<div class="controls">'
                                    +'<input class="form-control" name="purchase_budget_shippingprice[]">'
                                +'</div>'
                            +'</div>'
                        +'</div>'

                        +'<div class="col-md-4">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Termo de pag. <span class="text-danger">*</span></label>'
                                +'<div class="controls">'
                                    +'<input class="form-control" name="purchase_budget_paymentterm[]">'
                                +'</div>'
                            +'</div>'
                        +'</div>'

                        +'<div class="col-md-2">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Metodo de pag. <span class="text-danger">*</span></label>'
                                +'<div class="controls">'
                                    +'<select data-id="'+count_provider+'" id="purchase_budget_paymentmethod-'+count_provider+'" name="purchase_budget_paymentmethod[]" class="form-control">'
                                        +'<option selected>Selecionar</option>'
                                        +'<option value="1">Cartão</option>'
                                        +'<option value="2">Boleto</option>'
                                        +'<option value="3">Dinheiro</option>'
                                        +'<option value="4">PIX</option>'
                                        +'<option value="5">TED</option>'
                                        +'<option value="6">Cheque</option>'
                                    +'</select>'
                                +'</div>'
                            +'</div>'
                        +'</div>'
                        +'<div class="col-md-10 row" style="display:none;" id="div-bank-'+count_provider+'">'
                            +'<div class="col-md-4">'
                                +'<div class="mb-3 form-group">'
                                    +'<label>Banco <span class="text-danger">*</span></label>'
                                    +'<div class="controls">'
                                        +'<input class="form-control" name="purchase_budget_paymentbank[]">'
                                    +'</div>'
                                +'</div>'
                            +'</div>'

                            +'<div class="col-md-4">'
                                +'<div class="mb-3 form-group">'
                                    +'<label>Agência <span class="text-danger">*</span></label>'
                                    +'<div class="controls">'
                                        +'<input class="form-control" type="number" name="purchase_budget_paymentagency[]">'
                                    +'</div>'
                                +'</div>'
                            +'</div>'

                            +'<div class="col-md-4">'
                                +'<div class="mb-3 form-group">'
                                    +'<label>Conta <span class="text-danger">*</span></label>'
                                    +'<div class="controls">'
                                        +'<input class="form-control" type="number" name="purchase_budget_paymentaccount[]">'
                                    +'</div>'
                                +'</div>'
                            +'</div>'
                        +'</div>'
                    +'</div>'
                    +'<button type="button" onclick="newProduct('+count_provider+');" class="btn btn-success rounded-pill px-4">'
                        +'Adicionar Produto'
                    +'</button>'
                    +'<div id="div-provider-products-'+count_provider+'" class="mt-3 row">'
                        +'<h4>Produtos:</h4>'
                        +'<div class="col-md-6" id="div-product-'+count_provider+'-'+count_product[count_provider]+'">'
                            +'<div class="row">'
                                +'<div class="col-md-4">'
                                    +'<div class="mb-3 form-group">'
                                        +'<label>Produto</label>'
                                        +'<div class="controls">'
                                            +'<select id="id_product-'+count_provider+'-'+count_product[count_provider]+'" name="id_product['+count_provider+'][]" class="form-control">'
                                                +'<option selected>Selecionar</option>'
                                            +'</select>'
                                        +'</div>'
                                    +'</div>'
                                +'</div>'

                                +'<div class="col-md-3">'
                                    +'<div class="mb-3 form-group">'
                                        +'<label>Preço</label>'
                                        +'<div class="controls">'
                                            +'<input class="form-control" name="price['+count_provider+'][]">'
                                        +'</div>'
                                    +'</div>'
                                +'</div>'

                                +'<div class="col-md-3">'
                                    +'<div class="mb-3 form-group">'
                                        +'<label>Quantidade</label>'
                                        +'<div class="controls">'
                                            +'<input type="number" class="form-control" name="quantity['+count_provider+'][]">'
                                        +'</div>'
                                    +'</div>'
                                +'</div>'

                                +'<div class="col-md-2">'
                                    +'<a href="javascript:void(0)" onclick="openModalDeleteProduct('+count_provider+', '+count_product[count_provider]+')" class="text-danger delete ms-2">'
                                    +'<i style="bottom: 0; display: block; font-size: 23px;" class="mdi mdi-delete"></i>'
                                    +'</a>'
                                +'</div>'
                            +'</div>'
                        +'</div>'
                    +'</div>'
                +'</div>'

        $("#div-new-provider").append(html);
        $("#purchase_budget_paymentmethod-"+count_provider).select2();

        $("#id_product-"+count_provider+"-"+count_product[count_provider]).select2({
            placeholder: 'Escolha um produto',
            ajax: {
            url: '{{route("products.getByPurchaseRequest", $purchase_request_id)}}',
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

        $("#purchase_budget_paymentmethod-"+count_provider).on('change', function(){
            var method = $(this).val();
            var $id = $(this).data('id');
            
            if(method == 1 || method == 5){
                $("#div-bank-"+$id).show(300)
            }
            else{
                $("#div-bank-"+$id).hide(300)
            }
        })

        $('#purchase_budget_maxdate-'+count_provider).on('change', function(){
            var agora = new Date();
            var escolhida = new Date(this.value);

            if (escolhida < agora){
                this.value = [agora.getFullYear(),
                agora.getMonth() + 1,
                agora.getDate()].map(v => v < 10 ? '0' + v : v).join('-');
            }
        });

        count_product[count_provider] += 1;
        count_provider++;
    }

    function newProduct(provider){
        var html = "";

        html =  '<div class="col-md-6" id="div-product-'+provider+'-'+count_product[provider]+'">'
                    +'<div class="row">'
                        +'<div class="col-md-4">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Produto</label>'
                                +'<div class="controls">'
                                    +'<select id="id_product-'+provider+'-'+count_product[provider]+'" name="id_product['+provider+'][]" class="form-control">'
                                        +'<option selected>Selecionar</option>'
                                    +'</select>'
                                +'</div>'
                            +'</div>'
                        +'</div>'

                        +'<div class="col-md-3">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Preço</label>'
                                +'<div class="controls">'
                                    +'<input class="form-control" name="price['+provider+'][]">'
                                +'</div>'
                            +'</div>'
                        +'</div>'

                        +'<div class="col-md-3">'
                            +'<div class="mb-3 form-group">'
                                +'<label>Quantidade</label>'
                                +'<div class="controls">'
                                    +'<input type="number" class="form-control" name="quantity['+provider+'][]">'
                                +'</div>'
                            +'</div>'
                        +'</div>'

                        +'<div class="col-md-2">'
                            +'<a href="javascript:void(0)" onclick="openModalDeleteProduct('+provider+', '+count_product[provider]+')" class="text-danger delete ms-2">'
                            +'<i style="bottom: 0; display: block; font-size: 23px;" class="mdi mdi-delete"></i>'
                            +'</a>'
                        +'</div>'
                    +'</div>'
                +'</div>'

        $("#div-provider-products-"+provider).append(html);
        $("#id_product-"+provider+"-"+count_product[provider]).select2({
            placeholder: 'Escolha um produto',
            ajax: {
            url: '{{route("products.getByPurchaseRequest", $purchase_request_id)}}',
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

        count_product[provider] += 1;
    }

    function openModalDeleteProduct(provider_id, product_id){
      $("#modal-delete-product").modal('show');
      delete_provider_id = provider_id;
      delete_product_id = product_id;
    }

    function deleteProduct(){
      $("#modal-delete-product").modal('hide');

      $('#div-product-'+delete_provider_id+'-'+delete_product_id).remove();
    }

    function openModalDeleteProvider(provider_id){
        $("#modal-delete-provider").modal('show');
        delete_provider_id = provider_id;
    }

    function deleteProvider(){
      $("#modal-delete-provider").modal('hide');

      $('#div-provider-'+delete_provider_id).remove();
    }
</script>


@endpush
