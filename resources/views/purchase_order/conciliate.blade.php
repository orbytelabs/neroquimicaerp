@extends('layouts.layout')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<style>
  .select2-results__group:hover{
    background-color: #5897fb;
    color: white;
    cursor: pointer;
  }

  .img-thumbnail{
    max-height: 340px !important;
    /* max-width: 100% !important; */
  }

  .select2-container--default .select2-selection--multiple{
    border: 1px solid #e9ecef !important;
  }

  .select2-results__option.select2-results__option--selectable:not(:hover){
    color: #67757c;
    background: white;
  }

  .select2-results__group:hover+ul .select2-results__option.select2-results__option--selectable{
    background-color: #eef5f9;
    /* color: white; */
  }

  .select2-results__option--selected{
    background-color: #ddd !important;
    color: #67757c;
  }
</style>
@endpush
@section('content')
<div class="col-12">
    <div class="card mx-2">
        <div class="border-bottom title-part-padding">
            <h4 class="card-title mb-0">Ordem de compra</h4>
        </div>
        <div class="card-body">
            <form class="" novalidate method="post" enctype="multipart/form-data" id="form-purchase_order">
                @csrf
                <div class="row">
                    <h4><b>Dados da ordem:</b></h4>
                    <div class="col-md-2 mb-2">
                        <label>Entrega</label>
                        <input type="text" class="form-control" value="{{$order->purchase_budget_deliverytime}} Dias" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Frete</label>
                        <input type="text" class="form-control" value="{{number_format($order->purchase_budget_shippingprice, 2, ',', '.')}}" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Data maxima</label>
                        <input type="text" class="form-control" value="{{$order->custom_maxdate}}" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Condição de pag.</label>
                        <input type="text" id="purchase_budget_paymentterm" name="purchase_budget_paymentterm" class="form-control" value="{{$order->purchase_budget_paymentterm}}">
                    </div>
                    <div class="col-md-2">
                        <label>Metodo de pag.</label>
                        <select id="purchase_budget_paymentmethod" name="purchase_budget_paymentmethod" class="form-control select2">'
                            <option {{$order->purchase_budget_paymentmethod == 1 ? 'selected' : ''}} value="1">Cartão</option>
                            <option {{$order->purchase_budget_paymentmethod == 2 ? 'selected' : ''}} value="2">Boleto</option>
                            <option {{$order->purchase_budget_paymentmethod == 3 ? 'selected' : ''}} value="3">Dinheiro</option>
                            <option {{$order->purchase_budget_paymentmethod == 4 ? 'selected' : ''}} value="4">PIX</option>
                            <option {{$order->purchase_budget_paymentmethod == 5 ? 'selected' : ''}} value="5">TED</option>
                            <option {{$order->purchase_budget_paymentmethod == 6 ? 'selected' : ''}} value="6">Cheque</option>
                        </select>
                    </div>

                    
                    <div class="col-md-4" style="display:none" id="pix_code" {{$order['purchase_budget_paymentmethod'] == 4 ? "" : "style='display: none;'"}}>
                        <label>Codigo PIX</label>
                        <input type="text" name="purchase_budget_pix_key" class="form-control" value="{{$order->purchase_budget_pix_key}}">
                    </div>
                    
                    @if($order['purchase_budget_paymentmethod'] == 5)
                    <div id="div-bank" class="col-md-6 row">
                    @else
                    <div style="display: none;" id="div-bank" class="col-md-6 row">
                    @endif
                        <div class="col-md-4">
                            <label>Banco</label>
                            <input type="text" name="purchase_budget_paymentbank" class="form-control" value="{{$order->purchase_budget_paymentbank}}">
                        </div>
                        <div class="col-md-4">
                            <label>Agência</label>
                            <input type="text" name="purchase_budget_paymentagency" class="form-control" value="{{$order->purchase_budget_paymentagency}}">
                        </div>
                        <div class="col-md-4">
                            <label>Conta</label>
                            <input type="text" name="purchase_budget_paymentaccount" class="form-control" value="{{$order->purchase_budget_paymentaccount}}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>Desconto</label>
                        <input type="number" name="purchase_order_discount" id="payment-discount" class="form-control" value="{{$order->purchase_order_discount}}">
                    </div>
                    <div class="col-md-2">
                        <label>Total</label>
                        @if($order->purchase_order_discount)
                            <input type="text" id="budget_product_total" class="form-control" value="{{number_format($order->budget_product_total * (1 - ($order->purchase_order_discount / 100)), 2, ',', '.')}}" disabled>
                        @else
                            <input type="text" id="budget_product_total" class="form-control" value="{{number_format($order->budget_product_total, 2, ',', '.')}}" disabled>
                        @endif
                    </div>

                    <h4 class="mt-4"><b>Dados do fornecedor:</b></h4>
                    <div class="col-md-4">
                        <label>Nome Fantasia</label>
                        <input type="text" class="form-control" value="{{$order->provider_name}}" disabled>
                    </div>
                    <div class="col-md-4">
                        <label>Empresa</label>
                        <input type="text" class="form-control" value="{{$order->provider_corporate_name}}" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Estado</label>
                        <input type="text" class="form-control" value="{{$order->provider_address_state}}" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Cep</label>
                        <input type="text" class="form-control" value="{{$order->provider_cep}}" disabled>
                    </div>

                    <h4 class="mt-4"><b>Dados da transportadora:</b></h4>
                    <div class="col-md-4">
                        <label>Nome Fantasia</label>
                        <input type="text" class="form-control" value="{{$order->shipping_name}}" disabled>
                    </div>
                    <div class="col-md-4">
                        <label>Empresa</label>
                        <input type="text" class="form-control" value="{{$order->shipping_corporate_name}}" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Estado</label>
                        <input type="text" class="form-control" value="{{$order->shipping_address_state}}" disabled>
                    </div>
                    <div class="col-md-2">
                        <label>Cep</label>
                        <input type="text" class="form-control" value="{{$order->shipping_cep}}" disabled>
                    </div>

                    @if($provider_contacts)
                    <h5 class="mt-3"><b>Contatos</b></h5>
                    @endif

                    @foreach($provider_contacts as $contact)
                        <div class="col-md-2">
                            <label>Nome</label>
                            <input type="text" class="form-control" value="{{(isset($contact->provider_contact_name))? $contact->provider_contact_name : '' }}" disabled>
                        </div>
                        <div class="col-md-2">
                            <label>Email</label>
                            <input type="text" class="form-control" value="{{(isset($contact->provider_contact_email))? $contact->provider_contact_email : '' }}" disabled>
                        </div>
                        <div class="col-md-2">
                            <label>Telefone</label>
                            <input type="text" class="form-control" value="{{(isset($contact->provider_contact_phone))? $contact->provider_contact_phone : '' }}" disabled>
                        </div>
                    @endforeach
                    
                    <hr class="mt-4">

                    <h4 class="mt-2"><b>Dados do pagamento:</b> <button type="button" onclick="addNewPayment()" class="btn btn-success rounded-pill px-4">Adicionar</button></h4>

                    <div id="div-payments">
                    @foreach($payments as $index => $payment)
                        @if($order->purchase_budget_paymentmethod == 2)
                            <div class="col-md-12 mt-3" id="div-payment-{{$index}}">
                                <div class="row">
                                    <div class="col-md-1">
                                        Boleto #{{$index}}
                                    </div>
                                    @if(isset($payment['id']))
                                        <input type="hidden" name="id[{{$index}}]" value="{{$payment['id']}}">
                                    @endif
                                    <div class="col-md-4">
                                        <label>Numero</label>
                                        <input type="text" name="number[{{$index}}]" class="form-control" value="{{$payment['number']}}">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Valor</label>
                                        <input type="number" name="value[{{$index}}]" class="payment-value form-control" value="{{$payment['value']}}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Vencimento</label>
                                        <input type="text" name="date[{{$index}}]" class="form-control date-mask" value="{{$payment['date']}}">
                                    </div>
                                    <div class="col-md-1" style="font-size: 22px; padding-top: 28px;">
                                        <a onclick="deletePayment({{$index}})" class="text-danger delete ms-2">
                                            <i class="mdi mdi-delete" style="cursor:pointer"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @elseif($order['purchase_budget_paymentmethod'] == 6)
                            <div class="col-md-12 mt-3" id="div-payment-{{$index}}">
                                <div class="row">
                                    <div class="col-md-1">
                                        Cheque #{{$index}}
                                    </div>
                                    @if(isset($payment['id']))
                                        <input type="hidden" name="id[{{$index}}]" value="{{$payment['id']}}">
                                    @endif
                                    <div class="col-md-2">
                                        <label>Numero</label>
                                        <input type="text" name="number[{{$index}}]" class="form-control" value="{{$payment['number']}}">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Valor</label>
                                        <input type="number" name="value[{{$index}}]" class="payment-value form-control" value="{{$payment['value']}}">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Tipo</label>
                                        <select name="type[{{$index}}]" class="payment-type form-control select2">'
                                            <option {{$payment['type'] == null ? "selected" : ""}}>Selecionar</option>
                                            <option {{$payment['type'] == 1 ? "selected" : ""}} value="1">Pre-datado</option>
                                            <option {{$payment['type'] == 2 ? "selected" : ""}} value="2">Cruzado</option>
                                            <option {{$payment['type'] == 3 ? "selected" : ""}} value="3">Ambos</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label>Nome da pessoa</label>
                                        <input type="text" name="user[{{$index}}]" disabled class="form-control" value="{{$payment['user']}}">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Vencimento</label>
                                        <input type="text" name="date[{{$index}}]" class="form-control date-mask" value="{{$payment['date']}}">
                                    </div>
                                    <div class="col-md-1" style="font-size: 22px; padding-top: 28px;">
                                        <a onclick="deletePayment({{$index}})" class="text-danger delete ms-2">
                                            <i class="mdi mdi-delete" style="cursor:pointer"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-md-12 mt-3" id="div-payment-{{$index}}">
                                <div class="row">
                                    <div class="col-md-1">
                                        Outro #{{$index}}
                                    </div>
                                    @if(isset($payment['id']))
                                        <input type="hidden" name="id[{{$index}}]" value="{{$payment['id']}}">
                                    @endif
                                    <!-- <div class="col-md-4">
                                        <label>Numero</label>
                                        <input type="text" name="number[{{$index}}]" class="form-control" value="{{$payment['number']}}">
                                    </div> -->
                                    <div class="col-md-2">
                                        <label>Valor</label>
                                        <input type="number" name="value[{{$index}}]" class="payment-value form-control" value="{{$payment['value']}}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Vencimento/Pagamento</label>
                                        <input type="text" name="date[{{$index}}]" class="form-control date-mask" value="{{$payment['date']}}">
                                    </div>
                                    <div class="col-md-1" style="font-size: 22px; padding-top: 28px;">
                                        <a onclick="deletePayment({{$index}})" class="text-danger delete ms-2">
                                            <i class="mdi mdi-delete" style="cursor:pointer"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    </div>
                </div>
                <div class="text-xs-right mt-4">
                    <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
                    <a href="{{route('purchase_order.index')}}">
                        <button type="button" class="btn btn-danger rounded-pill px-4">
                            Cancelar
                        </button>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal delete purchase_request -->
<div id="modal-payment-conciliate" class="modal fade" tabindex="-1"
    aria-labelledby="warning-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-purchase_request-id_purchase_request">
            <div class="modal-header modal-colored-header bg-warning text-white">
                <h4 class="modal-title" id="warning-header-modalLabel">Conciliar Ordem De Pagamento
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Atenção</h5>
                <p>Ao conciliar uma ordem de pagamento, não será mais possivel modificar a mesma.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="savePaymentOrder()" class="btn btn-warning font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
@endsection
@push('scripts')

    <!-- All Jquery -->
    <!-- -------------------------------------------------------------- -->
    <script src="{{url('/js/libs/jquery/dist/jquery.min.js')}}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{url('/js/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <!-- apps -->
    <script src="{{url('/js/app.min.js')}}"></script>
    <script src="{{url('/js/app.init.js')}}"></script>
    <script src="{{url('/js/app-style-switcher.js')}}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{url('/js/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/sparkline/sparkline.js')}}"></script>
    <!--Wave Effects -->
    <script src="{{url('/js/waves.js')}}"></script>
    <!--Menu sidebar -->
    <script src="{{url('/js/sidebarmenu.js')}}"></script>
    <!--Custom JavaScript -->
    <script src="{{url('/js/feather.min.js')}}"></script>
    <script src="{{url('/js/custom.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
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
    <!-- select2 -->
    

    <script>
        !(function (window, document, $) {
        "use strict";
            $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
                event.preventDefault();
                $("#modal-payment-conciliate").modal('show');
                // savePaymentOrder();
            }
            });
        })(window, document, jQuery);

        $(function(){
            $(".select2").select2();
            $(".date-mask").inputmask("99/99/9999");

            $count_payments = {{count($payments)}}
            $total_payment = {{$order->budget_product_total}}

            $("#purchase_budget_paymentterm").on('change', function(){
                var terms = $(this).val()
                var terms_array = terms.split('/'); // separando os termos para calcular a data e a quantidade de campos necessarios
                $count_payments = 0;

                $("#div-payments").html('');
                
                $.each(terms_array, function(index, value){
                    addNewPayment();
                    var const_date = new Date('{{$order->purchase_budget_maxdate}}');
                    var new_date = const_date;
                    new_date.setDate(new_date.getDate() + parseInt(value));
                    new_date = formatDate(new_date);

                    $("#payment_date-"+($count_payments-1)).val(new_date)
                });

                var value = $total_payment;
                var discount = $("#payment-discount").val()
                value = value * (1 - (discount / 100));
                var payments_value = (value / $count_payments);

                $(".payment-value").val(payments_value);
            });

            $("#purchase_budget_paymentmethod").on('change', function(){
                var terms = $("#purchase_budget_paymentterm").val()
                var terms_array = terms.split('/'); // separando os termos para calcular a data e a quantidade de campos necessarios
                $count_payments = 0;

                $("#div-payments").html('');

                $("#div-bank").hide(300);
                $("#pix_code").hide(300);

                if($(this).val() == 5)
                    $("#div-bank").show(300);
                else if($(this).val() == 4)
                    $("#pix_code").show(300)
                
                
                $.each(terms_array, function(index, value){
                    addNewPayment();
                    var const_date = new Date('{{$order->purchase_budget_maxdate}}');
                    var new_date = const_date;
                    new_date.setDate(new_date.getDate() + parseInt(value));
                    new_date = formatDate(new_date);

                    $("#payment_date-"+($count_payments-1)).val(new_date)
                });

                var value = $total_payment;
                var discount = $("#payment-discount").val()
                value = value * (1 - (discount / 100));
                var payments_value = (value / $count_payments);

                $(".payment-value").val(payments_value);
            });

            $("#payment-discount").on('keyup', function(){
                var value = $total_payment;
                var discount = $(this).val()
                value = value * (1 - (discount / 100));
                formated_value = value.toLocaleString('pt-BR', { minimumFractionDigits: 2})

                $("#budget_product_total").val(formated_value)

                var payments_value = (value / $count_payments);

                $(".payment-value").val(payments_value);
            });
        })

        function formatDate(date){
            var data = new Date(date),
            dia  = data.getDate().toString(),
            diaF = (dia.length == 1) ? '0'+dia : dia,
            mes  = (data.getMonth()+1).toString(), //+1 pois no getMonth Janeiro começa com zero.
            mesF = (mes.length == 1) ? '0'+mes : mes,
            anoF = data.getFullYear();

            return diaF+"/"+mesF+"/"+anoF;
        }

        function savePaymentOrder(){
            $.ajax({
                url : "{{route('purchase_order.savePaymentOrder', $order->id_purchase_order)}}",
                type : 'post',
                data : $("#form-purchase_order").serialize(),
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(msg){
                // chamar função de acerto.
                successmsg("Ordem de compra atualizada com sucesso!!!");
                setTimeout(() => {
                    window.location.replace("{{route('purchase_order.index')}}")
                }, 1500);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        }

        function addNewPayment(){
            var type = $("#purchase_budget_paymentmethod").val();
            var html = "";

            if(type == 2){
                html += '<div class="col-md-12 mt-3" id="div-payment-'+$count_payments+'">'
                            +'<div class="row">'
                                +'<div class="col-md-1">'
                                    +'Boleto #'+$count_payments
                                +'</div>'
                                +'<div class="col-md-4">'
                                    +'<label>Numero</label>'
                                    +'<input type="text" name="number['+$count_payments+']" class="form-control" value="">'
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Valor</label>'
                                    +'<input type="number" name="value['+$count_payments+']" class="payment-value form-control" value="">'
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Vencimento</label>'
                                    +'<input type="text" id="payment_date-'+$count_payments+'" name="date['+$count_payments+']" class="form-control date-mask" value="">'
                                +'</div>'
                                +'<div class="col-md-1" style="font-size: 22px; padding-top: 28px;">'
                                    +'<a onclick="deletePayment('+$count_payments+')" class="text-danger delete ms-2">'
                                        +'<i class="mdi mdi-delete" style="cursor:pointer"></i>'
                                    +'</a>'
                                +'</div>'
                            +'</div>'
                        +'</div>'
            }
            else if(type == 6){
                html+=  '<div class="col-md-12 mt-3" id="div-payment-'+$count_payments+'">'
                            +'<div class="row">'
                                +'<div class="col-md-1">'
                                    +'Cheque #'+$count_payments
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Numero</label>'
                                    +'<input type="text" name="number['+$count_payments+']" class="form-control" value="">'
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Valor</label>'
                                    +'<input type="number" name="value['+$count_payments+']" class="payment-value form-control" value="">'
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Tipo</label>'
                                    +'<select name="type['+$count_payments+']" onChange="changeType('+$count_payments+', this);" class="payment-type form-control select2">'
                                        +'<option selected>Selecionar</option>'
                                        +'<option value="1">Pre-datado</option>'
                                        +'<option value="2">Cruzado</option>'
                                        +'<option value="3">Ambos</option>'
                                    +'</select>'
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Nome da pessoa</label>'
                                    +'<input type="text" id="payment-user_name-'+$count_payments+'" name="user['+$count_payments+']" disabled class="form-control" value="">'
                                +'</div>'
                                +'<div class="col-md-2">'
                                    +'<label>Pagamento</label>'
                                    +'<input type="text" id="payment_date-'+$count_payments+'" name="date['+$count_payments+']" class="form-control date-mask" value="">'
                                +'</div>'
                                +'<div class="col-md-1" style="font-size: 22px; padding-top: 28px;">'
                                    +'<a onclick="deletePayment('+$count_payments+')" class="text-danger delete ms-2">'
                                        +'<i class="mdi mdi-delete" style="cursor:pointer"></i>'
                                    +'</a>'
                                +'</div>'
                            +'</div>'
                        +'</div>'
            }
            else{
                html += '<div class="col-md-12 mt-3" id="div-payment-'+$count_payments+'">'
                            +'<div class="row">'
                                +'<div class="col-md-1">'
                                    +'Outro #'+$count_payments
                                +'</div>'
                                /*+'<div class="col-md-4">'
                                    +'<label>Numero</label>'
                                    +'<input type="text" name="number['+$count_payments+']" class="form-control" value="">'
                                +'</div>'*/
                                +'<div class="col-md-2">'
                                    +'<label>Valor</label>'
                                    +'<input type="number" name="value['+$count_payments+']" class="payment-value form-control" value="">'
                                +'</div>'
                                +'<div class="col-md-3">'
                                    +'<label>Vencimento/Pagamento</label>'
                                    +'<input type="text" id="payment_date-'+$count_payments+'" name="date['+$count_payments+']" class="form-control date-mask" value="">'
                                +'</div>'
                                +'<div class="col-md-1" style="font-size: 22px; padding-top: 28px;">'
                                    +'<a onclick="deletePayment('+$count_payments+')" class="text-danger delete ms-2">'
                                        +'<i class="mdi mdi-delete" style="cursor:pointer"></i>'
                                    +'</a>'
                                +'</div>'
                            +'</div>'
                        +'</div>'
            }

            $("#div-payments").append(html);
            $count_payments++;
            $(".select2").select2();
            $(".date-mask").inputmask("99/99/9999");
        }

        function changeType($id, element){
            var type = $(element).val();

            if(type == 2 || type == 3){
                $("#payment-user_name-"+$id).attr('disabled', false);
            }
            else{
                $("#payment-user_name-"+$id).attr('disabled', true);
            }
        }

        function deletePayment($id){
            $("#div-payment-"+$id).remove();
            $count_payments--;
        }

    </script>
@endpush
