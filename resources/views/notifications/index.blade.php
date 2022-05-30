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
          <h4 class="card-title mb-0">Notificações</h4>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($notifications as $notification)
                    <div class="col-md-6 col-lg-4 mb-2">
                        <a href="{{$notification['notification_url']}}" class="message-item notification d-flex align-items-center border-bottom px-3 py-2">
                            <span class="btn btn-light-success text-success btn-circle">
                                <i class="{{$notification['notifications_icon']}}"></i>
                            </span>
                            <div class="w-75 d-inline-block v-middle ps-3">
                                <h5 class="message-title mb-0 mt-1 fs-3 fw-bold">{{$notification['notification_title']}}</h5>
                                <span class="fs-2 text-nowrap d-block time text-truncate fw-normal text-muted mt-1">{{$notification['notification_body']}}</span>
                                <span class="fs-2 text-nowrap d-block subtext text-muted">{{$notification['created_at_custom']}}</span>
                            </div>
                        </a>
                    </div>

                @endforeach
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


    </script>
@endpush
