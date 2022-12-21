@extends('layouts.layout')
@push('css')
@endpush
@section('content')
            <!-- -------------------------------------------------------------- -->
            <!-- Container fluid  -->
            <!-- -------------------------------------------------------------- -->
            <div class="container-fluid">
                <!-- -------------------------------------------------------------- -->
                <!-- Start Page Content -->
                <!-- -------------------------------------------------------------- -->
                <form id="form-functions">
                    @csrf
                    <div class="row">
                        <div class="col-lg-12 d-flex align-items-stretch">
                            <div class="card w-100">
                                <div class="border-bottom title-part-padding">
                                    <h4 class="card-title mb-0">Usuarios</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="id_user" id="id_user">
                                                <option value="">Selecionar</option>
                                                @foreach($users as $user)
                                                    <option value="{{$user->id_user}}">{{$user->user_f_name." ".$user->user_s_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <button type="submit" class="btn btn-info rounded-pill px-4">
                                                Salvar
                                            </button>
                                            <a href="{{route('users.index')}}">
                                                <button type="button" class="btn btn-secondary rounded-pill px-4">
                                                    Voltar
                                                </button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="bodyFunctions">
                        
                    </div>

                    <div class="text-xs-right mt-1">
                        <button type="submit" class="btn btn-info rounded-pill px-4">
                        Salvar
                        </button>
                        <a href="{{route('users.index')}}">
                            <button type="button" class="btn btn-secondary rounded-pill px-4">
                                Voltar
                            </button>
                        </a>
                    </div>
                </form>
                <!-- -------------------------------------------------------------- -->
                <!-- End PAge Content -->
                <!-- -------------------------------------------------------------- -->
            </div>
            <!-- -------------------------------------------------------------- -->
            <!-- End Container fluid  -->
            <!-- -------------------------------------------------------------- -->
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
<script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
<!-- Datatables -->
<script src="{{url('/js/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="{{url('/js/pages/datatable/datatable-advanced.init.js')}}"></script>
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
            addPermissions();
        }
        });
    })(window, document, jQuery);

    $(document).ready(function(){
        $("#id_user").select2();

        $("#id_user").on('change', function(){
            getBody();
        })

        $user_id = {{($user_id ? $user_id : 'null')}};

        if($user_id)
            $("#id_user").val($user_id).change();
    })

    function getBody(){
        var $id = $("#id_user").val();

        $.ajax({
            url : "/users/bodyFunctions/"+$id,
            type : 'get',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            $('#bodyFunctions').html(data)  
        })
        .fail(function(msg){
        // chamar função de erro
            errormsg("Não foi possivel carregar a lista de rotas");
        }); 
    }

    function addPermissions(){
        $.ajax({
            url : "/users/addFunctions",
            type : 'post',
            data : $("#form-functions").serialize(),
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function(data){
            successmsg("Permissões adicionadas com sucesso!!!");
            setTimeout(() => {
            window.location.replace("{{route('users.index')}}")
          }, 1500);
        })
        .fail(function(msg){
        // chamar função de erro
            errormsg("Não foi possivel adicionar as permissões");
        }); 
    }
        
</script>
@endpush