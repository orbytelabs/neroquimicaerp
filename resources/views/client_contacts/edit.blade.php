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

  .img-thumbnail{
    max-height: 340px !important;
    /* max-width: 100% !important; */
  }

  .select2-container--default .select2-selection--multiple{
    border: 1px solid #e9ecef !important;
  }

  .select2-results__option.select2-results__option--selectable:not(:hover){
    color: #67757c;
    background: white;
  }

  .select2-results__group:hover+ul .select2-results__option.select2-results__option--selectable{
    background-color: #eef5f9;
    /* color: white; */
  }

  .select2-results__option--selected{
    background-color: #ddd !important;
    color: #67757c;
  }
</style>
@endpush
@section('content')
<div class="col-12">
            <div class="card mx-2">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Editar Contato</h4>
              </div>
              <div class="card-body">
                <form class="mt-4" novalidate method="post" enctype="multipart/form-data" id="form-create-contacts">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Nome <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input type="text" value="{{$contact->client_contact_name}}" name="client_contact_name" class="form-control" required data-validation-required-message="Esse campo é obrigatório"/>
                            </div>
                        </div>
                    
                        <div class="col-md-5">
                            <label>Email <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input type="text" value="{{$contact->client_contact_email}}" name="client_contact_email" id="email-mask" class="form-control email-inputmask" im-insert="true" required data-validation-required-message="Esse campo é obrigatório"/>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Celular <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input type="text" id="client_contact_phone" value="{{$contact->client_contact_phone}}" name="client_contact_phone" class="form-control celphone-inputmask" required data-validation-required-message="Esse campo é obrigatório" />
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 form-group">
                        <label>Descrição <span class="text-danger">*</span></label>
                        <div class="controls">
                            <textarea type="text" name="client_contact_description" class="form-control" required data-validation-required-message="Esse campo é obrigatório">{{$contact->client_contact_description}}</textarea>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" {{$contact->client_contact_main ? 'checked' : ''}} name="client_contact_main" id="client_contact_main">
                            <label class="form-check-label text-info" for="client_contact_main">Tornar principal?</label>
                        </div>
                    </div>
                    <div class="text-xs-right">
                        <button type="submit" class="btn btn-info rounded-pill px-4">Salvar</button>
                        <a href="{{route('client_contacts.index', $client_id)}}">
                            <button type="button" class="btn btn-danger rounded-pill px-4">Cancelar</button>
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
    

    <script>
      !(function (window, document, $) {
      "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            updateContacts();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#client_contact_phone").inputmask("(99) 99999-9999");  //static mask
      })

      function updateContacts(){
        var $form = document.getElementById("form-create-contacts")
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
          }
        });
        $.ajax({
          url : "{{route('client_contacts.update', ['client_id' => $client_id, 'contact_id' => $contact->id_client_contact])}}",
          type : 'put',
          data : {
            'client_contact_name' : $('#client_contact_name').val(),
            'client_contact_email' : $('#client_contact_email').val(),
            'client_contact_phone' : $('#client_contact_phone').val(),
            'client_contact_main' : $('#client_contact_main').val(),
            'client_contact_description' : $('#client_contact_description').val(),
          },
          contentType: false,
          // cache: false,
          processData: false,
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Contato atualizado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('client_contacts.index', $client_id)}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
