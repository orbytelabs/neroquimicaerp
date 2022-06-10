@extends('layouts.layout')
@push('css')
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<style>
  .pull-left{float:left!important;}
  .pull-right{float:right!important;}
</style>
<link rel="stylesheet" type="text/css" href="/js/libs/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css">
<link rel="stylesheet" type="text/css" href="/js/libs/ckeditor/samples/css/samples.css">
@endpush
@section('content')
<div class="row ">
    <div class="col-12">
        <div class="card mx-2">
            <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Modelo de Email</h4>
            </div>
            <div class="card-body">
                <form id="form-mail_model">
                    @csrf
                    <div class="form-floating mb-3">
                        <input value="{{$MailModel->mail_model_subject}}" name="mail_model_subject" class="form-control border border-success" placeholder="Email">
                        <label><i data-feather="mail" class="feather-sm text-success fill-white me-2"></i><span class="border-start border-success ps-3">Assunto Email</span></label>
                    </div>
                    <label>Corpo do Email</label>
                    <textarea class="form-control" id="mail_model_body_ckeditor" rows="10">{{$MailModel->mail_model_body}}</textarea>
                    <input type="hidden" name="mail_model_body" id="mail_model_body">
                    <button type="submit" class="btn btn-info rounded-pill mt-3 px-4">Salvar</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
    <script src="{{url('/js/libs/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{url('/js/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{url('/js/app.min.js')}}"></script>
    <script src="{{url('/js/app.init.js')}}"></script>
    <script src="{{url('/js/app-style-switcher.js')}}"></script>
    <script src="{{url('/js/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/sparkline/sparkline.js')}}"></script>
    <script src="{{url('/js/waves.js')}}"></script>
    <script src="{{url('/js/sidebarmenu.js')}}"></script>
    <script src="{{url('/js/feather.min.js')}}"></script>
    <script src="{{url('/js/custom.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
    <script src="{{url('/js/pages/datatable/datatable-advanced.init.js')}}"></script>
    <!-- Toast mensages -->
    <script src="{{url('/js/extra-libs/toastr/dist/build/toastr.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/toastr/toastr-init.js')}}"></script>
    <script src="{{url('/js/notification-toast.js')}}"></script>
    <!-- ck editor -->
    <script src="{{url('/js/libs/ckeditor/ckeditor.js')}}"></script>
    <script src="{{url('/js/libs/ckeditor/samples/js/sample.js')}}"></script>

    <script>
        $(function(){
            CKEDITOR.replace( 'mail_model_body_ckeditor' );
        })

        !(function (window, document, $) {
            "use strict";
            $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
                preventSubmit: true,
                submitSuccess: function($form, event){
                    event.preventDefault();
                    updateMailModel();
                }
            });
        })(window, document, jQuery);

        function updateMailModel(){
            var model_body = CKEDITOR.instances.mail_model_body_ckeditor.getData();
            $("#mail_model_body").val(model_body).change();

            setTimeout(() => {
                $.ajax({
                    url : "{{route('mailModels.update', $MailModel->id_mail_model)}}",
                    type : 'put',
                    data : $("#form-mail_model").serialize(),
                })
                .done(function(msg){
                    // chamar função de acerto.
                    successmsg("Modelo de email atualizado com sucesso!!!");
                })
                .fail(function(jqXHR, textStatus, msg){
                    // chamar função de erro
                    errormsg();
                });    
            }, 500);
            
        }
    </script>
@endpush
