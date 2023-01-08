@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Editando produto</h4>
              </div>
              <div class="card-body">
        <form autocomplete="off" class="mt-4" novalidate id="form-edit-product-type">
            @csrf
            <div class="mb-3 row">
                <div class="col-md-6 form-group">
                        <label>Nome tipo de produto<span class="text-danger">*</span></label>
                    <div class="controls">
                        <input
                            autocomplete="off"
                            type="text"
                            name="product_type_name"
                            value="{{$productTypes->product_type_name}}"
                            class="form-control"
                            required
                            data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                </div>
                    
            </div>
              <div class="row mb-3">
                <div class="col-md-12">
                  <div class="form-check form-switch">
                      <input class="form-check-input" {{$productTypes->product_type_packing ? 'checked' : ''}} type="checkbox" role="switch" name="product_type_packing"  id="product_type_packing">
                      <label class="form-check-label text-info" for="product_type_packing">É uma embalagem?</label>
                  </div>
                </div>
              </div>
              <div class="row mb-3">
                  <div class="col-md-12">
                      <div class="form-check form-switch">
                          <input class="form-check-input" {{$productTypes->product_type_composition ? 'checked' : ''}} type="checkbox" role="switch" name="product_type_composition" id="product_type_composition">
                          <label class="form-check-label text-info" for="product_type_composition">Produto possui composição?</label>
                      </div>
                  </div>
              </div>

              <div class="row mb-3">
                  <div class="col-md-12">
                      <div class="form-check form-switch">
                          <input class="form-check-input" {{$productTypes->product_patrimony ? 'checked' : ''}} type="checkbox" role="switch" name="product_patrimony" id="product_patrimony">
                          <label class="form-check-label text-info" for="product_patrimony">Produto possui patromônio?</label>
                      </div>
                  </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" {{$productTypes->is_service ? 'checked' : ''}} type="checkbox" role="switch" name="is_service" id="is_service">
                        <label class="form-check-label text-info" for="is_service">É um serviço?</label>
                    </div>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" {{$productTypes->product_consumption ? 'checked' : ''}} type="checkbox" role="switch" name="product_consumption" id="product_consumption">
                        <label class="form-check-label text-info" for="product_consumption">É um item de consumo?</label>
                    </div>
                </div>
            </div>
              <div class="row mb-3">
                  <div class="col-md-12">
                      <div class="form-check form-switch">
                          <input class="form-check-input" {{$productTypes->product_type_active ? 'checked' : ''}} type="checkbox" role="switch" name="product_type_active" id="product_type_active">
                          <label class="form-check-label text-info" for="product_type_active">Produto ativo?</label>
                      </div>
                  </div>
              </div>



              <div class="text-xs-right">
                  <button type="submit" class="btn btn-info rounded-pill px-4">
                      Salvar
                  </button>
              <a href="{{route('product_type.index')}}">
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
      !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            updateTypeProducts();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#product_type_packing").on('change', function(){
          if(this.checked){
            $("#product_type_composition").prop('checked', false)
            $("#product_patrimony").prop('checked', false)
          }
        });

        $("#product_type_composition").on('change', function(){
          if(this.checked){
            $("#product_type_packing").prop('checked', false)
            $("#product_patrimony").prop('checked', false)
          }
        })

        $("#product_patrimony").on('change', function(){
          if(this.checked){
            $("#product_type_packing").prop('checked', false)
            $("#product_type_composition").prop('checked', false)
          }
        })
      });

      function updateTypeProducts(){
        $.ajax({
          url : "{{route('product_type.update', $productTypes->id_product_type)}}",
          type : 'put',
          data : $("#form-edit-product-type").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Produto atualizado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('product_type.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg(msg);
        });
      }

    </script>
@endpush
