@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Novo Fornecedor</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-providers">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-3 form-group">
                      <label>CNPJ <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="provider_cnpj"
                          id="provider_cnpj"
                          class="form-control cnpj-inputmask"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-5 form-group">
                      <label>Nome <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="provider_name"
                          id="provider_name"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-4 form-group">
                      <label>Empresa <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          id="provider_corporate_name"
                          name="provider_corporate_name"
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
                              id="provider_ie"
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
                          id="provider_ibge"
                          name="provider_ibge"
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
                          name="provider_cep"
                          id="provider_cep"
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
                          id="provider_address_number"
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
                              id="provider_address_country"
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
                      <input class="form-check-input" checked type="checkbox" role="switch" name="provider_active" id="provider_active">
                      <label class="form-check-label text-info" for="provider_active">Fornecedor ativo?</label>
                    </div>

                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" role="switch" name="make_client" id="make_client">
                      <label class="form-check-label text-info" for="make_client">Criar Cliente?</label>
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
            createProvider();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#provider_cnpj").on('change', function(){
          consultCNPJ($(this).val());
        });

        $('#provider_cep').on('keyup', function(){
          if($.trim($("#provider_cep").val()) != ""){
            $.getScript("http://cep.republicavirtual.com.br/web_cep.php?formato=javascript&cep="+$("#provider_cep").val(), function(){

              if(resultadoCEP["resultado"]){
                console.log()
                $("#provider_address_street").val(unescape(resultadoCEP["tipo_logradouro"])+" "+unescape(resultadoCEP["logradouro"]));
                $("#provider_address_district").val(unescape(resultadoCEP["bairro"]));
                $("#provider_address_city").val(unescape(resultadoCEP["cidade"]));
                $("#provider_address_state").val(unescape(resultadoCEP["uf"]));
              }
            });				
          }
        });
      });
      

      function consultCNPJ(cnpj){
        $.ajax({
          url : "{{route('consultar_cnpj')}}",
          type : 'get',
          data : {'cnpj': cnpj},
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(data){
          // chamar função de acerto.
          if(typeof data['razao_social'] !== "undefined" && data['razao_social'] ){
            $("#provider_corporate_name").val(data['razao_social']);
            $("#provider_cep").val(data['estabelecimento']['cep']);
            $("#provider_address_number").val(data['estabelecimento']['numero']);
            $("#provider_address_street").val(data['estabelecimento']['logradouro']);
            $("#provider_address_district").val(data['estabelecimento']['bairro']);
            $("#provider_address_state").val(data['estabelecimento']['estado']['sigla']);
            $("#provider_address_city").val(data['estabelecimento']['cidade']['nome']);
            $("#provider_name").val(data['estabelecimento']['nome_fantasia']);
            $("#provider_address_country").val('Brasil');
            $("#provider_ie").val(data['estabelecimento']['inscricoes_estaduais'][0]['inscricao_estadual']);
          }else{
            errormsg(data['detalhes']);
            $("#provider_cnpj").val('');
            $("#provider_cnpj").focus();
          }
          
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }


      function createProvider(){
        $.ajax({
          url : "{{route('providers.store')}}",
          type : 'post',
          data : $("#form-create-providers").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(data){
          // chamar função de acerto.
          successmsg("Fornecedor cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("/providers/"+data['id_provider']+"/contacts/create")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
