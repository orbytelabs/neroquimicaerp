
{!! $message !!}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <!-- Tell the browser to be responsive to screen width -->
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta
            name="keywords"
            content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, material admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, material design, material dashboard bootstrap 5 dashboard template"
        />
        <meta name="description" content="MaterialPro is powerful and clean admin dashboard template, inpired from Google's Material Design" />
        <meta name="robots" content="noindex,nofollow" />
        <title>{{ config('app.name') }}</title>
        <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon.png" />
        <link rel="stylesheet" href="js/libs/apexcharts/dist/apexcharts.css" />
        <!-- Custom CSS -->
        <link href="/css/style.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">

        <style>
            .pull-left{float:left!important;}
            .pull-right{float:right!important;}
            
            .modal{
                z-index: 1041 !important;
            }
            
            .table-responsive{
                width: 100% !important;
            }


            .select2.select2-container.select2-container--default{
                width: 100% !important;
            }

            .select2.select2-container.select2-container--default .select2-selection.select2-selection--single{
                height: 36px !important;
                padding-top: 3px !important;
            }

            .select2-search.select2-search--inline .select2-search__field{
                height: 24px !important;
            }

            .mini-sidebar .light-logo{
                max-width: 50% !important;
                margin-left: 25% !important;
            }

            .mini-sidebar .expand-logo .light-logo{
                max-width: 60% !important;
                margin-left: 20px !important;
            }

            .sidebar-nav ul .sidebar-item .sidebar-link{
                white-space: initial !important;
            }

            .sidebar-nav ul .sidebar-item .sidebar-link .hide-menu{
                white-space: initial !important;
            }

            .notification-popup{
                display: none;
                position: fixed;
                right: 10px;
                top: 80px;
                background-color: white;
                /* padding: 10px; */
                /* border-color: #8d2b2b; */
                border-radius: 9px;
                min-height: 40px;
                min-width: 200px;
                box-shadow: 1px 1px 7px 2px rgb(0 0 0 / 10%);
            }

            body{
                background: #ffffff;
                margin-left: 1rem;
            }
        </style>
        @stack('css')
    </head>
    <body>
        <!-- Modal start order selling -->
        <div id="modal-send_email-quotation" class="modal fade" tabindex="-1" aria-labelledby="warning-header-modalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title" id="warning-header-modalLabel">Enviar e-mail da cotação</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5 class="mt-0">Atenção</h5>
                    <p>Favor verifique se o e-mail abaixo é o correto antes de realizar o envio! Caso não apareça um e-mail, favor inserir um.</p>
                    <div id="div-send_email-production" class="mb-2">
                        <form id="form-modal-send_email">
                            <input type="hidden" id="modal-send_email-quotation-id_quotation">
                            <div class="row">
                                @csrf
                                <div class="col-md-12 form-group">
                                    <label>E-mail cliente</label>

                                    @if(count($contacts) != 0)
                                        <select class="form-control" id="email_select" name="email_select">
                                            @foreach($contacts as $index => $data)
                                                <option value="{{$data->client_contact_email}}">{{$data->client_contact_email}}</option>
                                            @endforeach
                                        </select>

                                        <input class="form-control" type="email" id="email" style="display: none;" name="email">

                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="checkbox-email" value="" id="checkbox-email">
                                            <label class="form-check-label" for="checkbox-email">
                                                Inserir E-mail
                                            </label>
                                        </div>                                
                                    @else
                                        <input class="form-control" type="email" id="email"  name="email">
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
                    <button type="button" onclick="sendEmail()" class="btn btn-warning font-medium">ENVIAR</button>
                </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
        <button type="button" onclick="openModalSendQuotation({{$quotation_id}})" class="btn btn-warning font-medium">ENVIAR E-MAIL</button>
    </body>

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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

    <script>
        $("#email_select").select2();

        function openModalSendQuotation(id_quotation){
            $("#modal-send_email-quotation-id_quotation").val(id_quotation);

            $("#email").val("").change();
            $("#email_select").val("").change();
            $("#modal-send_email-quotation").modal('show');
        }

        $("#checkbox-email").on('change', function(){
            if(this.checked) {
                $("#email").show();
                $("#email_select").hide();
            }
            else{
                $("#email").hide();
                $("#email_select").show();
            }
        })

        function sendEmail(){
            var quotation_id = $("#modal-send_email-quotation-id_quotation").val();
            var contacts = {{$contacts}}
            
            if(contacts.length == 0){
                var email = $("#email").val();
            }
            else{
                if($("#checkbox-email").prop('checked'))
                    var email = $("#email_select").val();
                else
                    var email = $("#email").val();
            }

            $.ajax({
                url : "/quotations/"+quotation_id+"/send",
                type : 'get',
                data : {'_token': "{{csrf_token()}}", 'email': email},
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                $("#modal-send_email-quotation").modal('hide');
                successmsg("E-mail enviado com sucesso!");
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
            errormsg("");
            });
        }
    </script>
</html>
