@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12">
<div class="card mx-2">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Conta bancária</h4>
              </div>
              <div class="ms-2 mt-2">
                <div class="btn-group">
                 <a href="{{route('transations.index', $account->id_bank_account)}}">
                  <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4"> Transações </button>
                 </a>
                </div>
                <div class="btn-group">
                 <a href="javascript::void();" onClick="openModalNewTransfer()">
                  <button type="button" class="btn btn-light-success text-success font-weight-medium rounded-pill px-4"> Transferencia </button>
                 </a>
                </div>
                <div class="btn-group">
                 <a href="{{route('transations.index', $account->id_bank_account)}}">
                  <button type="button" class="btn btn-light-primary text-primary font-weight-medium rounded-pill px-4"> Importação de OFV </button>
                 </a>
                </div>
              </div>
              
              
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-update-accounts">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-6 form-group">
                      <label>Nome <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="bank_account_name"
                          value="{{$account->bank_account_name}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-2 form-group">
                        <label>Agência<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="number"
                              name="bank_account_agency"
                              value="{{$account->bank_account_agency}}"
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
                          name="bank_account_number"
                          value="{{$account->bank_account_number}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Codigo Bancario<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="bank_account_code"
                          value="{{$account->bank_account_code}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Carteira<span class="text-danger"></span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="bank_account_wallet"
                          value="{{$account->bank_account_wallet}}"
                          class="form-control"
                        />
                        </div>
                    </div>

                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Taxa de transferência<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="number"
                          name="bank_account_transfertax"
                          value="{{$account->bank_account_transfertax}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Taxa de saque<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="number"
                          name="bank_account_withdrawtax"
                          value="{{$account->bank_account_withdrawtax}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Taxa de manutenção<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="number"
                              name="bank_account_maintenance"
                              value="{{$account->bank_account_maintenance}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>

                <div class="mb-3 form-group">
                   <label>Descrição<span class="text-danger">*</span></label>
                   <div class="controls">
                    <textarea
                    class="form-control"
                    rows="3"
                    autocomplete="off"
                    type="text"
                    name="bank_account_desc"
                    class="form-control"
                    required
                    data-validation-required-message="Esse campo é obrigatório"
                    >{{$account->bank_account_desc}}</textarea>
                   </div>
                </div>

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

<!-- Modal delete user -->
<div id="modal-new-transfer" class="modal fade" tabindex="-1" aria-labelledby="success-header-modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header modal-colored-header bg-success text-white">
        <h4 class="modal-title" id="success-header-modalLabel">Nova Transferencia</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-new-transfer">
          @csrf
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Conta Origem</label>
              <select class="form-control" name="transfer_origen" id="transfer_origen"></select>
            </div>
            <div class="col-md-6 mb-3">
              <label>Conta Destino</label>
              <select class="form-control" name="transfer_destiny" id="transfer_destiny"></select>
            </div>
            <div class="col-md-6 mb-3">
              <label>Valor</label>
              <input class="form-control" name="transfer_value" id="transfer_value" type="number" step="0.00">
            </div>
            <div class="col-md-12">
              <label>Descrição</label>
              <textarea id="transfer_description" name="transfer_description" class="form-control"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
        <button type="button" onclick="newTransfer()" class="btn btn-success font-medium">Salvar</button>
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

    <script>
      !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            updateAccounts();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#transfer_origen").select2({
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

        $("#transfer_destiny").select2({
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

      function openModalNewTransfer(){
        $("#modal-new-transfer").modal('show');
        $("#transfer_origen").val("");
        $("#transfer_destiny").val("");
        $("#transfer_value").val("").change();
        $("#transfer_description").val("").change();
      }

      function newTransfer(){
        $.ajax({
          url : "{{route('bank_accounts.newTransfer')}}",
          type : 'post',
          data : $("#form-new-transfer").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Transferencia criada com sucesso!!!");
          setTimeout(() => {
            $("#modal-new-transfer").modal('hide');
          }, 500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

      function updateAccounts(){
        $.ajax({
          url : "{{route('bank_accounts.update', $account->id_bank_account)}}",
          type : 'put',
          data : $("#form-update-accounts").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Conta atualizada com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('bank_accounts.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
