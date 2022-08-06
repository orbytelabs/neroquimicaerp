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
                        <div class="card" id="loginform">
                            <div class="card-body">
                                <h2>Seja bem vindo</h2>
                                <p class="text-muted fs-4">"A consciência é o mais severo acusador."</p>
                                @error('email')
                                    <div class="alert alert-danger" role="alert">{{$message}}</div>
                                @enderror
                                @error('success')
                                    <div class="alert alert-success" role="alert">{{$message}}</div>
                                @enderror
                                @error('login')
                                    <div class="alert alert-danger" role="alert">{{$message}}</div>
                                @enderror
                                <form class="form-horizontal mt-4 pt-4 needs-validation" method="post" action="{{url('login')}}">
                                    @csrf
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control form-input-bg" id="tb-username" name="username" placeholder="name.lastname" required>
                                        <label for="tb-email">Usuário</label>
                                        <div class="invalid-feedback">
                                          Campo obrigatório
                                        </div>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control form-input-bg" id="text-password" name="password" placeholder="*****" required>
                                        <label for="text-password">Senha</label>
                                        <div class="invalid-feedback">
                                          Campo Obrigatório
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center mb-3">
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)" id="to-recover" class="fw-bold">Esqueceu sua senha?</a>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-stretch button-group mt-4 pt-2">
                                        <button type="submit" class="btn btn-info btn-lg px-4">Entrar</button>
                                        <!-- <a href="javascript:void(0)" class="btn btn-lg btn-light-danger text-danger d-flex align-items-center justify-content-center font-weight-medium"><i class=" fab fa-google btn-lg"></i></a> -->
                                        <!-- <a href="javascript:void(0)" class="btn btn-lg btn-light-info text-info d-flex align-items-center justify-content-center font-weight-medium"><i class="fab fa-facebook-f btn-lg"></i></a> -->
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card" id="recoverform">
                            <div class="card-body">
                                <div class="logo">
                                    <h3>Recuperar sua senha</h3>
                                    <p class="text-muted fs-4">Digite seu email para receber as informação de recuperação de senha</p>
                                </div>
                                
                                <div class="mt-4 pt-4">
                                    <!-- Form -->
                                    <form id="form-forgot-password" method="post" action="{{route('forgotPassword')}}">
                                        <!-- email -->
                                        @csrf
                                        <div class="mb-4 pb-2 content-recover">
                                            <div class="form-floating remove">
                                                <input class="form-control form-input-bg" name="email" type="email" required id="recovery-email" placeholder="Email address">
                                                <label for="tb-email">Email</label>
                                            </div>
                                            <div class="spinner-border position-absolute bottom-40 end-50 text-info" id="loading" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-stretch button-group">
                                            <button class="btn btn-info" id="recover-btn" type="submit">
                                                <span class="spinner-border spinner-border-sm visually-hidden" role="status" aria-hidden="true"></span>
                                                Enviar
                                            </button>
                                            <a href="javascript:void(0)" id="to-login" class="btn btn-lg btn-light-secondary text-secondary font-weight-medium">Cacelar</a>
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
    <script src="./js/libs/jquery/dist/jquery.min.js"></script>
    <script src="./js/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(".preloader").fadeOut();

        $('#to-recover').on("click", function() {
            $("#loginform").hide();
            $("#recoverform").fadeIn();
            $("#loading").hide();
        });

        // $('#recover-btn').on("click", function() {
        //     $('.spinner-border').toggleClass('visually-hidden');
        //     $('#recover-btn').toggleClass('disabled');
        //     $('#to-login').hide();

            

        //     $.ajax({
        //         method: "POST",
        //         url: "{{route('forgotPassword')}}",
        //         data: "form-forgot-password").serialize(),
        //         contentType: false
        //     })
        //     .done(function( msg ) {
        //         $('.content-recover').html('<div class="alert alert-success" role="alert">E-mail de recuperação de senha enviado.</div>')
        //         $('#recover-btn').toggleClass('visually-hidden');
        //         $('#to-login').fadeIn();
        //         $('#to-login').html('Voltar');

        //     })
        //     .fail(function ( err ){
        //         $('#recover-btn').toggleClass('visually-hidden');
        //         $('.content-recover').html('<div class="alert alert-danger" role="alert">'+(err.message ? err.message : 'Ocorreu um erro!')+'</div>')
                
        //     })
            

        // })

        $('#to-login').on("click", function() {
            // $("#loginform").fadeIn();
            // $("#recoverform").hide();
            location.reload();
        });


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
