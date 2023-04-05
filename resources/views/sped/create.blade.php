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
          <h4 class="card-title mb-0">Gerar SPED</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <form autocomplete="off" class="" novalidate id="form-generate-sped">
                    @csrf
                    <div class="mb-1 row">
                        <div class="col-md-3 mb-3 form-group">
                            <label>Mes de Referencia <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="month"
                                name="sped_reference_date"
                                id="sped_reference_date"
                                class="form-control"
                                value=""
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 form-group">
                            <label>Código da finalidade <span class="text-danger">*</span></label>
                            <div class="controls">
                                <select class="form-control" id="finaliity_code" name="finaliity_code">
                                    <option selected value="0">Arquivo Original</option>
                                    <option value="1">Arquivo Substituto</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 form-group">
                            <label>Perfil do arquivo fiscal <span class="text-danger">*</span></label>
                            <div class="controls">
                                <select class="form-control" id="tax_file_profile" name="tax_file_profile">
                                    <option value="A">Perfil A</option>
                                    <option selected value="B">Perfil B</option>
                                    <option value="C">Perfil C</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 form-group">
                            <label>Tipo de atividade <span class="text-danger">*</span></label>
                            <div class="controls">
                                <select class="form-control" id="activity_type" name="activity_type">
                                    <option value="0">Industrial ou equiparado a industrial</option>
                                    <option selected value="1">Outros</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 form-group">
                            <label>Classificação do contribuinte <span class="text-danger">*</span></label>
                            <div class="controls">
                                <select class="form-control" id="taxpayer_classification" name="taxpayer_classification">
                                    <option value="00">Industrial - Transformação</option>
                                    <option value="01">Industrial - Beneficiamento</option>
                                    <option value="02">Industrial - Montagem</option>
                                    <option value="03">Industrial - Acondicionamento ou Reacondicionamento</option>
                                    <option value="04">Industrial - Renovação ou Recondicionamento</option>
                                    <option value="05">Equiparado a industrial - Por opção</option>
                                    <option value="06">Equiparado a industrial - Importação Direta</option>
                                    <option value="07">Equiparado a industrial - Por lei específica</option>
                                    <option value="08">Equiparado a industrial - Não enquadrado nos códigos 05, 06 ou 07</option>
                                    <option value="09">Outros</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="block_k" id="block_k">
                                <label class="form-check-label text-info" for="block_k">Gerar Bloco K?</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-xs-right">
                        <button type="submit" class="btn btn-info rounded-pill px-4">Gerar</button>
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

        function updateSystemConfig(){
            $.ajax({
            url : "{{route('sped.generateSped')}}",
            type : 'post',
            data : $("#form-generate-sped").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
            })
            .done(function(data){
                // chamar função de acerto.
                var link = document.createElement('a');
                link.href = 'data:text/plain;charset=UTF-8,' + escape(data['text']);
                link.download = data['txt_name'];
                link.click();
                successmsg("Sped gerado com sucesso");
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg("Não foi possivel gerar o sped");
            });
        }
    </script>
@endpush
