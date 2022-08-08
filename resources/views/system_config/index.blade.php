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

    .notification{
        border: 1px solid #0059cb47 !important;
        transition: all 0.3s ease;
        border-radius: 5px;
        cursor: pointer;
    }

    .notification:hover{
        box-shadow: 3px 3px 7px rgba(0, 0, 0, 0.08);
        transform: translateY(-4px) scale(1.01);
    }

    .img-thumbnail{
        max-height: 340px !important;
        /* max-width: 100% !important; */
    }
</style>
@endpush
@section('content')
<div class="col-12">
    <div class="card mx-2">
        <div class="border-bottom title-part-padding">
          <h4 class="card-title mb-0">Configurações do sistema</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <form autocomplete="off" class="mt-4" novalidate id="form-update-company">
                    @csrf
                    <div class="mb-3 row">
                        <div class="col-md-3 mb-3 form-group">
                            <label>CNPJ <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_cnpj"
                                id="company_cnpj"
                                class="form-control cnpj-inputmask"
                                value="{{$company->company_cnpj}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-4 mb-3 form-group">
                            <label>Nome <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_name"
                                id="company_name"
                                class="form-control"
                                value="{{$company->company_name}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        

                        <div class="col-md-3 mb-3 form-group">
                            <label>Telefone <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_phone"
                                class="form-control celphone-inputmask"
                                value="{{$company->company_phone}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <!-- <div class="col-md-6 mb-3 form-group">
                            <label>Endereço <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_address"
                                class="form-control"
                                value="{{$company->company_address}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div> -->

                        <div class="col-md-3 mb-3 form-group">
                            <label>CEP <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_cep"
                                id="company_cep"
                                class="form-control"
                                value="{{$company->company_cep}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Rua <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_street"
                                class="form-control"
                                value="{{$company->company_street}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Numero <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_number"
                                class="form-control"
                                value="{{$company->company_number}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Bairro <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_district"
                                class="form-control"
                                value="{{$company->company_district}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Cidade <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_city"
                                class="form-control"
                                value="{{$company->company_city}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Estado <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_state"
                                maxlength="2"
                                style="text-transform:uppercase"
                                class="form-control"
                                value="{{$company->company_state}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Páis <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_country"
                                class="form-control"
                                value="{{$company->company_country}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Porta SMTP <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_smtp_port"
                                class="form-control"
                                value="{{$company->company_smtp_port}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>SMTP Host <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_smtp_host"
                                class="form-control"
                                value="{{$company->company_smtp_host}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-5 mb-3 form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_email"
                                class="form-control email-inputmask"
                                value="{{$company->company_email}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                         <div class="col-md-5 mb-3 form-group">
                            <label>Password <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="password"
                                name="company_email_password"
                                class="form-control"
                                value="{{$company->company_email_password}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 form-group">
                            <label>IE <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_ie"
                                id="company_ie"
                                class="form-control"
                                value="{{$company->company_ie}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Service Charge <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_service_charge"
                                class="form-control"
                                value="{{$company->company_service_charge}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>PIS <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_pis"
                                class="form-control"
                                value="{{$company->company_pis}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-4 mb-3 form-group">
                            <label>Cofins <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_cofins"
                                class="form-control"
                                value="{{$company->company_cofins}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-4 mb-3 form-group">
                            <label>IRPJ <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_irpj"
                                class="form-control"
                                value="{{$company->company_irpj}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                        <div class="col-md-4 mb-3 form-group">
                            <label>CSLL <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="company_csll"
                                class="form-control"
                                value="{{$company->company_csll}}"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>

                    </div>

                    <div class="text-xs-right">
                        <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
                    </div>
                </form>
            </div>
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
    
    <script>

        !(function (window, document, $) {
            "use strict";
            $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
                event.preventDefault();
                updateSystemConfig();
            }
            });
        })(window, document, jQuery);

        $(function(){
            $(".celphone-inputmask").inputmask("(99) 99999-9999");  //static mask

            $("#company_cnpj").on('change', function(){
                consultCNPJ($(this).val());
            })

            $('#company_cep').on('change', function(){
                if($.trim($("#company_cep").val()) != ""){
                    $.getScript("http://cep.republicavirtual.com.br/web_cep.php?formato=javascript&cep="+$("#company_cep").val(), function(){
                        if(resultadoCEP["resultado"]){
                            $("#company_street").val(unescape(resultadoCEP["tipo_logradouro"])+" "+unescape(resultadoCEP["logradouro"]));
                            $("#company_district").val(unescape(resultadoCEP["bairro"]));
                            $("#company_city").val(unescape(resultadoCEP["cidade"]));
                            $("#company_state").val(unescape(resultadoCEP["uf"]));
                        }
                    });				
                }
            });
        })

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
                    $("#company_name").val(data['razao_social']);
                    $("#company_ie").val(data['estabelecimento']['inscricoes_estaduais'][0]['inscricao_estadual']);
                }else{
                    errormsg(data['detalhes']);
                    $("#company_cnpj").val('');
                    $("#company_cnpj").focus();
                }
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
                $("#company_cnpj").val('');
                $("#company_cnpj").focus();
            });
        }

        function updateSystemConfig(){
            $.ajax({
            url : "{{route('system_config.update', $company->id_company)}}",
            type : 'post',
            data : $("#form-update-company").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
            })
            .done(function(msg){
                // chamar função de acerto.
                successmsg("Atualizado com sucesso");
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg("Não foi possivel atualizar");
            });
        }
    </script>
@endpush
