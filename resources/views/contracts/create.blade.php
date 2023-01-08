@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Criar novo contrato</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-contracts">
                  @csrf
                  <div class="mb-3 row">
                      <div class="col-md-3 form-group">
                        <label>Cliente: <span class="text-danger">*</span></label>
                        <div class="controls">
                          <input  type="hidden" name="id_status" value="1" class="form-control"/>
                          <input id="Contractstatus" type="hidden" name="status" value="1" class="form-control"/>
                          <select id="select-clients" name="id_client" class="form-control">
                              <option selected>Selecionar</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3 form-group">
                        <label>Valor Mensal <span class="text-danger">*</span></label>
                        <div class="controls">
                          <input
                            autocomplete="off"
                            type="number"
                            name="value_month_contract"
                            class="form-control"
                            required
                            data-validation-required-message="Esse campo é obrigatório"
                          />
                        </div>
                      </div>
                      <div class="col-md-3 form-group">
                        <label>Números de Meses<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="number"
                              name="contract_expiration"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Dia Vencimento<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="number"
                              name="contract_expiration_day"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>
                    <div class="col-md-6 mt-4 form-group">
                          <label>Contrato PDF<span class="text-danger">*</span></label>
                          <input id="contract_file" type="file" name="contract_file" class="form-control"/>
                    </div>
                </div>
                    <div class="row mt-4">
                            <div class="text-xs-right">
                                <button type="submit" class="btn btn-info rounded-pill px-4">
                                  Salvar
                                </button>
                                <a href="{{route('contracts.index')}}">
                                <button type="button" class="btn btn-danger rounded-pill px-4">
                                  Cancelar
                                </button>
                                </a>
                            </div>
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
    <!-- mask cpf -->
    <script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>
    <script src="{{url('/js/jquery.md5.js')}}"></script>
    <!-- select2 -->

    <script>
      !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            
            createContracts();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#select-clients").select2({
            placeholder: 'Escolha um cliente',
            ajax: {
            url: '{{route("clients.getClients")}}',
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
      })

      function createContracts(){
        var $form = document.getElementById("form-create-contracts")
        $form = new FormData($form)
        $.ajax({
          url : "/contracts/store",
          type : 'post',
          data : $form,
          contentType: false,
          // cache: false,
          processData: false,
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Contrato cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('contracts.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

   
    
    </script>
@endpush
