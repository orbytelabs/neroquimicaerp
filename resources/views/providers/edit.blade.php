@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Editar Fornecedor</h4>
              </div>
              <div class="card-body">
                <div class="ms-2 mt-2">
                  <div class="btn-group">
                    <div>
                      <p style="margin-bottom: 0px">Produto</p>
                      <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($provider_rates->avg_provider_rate_product, 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                    </div>
                  </div>
                  <div class="btn-group">
                    <div>
                      <p style="margin-bottom: 0px; margin-left: 20px;">Entrega</p>
                      <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($provider_rates->avg_provider_rate_delivery, 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                    </div>
                  </div>
                  <div class="btn-group">
                    <div>
                      <p style="margin-bottom: 0px; margin-left: 20px;">Atendimento</p>
                      <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($provider_rates->avg_provider_rate_attendance, 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                    </div>
                  </div>
                  <div class="btn-group ms-3">
                  <a href="{{route('provider_rates.index', $provider->id_provider)}}">
                    <button type="button" class="btn btn-light-primary text-primary font-weight-medium rounded-pill px-4"> Avaliações </button>
                  </a>
                  </div>
                  <div class="btn-group ms-3">
                  <a href="{{route('provider_contacts.index', $provider->id_provider)}}">
                    <button type="button" class="btn btn-light-primary text-primary font-weight-medium rounded-pill px-4"> Contatos </button>
                  </a>
                  </div>
                </div>
                <form autocomplete="off" class="mt-4" novalidate id="form-update-providers">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-6 form-group">
                      <label>Nome <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="provider_name"
                          value="{{$provider->provider_name}}"
                          class="form-control"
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
                          name="provider_corporate_name"
                          value="{{$provider->provider_corporate_name}}"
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
                              name="provider_ie"
                              value="{{$provider->provider_ie}}"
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
                              name="provider_ibge"
                              value="{{$provider->provider_ibge}}"
                              class="form-control"
                            />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>CEP <span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="provider_cep"
                          id="provider_cep"
                          value="{{$provider->provider_cep}}"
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
                          name="provider_address_street"
                          id="provider_address_street"
                          value="{{$provider->provider_address_street}}"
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
                          name="provider_address_number"
                          value="{{$provider->provider_address_number}}"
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
                          name="provider_address_district"
                          id="provider_address_district"
                          value="{{$provider->provider_address_district}}"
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
                          name="provider_address_city"
                          id="provider_address_city"
                          value="{{$provider->provider_address_city}}"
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
                              name="provider_address_state"
                              id="provider_address_state"
                              value="{{$provider->provider_address_state}}"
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
                              name="provider_address_country"
                              value="{{$provider->provider_address_country}}"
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
                      <input class="form-check-input" {{$provider->provider_active ? 'checked' : ''}} type="checkbox" role="switch" name="provider_active" id="provider_active">
                      <label class="form-check-label text-info" for="provider_active">Fornecedor ativo?</label>
                    </div>
                  </div>
                </div>

                  <div class="text-xs-right">
                    <button type="submit" class="btn btn-info rounded-pill px-4">
                      Salvar
                    </button>
                    <a href="{{route('providers.index')}}">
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
            updateProvider();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $('#provider_cep').on('change', function(){
          if($.trim($("#provider_cep").val()) != ""){
            $.getScript("http://cep.republicavirtual.com.br/web_cep.php?formato=javascript&cep="+$("#provider_cep").val(), function(){

              if(resultadoCEP["resultado"]){
                $("#provider_address_street").val(unescape(resultadoCEP["tipo_logradouro"])+" "+unescape(resultadoCEP["logradouro"]));
                $("#provider_address_district").val(unescape(resultadoCEP["bairro"]));
                $("#provider_address_city").val(unescape(resultadoCEP["cidade"]));
                $("#provider_address_state").val(unescape(resultadoCEP["uf"]));
              }
            });				
          }
        });
      });

      function updateProvider(){
        $.ajax({
          url : "{{route('providers.update', $provider->id_provider)}}",
          type : 'put',
          data : $("#form-update-providers").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Fornecedor atualizado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('providers.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
