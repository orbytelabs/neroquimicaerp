@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12">
            <div class="card mx-2">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Nova Conta bancária</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-clients">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-6 form-group">
                      <label>Nome <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_name"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Agência<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="number"
                              name="client_ie"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Número conta<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="number"
                          name="client_cep"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>

                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Taxa transferencia<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_address_number"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Taxa saque<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_address_district"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>


                <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Taxa manutenção<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              maxlength="2"
                              style="text-transform:uppercase"
                              type="text"
                              name="client_address_state"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>

                </div>
<!--
                  <div class="mb-3 form-group">
                    <label>Permissões <span class="text-danger">*</span></label>
                    <div class="controls">
                      <select id="selectcountry" name="country[]" class="form-control" multiple></select>
                    </div>
                  </div> -->
                  <div class="text-xs-right">
                    <button type="submit" class="btn btn-info rounded-pill px-4">
                      Salvar
                    </button>
                    <a href="{{route('bank_accounts.index')}}">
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
            createClient();
          }
        });
      })(window, document, jQuery);

      function createClient(){
        console.log("teste");
        $.ajax({
          url : "{{route('clients.store')}}",
          type : 'post',
          data : $("#form-create-clients").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Cliente cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('clients.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
