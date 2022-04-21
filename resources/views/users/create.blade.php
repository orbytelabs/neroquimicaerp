@extends('layouts.layout')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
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
                    <div class="col-md-6">
                      <label>Primeiro Nome <span class="text-danger">*</span></label>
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
                  <div class="mb-3 form-group">
                    <label>Username <span class="text-danger">*</span></label>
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
                  <div class="mb-3 form-group">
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
                    <label>Senha<span class="text-danger">*</span></label>
                    <div class="controls">
                      <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label
                      >Confirmação de Senha<span class="text-danger"
                        >*</span
                      ></label
                    >
                    <div class="controls">
                      <input
                        type="password"
                        name="password2"
                        data-validation-match-match="password"
                        class="form-control"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                  <label
                      >Anexar imagem<span class="text-danger">*</span></label
                    >
                    <div class="controls">
                      <div class="col-md-3">
                        <img id="imginput" src="/images/users/1.jpg" class="img-thumbnail" alt="imagem usuário">
                      </div>
                      <input
                        id="inputimg"
                        type="file"
                        name="user_img"
                        class="form-control"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label>Permissões <span class="text-danger">*</span></label>
                    <div class="controls">
                      <select id="select-user_routes" name="user_routes[]" class="form-control" multiple></select>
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
        // chamar os dados para o select2 de rotas
        $("#select-user_routes").select2({
          placeholder: 'Escolha as permições',
          // minimumInputLength: 1,
          multiple: true,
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
              console.log(data)
              return {
                results: data
              };
            },
            cache: true
          },
          query: function(options) {
            console.log(options);
            var selectedIds = options.element.select2('val');
            var selectableGroups = $.map(this.data, function(group) {
              var areChildrenAllSelected = true;
              $.each(group.children, function(i, child) {
                if (selectedIds.indexOf(child.id) < 0) {
                  areChildrenAllSelected = false;
                  return false; // Short-circuit $.each()
                }
              });
              return !areChildrenAllSelected ? group : null;
            });
            options.callback({ results: selectableGroups });
          },
        }).on('select2-selecting', function(e) {
          var $select = $(this);
          console.log(e);
          if (e.val == '') { // Assume only groups have an empty id
            e.preventDefault();
            $select.select2('data', $select.select2('data').concat(e.choice.children));
            $select.select2('close');
          }
        });
      });

      function createUsers(){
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
          successmsg("Usuário cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('users.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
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
