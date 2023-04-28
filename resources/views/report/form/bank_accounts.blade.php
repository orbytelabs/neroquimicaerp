@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Relatório de Contas Bancarias</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-providers" method="post" action="{{route('report.bankAccountsDo')}}">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-3 form-group">
                      <label>Data inicial<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input 
                          type="date" 
                          id="inicial" 
                          name="inicial"
                          autocomplete="off"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Data final <span class="text-danger">*</span></label>
                        <div class="controls">
                          <input 
                            type="date" 
                            id="final" 
                            name="final"
                            autocomplete="off"
                            class="form-control"
                            required
                            data-validation-required-message="Esse campo é obrigatório"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-3 form-group">
                        <label>Conta Bancaria: <span class="text-danger"></span></label>
                        <div class="controls">
                          <select style="background-color: white;" id="id_bank" name="id_bank" class="form-control">
                            <option value="todas">Todas</option>
                            @foreach($banks as $i => $data)
                              <option value="{{$data['id_bank_account']}}">{{$data['bank_account_name']}}</option>
                            @endforeach
                          </select>
                        </div>
                        <br />
                      </div>
                    </div>
                    <!-- <div class="col-md-12" >
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" id="nfePurchase" value="1">
                          <label class="form-check-label text-info" for="nfePurchase">NF-e de Compra</label>
                      </div>
                      <br />
                    </div>
                    <div class="col-md-12" >
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" id="nfeSale" value="1">
                          <label class="form-check-label text-info" for="nfeSale">NF-e de Venda</label>
                      </div>
                      <br />
                    </div>
                    <div class="col-md-12" >
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" id="nfeSingle" value="1">
                          <label class="form-check-label text-info" for="nfeSingle">NF-e Avulsa</label>
                      </div>
                      <br />
                    </div> -->
                  <div class="text-xs-right">
                    <button type="submit" class="btn btn-info rounded-pill px-4">
                      Imprimir
                    </button>
                    <a href="{{route('providers.index')}}">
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
    <!-- mask cep -->
    <script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>
    <!-- select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>
    <script src="{{url('/js/pages/forms/select2/select2.js')}}"></script>

    <script>
    </script>
@endpush
