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
            <h4 class="card-title mb-0">Realizar tombamento</h4>
        </div>
        <div class="card-body">
            <form class="mt-4" novalidate method="post" enctype="multipart/form-data" id="form-create-users">
                @csrf
                <div class="mb-3 form-group row">
                    <div class="col-md-12">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Produto <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_id"
                                    class="form-control"
                                    disabled
                                    required
                                    value="{{$product->product_name}}"
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Marca <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_id"
                                    class="form-control"
                                    
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Modelo <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_id"
                                    class="form-control"
                                    
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Especificações <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_id"
                                    class="form-control"
                                    
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>Descrição <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <textarea
                                    type="text"
                                    name="product_id"
                                    class="form-control"
                                    
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    ></textarea>
                                </div>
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
                    <a href="{{route('tippings.index')}}">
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
    </script>
@endpush
