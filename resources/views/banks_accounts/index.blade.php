@extends('layouts.layout')
@section('content')
<div class="mx-2">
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
    <div class="col-md-4 col-xl-2 d-flex align-items-stretch">
      <div class="card w-100">
        <div class="card-header bg-danger d-flex align-items-center">
          <h4 class="mb-0 text-white">Bradesco</h4>
        </div>
        <div class="card-body">
        <div class="d-flex align-items-center my-3">
            <div class="border-end pe-3">
              <h6 class="text-muted fw-normal">Agência</h6>
              <b>3149</b>
            </div>
            <div class="ms-3 border-end pe-3">
              <h6 class="text-muted fw-normal">Conta</h6>
              <b>384545-2</b>
            </div>
        </div>
          <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
          <div class="d-flex align-items-center my-4">
            <div class="border-end pe-3" data-bs-toggle="tooltip" title="Taxa tranferência" data-bs-placement="top">
              <b>31</b>
            </div>
            <div class="ms-3 border-end pe-3" data-bs-toggle="tooltip" title="Taxa saque" data-bs-placement="top">
              <b>12</b>
            </div>
            <div class="ms-3 border-end pe-3" data-bs-toggle="tooltip" title="Taxa manutenção" data-bs-placement="top">
              <b>38</b>
            </div>
        </div>
          <a href="javascript:void(0)" class="btn btn-info">Editar</a>
          <a href="javascript:void(0)" class="btn btn-info">Transações</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-xl-2 d-flex align-items-stretch">
      <div class="card w-100">
        <div class="card-header bg-warning d-flex align-items-center">
          <h4 class="mb-0 text-white">Itaú</h4>
        </div>
        <div class="card-body">
        <div class="d-flex align-items-center my-3">
            <div class="border-end pe-3">
              <h6 class="text-muted fw-normal">Agência</h6>
              <b>3149</b>
            </div>
            <div class="ms-3 border-end pe-3">
              <h6 class="text-muted fw-normal">Conta</h6>
              <b>384545-2</b>
            </div>
        </div>
          <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
          <a href="javascript:void(0)" class="btn btn-warning">Editar</a>
          <a href="javascript:void(0)" class="btn btn-warning">Transações</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-xl-2 d-flex align-items-stretch">
      <div class="card w-100">
        <div class="card-header bg-info d-flex align-items-center">
          <h4 class="mb-0 text-white">Caixa</h4>
        </div>
        <div class="card-body">
        <div class="d-flex align-items-center my-3">
            <div class="border-end pe-3">
              <h6 class="text-muted fw-normal">Agência</h6>
              <b>3149</b>
            </div>
            <div class="ms-3 border-end pe-3">
              <h6 class="text-muted fw-normal">Conta</h6>
              <b>384545-2</b>
            </div>
        </div>
          <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
          <a href="javascript:void(0)" class="btn btn-warning">Editar</a>
          <a href="javascript:void(0)" class="btn btn-warning">Transações</a>
        </div>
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
    <!-- This Page JS -->
    <script src="{{url('/js/extra-libs/prism/prism.js')}}"></script>
@endpush
