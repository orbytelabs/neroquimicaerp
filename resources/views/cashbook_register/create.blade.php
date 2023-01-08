@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
    <div class="col-12 mx-2">
        <div class="card">
            <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Novo Pagamento</h4>
            </div>
            <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-register">
                    @csrf
                    <div class="mb-3 row">
                        <div class="col-md-4 mb-3 form-group">
                            <label>Cashbook</label>
                            <select class="form-control select2" id="id_cashbook" name="id_cashbook">
                                
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Conta Bancaria</label>
                            <select class="form-control select2" id="id_bank_account" name="id_bank_account">
                                
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Dia de pagamento <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="date"
                                name="cashbook_register_paymentday"
                                id="cashbook_register_paymentday"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Valor <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="number"
                                name="cashbook_register_value"
                                id="cashbook_register_value"
                                class="form-control"
                                step="0.01"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Metodo de Pagamento</label>
                            <select class="form-control select2" id="payment_method" name="payment_method">
                                <option>Cheque</option>
                                <option>Boleto</option>
                                <option>Dinheiro</option>
                                <option>Pix</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-xs-right">
                        <button type="submit" class="btn btn-info rounded-pill px-4">
                        Salvar
                        </button>
                        <a href="{{route('clients.index')}}">
                            <button type="button" class="btn btn-danger rounded-pill px-4">
                                Cancelar
                            </button>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
    <!-- mask cep -->
    <script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>
    <!-- select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>
    <script src="{{url('/js/pages/forms/select2/select2.js')}}"></script>

    <script>
      !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            createRegister();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#payment_method").select2();

        $("#id_cashbook").select2({
            placeholder: 'Escolha um cashbook',
            ajax: {
            url: '{{route("financial.getAllCashbook")}}',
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

        $("#id_bank_account").select2({
            placeholder: 'Escolha uma conta bancaria',
            ajax: {
            url: '{{route("bank_accounts.getBank")}}',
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
      });

      function createRegister(){
        $.ajax({
          url : "{{route('cashbook_register.store')}}",
          type : 'post',
          data : $("#form-create-register").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(data){
          // chamar função de acerto.
          successmsg("Pagamento cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('cashbook_register.index')}}");
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
