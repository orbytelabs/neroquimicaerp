@extends('layouts.auth.layout')
@section('content')
        <!-- -------------------------------------------------------------- -->
        <!-- Login box.scss -->
        <!-- -------------------------------------------------------------- -->
        <div class="row auth-wrapper gx-0">
            <div class="col-lg-4 col-xl-3 bg-info auth-box-2 on-sidebar">
                <div class="h-100 d-flex align-items-center justify-content-center">
                    <div class="row justify-content-center text-center">
                        <div class="col-md-7 col-lg-12 col-xl-9">
                            <div>
                                <span class="db"><img src="{{url('images/logo-light-icon.png')}}" alt="logo" /></span>
                            </div>
                            <h2 class="text-white mt-4 fw-light"><span class="font-weight-medium">ERP</span> Rápido e Robusto</h2>
                            <p class="op-5 text-white fs-4 mt-4">"A soberba precede a ruína, e a altivez do espírito precede a queda".</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-xl-9 d-flex align-items-center justify-content-center">
                <div class="row justify-content-center w-100 mt-4 mt-lg-0">
                    <div class="col-lg-6 col-xl-5 col-md-7">
                        <div class="card" id="forgot">
                            <div class="card-body">
                                <div class="logo">
                                    <h3>Alterar senha</h3>
                                </div>
                                
                                <div class="mt-4 pt-4">
                                    <!-- Form -->
                                    <form id="form-forgot-password" method="post" action="#">
                                        <!-- email -->
                                        @csrf
                                        <input type="hidden" value="{{$token}}" name="token">
                                        <div class="mb-4 pb-2 content-recover">
                                            <div class="form-floating remove">
                                                <input class="form-control form-input-bg" name="password" type="password" required="" id="password" placeholder="Senha">
                                                <label for="tb-password">Senha</label>
                                            </div>
                                            @error('password')
                                                <div class="alert alert-danger" role="alert">{{$message}}</div>
                                            @enderror
                                            <div class="form-floating remove mt-2">
                                                <input class="form-control form-input-bg" name="confirm_password" type="password" required="" id="confirm_password" placeholder="Confirmar Senha">
                                                <label for="tb-password">Confirmar Senha</label>
                                            </div>
                                            <div class="spinner-border position-absolute bottom-40 end-50 text-info" id="loading" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-stretch button-group">
                                            <button class="btn btn-info" id="change-btn" type="button">
                                                <span class="spinner-border spinner-border-sm visually-hidden" role="status" aria-hidden="true"></span>
                                                Enviar
                                            </button>
                                            <a href="/login" id="to-login" class="btn btn-lg btn-light-secondary text-secondary font-weight-medium">Cacelar</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- -------------------------------------------------------------- -->
        <!-- Login box.scss -->
        <!-- -------------------------------------------------------------- -->
   
    <!-- -------------------------------------------------------------- -->
    <!-- All Required js -->
    <!-- -------------------------------------------------------------- -->
@endsection
@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <script>
        $(".preloader").fadeOut();
        $("#loading").hide();

        $('#change-btn').on("click", function() {
            console.log("teste");
            $('.spinner-border').toggleClass('visually-hidden');
            $('#change-btn').toggleClass('disabled');
            $('#to-login').hide();
            $.ajax({
            method: "POST",
            url: "{{route('changePassword')}}",
            data: $("#form-forgot-password").serialize(),
            })
            .done(function( msg ) {
                $('.content-recover').html('<div class="alert alert-success" role="alert">Senha alterada com sucesso!!.</div>')
                $('#change-btn').toggleClass('visually-hidden');

                setTimeout(() => {
                    window.location.replace("{{route('login')}}")
                }, 1500);
            })
            .fail(function ( err ){
                $('#change-btn').toggleClass('visually-hidden');
                $('.content-recover').html('<div class="alert alert-danger" role="alert">'+(err.message ? err.message : 'Ocorreu um erro!')+'</div>')
            })
            setTimeout(function(){ 
            }, 3000);

        })

        (function () {
          'use strict'

          var forms = document.querySelectorAll('.needs-validation')

          Array.prototype.slice.call(forms)
            .forEach(function (form) {
              form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                  event.preventDefault()
                  event.stopPropagation()
                }

                form.classList.add('was-validated')
              }, false)
            })
        })()
    </script>
@endpush
