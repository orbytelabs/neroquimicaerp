@extends('layouts.layout')
@section('content')
<div class="mx-4">
  <div class="d-flex border-bottom title-part-padding px-0 mb-3 align-items-center">
    <div>
      <h4 class="mb-0">Contas bancárias</h4>
    </div>
    <div class="ms-auto">
            <div class="btn-group">
              <a href="{{route('bank_accounts.create')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Nova conta </button>
              </a>
            </div>
          </div>
  </div>
  <div class="row">
  @foreach($accounts as $account)
    <div class="col-md-4 col-xl-2 d-flex align-items-stretch">
        <a href="{{route('bank_accounts.edit', $account->id_bank_account)}}" class="card bg-success text-white w-100 card-hover">
        <div class="card-header d-flex align-items-center">
            <h4 class="mb-0 text-white">{{$account->bank_account_name}}</h4>
            <div class="ms-auto">
              <i class="fa-2x mdi mdi-bank"></i>
            </div>
          </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                <div class="ms-0 d-flex align-items-center">
                   <i class="fa-2x mdi mdi-currency-usd"></i>
                   <h4 class="mt-2 text-white">34500,00</h4>
                </div>
                    <span class="fas fa-shopping-basket display-6 fw-bold"></span>
              </div>
                <div class="mt-4 d-flex">
                    <h4 class="card-title text-white border-end pe-2">{{$account->bank_account_agency}}</h4>
                    <div class="ms-2">
                      <h4 class="card-title text-white">{{$account->bank_account_number}}</h4>
                    </div>
                    <!-- <h6 class="card-text fw-normal text-white-50">Shoes, Jeans, Party wear, Watchs</h6> -->
                </div>
            </div>
        </a>
    </div>
    
    @endforeach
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
    <!-- This Page JS -->
    <script src="{{url('/js/extra-libs/prism/prism.js')}}"></script>
@endpush
