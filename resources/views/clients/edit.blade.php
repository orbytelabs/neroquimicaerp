@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12">
            <div class="card mx-2">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Editar cliente</h4>
              </div>
              <div class="card-body">
                <div class="mt-2">
                  <div class="btn-group">
                  <a href="{{route('client_contacts.index', $client->id_client)}}">
                    <button type="button" class="btn btn-light-primary text-primary font-weight-medium rounded-pill px-4"> Contatos </button>
                  </a>
                  </div>
                </div>
                <form autocomplete="off" class="mt-4" novalidate id="form-update-clients">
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
                          value="{{$client->client_name}}"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Empresa <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_corporate_name"
                          value="{{$client->client_corporate_name}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-1 form-group">
                        <label>IE <span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="text"
                              name="client_ie"
                              value="{{$client->client_ie}}"
                              class="form-control"
                            />
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>IBGE <span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          id="client_ibge"
                          name="client_ibge"
                          value="{{$client->client_ibge}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>CEP <span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          id="client_cep"
                          name="client_cep"
                          value="{{$client->client_cep}}"
                          class="form-control cep-inputmask"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Rua <span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_address_street"
                          id="client_address_street"
                          value="{{$client->client_address_street}}"
                          class="form-control"
                          im-insert="true"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Numero<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_address_number"
                          value="{{$client->client_address_number}}"
                          class="form-control"
                        />
                        </div>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Bairro<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_address_district"
                          id="client_address_district"
                          value="{{$client->client_address_district}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Cidade<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="client_address_city"
                          id="client_address_city"
                          value="{{$client->client_address_city}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Estado<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              maxlength="2"
                              style="text-transform:uppercase"
                              type="text"
                              name="client_address_state"
                              id="client_address_state"
                              value="{{$client->client_address_state}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>País<span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="text"
                              name="client_address_country"
                              value="{{$client->client_address_country}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" {{$client->client_active ? 'checked' : ''}}  type="checkbox" role="switch" name="client_active" id="client_active">
                      <label class="form-check-label text-info" for="client_active">Cliente ativo?</label>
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
    <!-- mask cpf -->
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
            updateClient();
          }
        });
      })(window, document, jQuery);
      
      $('#client_cep').on('change', function(){
        if($.trim($("#client_cep").val()) != ""){
          $.getScript("http://cep.republicavirtual.com.br/web_cep.php?formato=javascript&cep="+$("#client_cep").val(), function(){

            if(resultadoCEP["resultado"]){
              $("#client_address_street").val(unescape(resultadoCEP["tipo_logradouro"])+" "+unescape(resultadoCEP["logradouro"]));
              $("#client_address_district").val(unescape(resultadoCEP["bairro"]));
              $("#client_address_city").val(unescape(resultadoCEP["cidade"]));
              $("#client_address_state").val(unescape(resultadoCEP["uf"]));
            }
          });				
        }
      });

      function updateClient(){
        $.ajax({
          url : "{{route('clients.update', $client->id_client)}}",
          type : 'put',
          data : $("#form-update-clients").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Cliente atualizado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('clients.index')}}")
          }, 1500);

        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg("Não foi possivel atualizar o cliente");
        });
      }

    </script>
@endpush
