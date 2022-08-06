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
                <h4 class="card-title mb-0">Novo usuário</h4>
              </div>
              <div class="card-body">
                <form class="mt-4" novalidate method="post" enctype="multipart/form-data" id="form-create-users">
                  @csrf
                  <div class="mb-3 form-group row">
                    <label>Anexar imagem<span class="text-danger">*</span></label>
                      <div class="col-md-4">
                        <img id="imginput" src="/images/users/1.jpg" class="img-thumbnail" alt="imagem usuário">
                        <input id="inputimg" type="file" name="user_img" class="form-control"/>
                      </div>
                      <div class="col-md-8">
                        <div class="row mb-3">
                          <div class="col-md-6">
                            <label>Nome <span class="text-danger">*</span></label>
                            <div class="controls">
                              <input
                              type="text"
                              name="user_f_name"
                              class="form-control"
                              required
                              onkeyup="makeUserName(1)"
                              data-validation-required-message="Esse campo é obrigatório"
                              />
                            </div>
                          </div>
                          <div class="col-md-6">
                            <label>Sobrenome <span class="text-danger">*</span></label>
                            <div class="controls">
                              <input
                              type="text"
                              name="user_s_name"
                              class="form-control"
                              required
                              onkeyup="makeUserName(2)"
                              data-validation-required-message="Esse campo é obrigatório"
                              />
                            </div>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <div class="col-md-6">
                            <label>Apelido <span class="text-danger">*</span></label>
                            <div class="controls">
                              <input
                                type="text"
                                name="username"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                              />
                            </div>
                          </div>
                          <div class="col-md-6">
                            <label>CPF <span class="text-danger">*</span></label>
                            <div class="controls">
                              <input
                                type="text"
                                name="user_cpf"
                                class="form-control cpf-inputmask"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                              />
                            </div>
                          </div>
                        </div>
                        <div class="mb-3 form-group">
                          <label>Email <span class="text-danger">*</span></label>
                          <div class="controls">
                            <input
                              type="text"
                              name="user_email"
                              id="email-mask"
                              class="form-control email-inputmask"
                              im-insert="true"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                          </div>
                        </div>
                        <div class="mb-3 form-group">
                          <label>Permissões <span class="text-danger">*</span></label>
                          <div class="controls">
                            <select id="select-user_routes" name="user_routes[]" class="form-control" multiple></select>
                          </div>
                        </div>
                        <div class="mb-3 form-group">
                          <label>Notificações <span class="text-danger">*</span></label>
                          <div class="controls">
                            <select id="select-user_notifications" name="user_notifications[]" class="form-control" multiple></select>
                          </div>
                        </div>
                      </div>
                  </div>
                  <div class="text-xs-right">
                    <button
                      type="submit"
                      class="btn btn-info rounded-pill px-4"
                    >
                      Salvar
                    </button>
                    <a href="{{route('users.index')}}">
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
    

    <script>
      !(function (window, document, $) {
      "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            createUsers();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#select-user_notifications").select2({
          placeholder: 'Escolha uma notificação',
          ajax: {
            url: '{{route("notification_type.getToSelect")}}',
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

        // chamar os dados para o select2 de rotas
        $("#select-user_routes").select2({
          placeholder: 'Escolha as permições',
          // minimumInputLength: 1,
          multiple: true,
          closeOnSelect: false,
          ajax: {
            url: '{{route("routes.getToSelect")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,
            data: function (params) {
              return {
                q: params.term, // search term
                page: params.page
              };
            },
            processResults: function (data) {
              global_data = data;
              return {
                results: data
              };
            },
            cache: true
          },
        })

        options_added = []
        $('#select-user_routes').on('select2:open', function(e) {
          $('#select2-select-user_routes-results').on('click', function(event) {
            event.stopPropagation();
            var data = $(event.target).html();
            var selectedOptionGroup = data.toString().trim();
            var groupchildren = [];


            for (var i = 0; i < global_data.length; i++) {
              if (selectedOptionGroup.toString() === global_data[i].text.toString()) {
                for (var j = 0; j < global_data[i].children.length; j++) {
                  groupchildren.push(global_data[i].children[j].id);
                  if(options_added.indexOf(global_data[i].children[j].id) == -1){
                    options_added.push(global_data[i].children[j].id);
                    var opt = document.createElement('option');
                    opt.value = global_data[i].children[j].id;
                    opt.innerHTML = global_data[i].children[j].text;
                    $('#select-user_routes').append(opt)
                  }
                }
              }
            }

            var options = [];
            options = $('#select-user_routes').val();

            if (options === null || options === '') {
              options = [];
            }

            for (var i = 0; i < groupchildren.length; i++) {
              var count = 0;
              for (var j = 0; j < options.length; j++) {
                if (options[j].toString() === groupchildren[i].toString()) {
                  count++;
                  break;
                }
              }

              if (count === 0) {
                options.push(groupchildren[i].toString());
              }
            }

            $('#select-user_routes').val(options);
            $('#select-user_routes').trigger('change'); // Notify any JS components that the value changed
            $('#select-user_routes').select2('close');    
          });
        });
      });

      function createUsers(){
        $('.preloader').show()
        var $form = document.getElementById("form-create-users")
        $form = new FormData($form)
        $.ajax({
          url : "{{route('users.store')}}",
          type : 'post',
          data : $form,
          contentType: false,
          // cache: false,
          processData: false,
        })
        .done(function(msg){
          // chamar função de acerto.
          $('.preloader').hide()
          successmsg("Usuário cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('users.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          $('.preloader').hide()
          errormsg();
        });
      }
    //   função para prévisualizar imagem
      $("#inputimg").on('change', function(){
        const reader = new FileReader();
        reader.readAsDataURL($(this)[0].files[0]);
        reader.addEventListener('load', (e) => {
          $("#imginput").attr('src', e.target.result);
        });
      });
      
      function makeUserName(index) {
        fname = "";
        sname = "";
        data = "";


        if(index == 2){
          data = $("[name='user_s_name']").val();
          data = data.split(' ');
          sname = data[data.length-1]
        }

        
        fname = $("[name='user_f_name']").val();
        user = fname.toLowerCase() + '.' + sname.toLowerCase();
        $("[name='username']").val(user);
      }

    </script>
@endpush
