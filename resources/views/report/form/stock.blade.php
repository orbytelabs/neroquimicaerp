@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Relatório de Estoque</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-providers" method="post" action="{{route('report.stockDo')}}">
                  @csrf
                  <div class="row">
                    <div class="col-md-3 form-group">
                      <label>Selecione o Mês <span class="text-danger"></span></label>
                      <div class="controls">
                        <input 
                          type="month" 
                          id="mes" 
                          name="mes"
                          autocomplete="off"
                          class="form-control cnpj-inputmask"
                        />
                      </div>
                      <br />
                    </div>
                    <div class="col-md-12" >
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" role="switch" name="by_client" id="by_client">
                          <label class="form-check-label text-info" for="by_client">Filtrar Produto?</label>
                      </div>
                    </div>
                    <div class="col-md-4 form-group mb-3" id="produto">
                      <label>Produto</label>
                      <select class="form-control select2" multiple id="id_product" name="id_product[]">

                      </select>
                    </div>
                    <div class="col-md-12 mt-3">
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" role="switch" name="by_type" id="by_type">
                          <label class="form-check-label text-info" for="by_type">Filtrar Tipo de produto?</label>
                      </div>
                    </div>
                    <div class="col-md-4 form-group mb-3" id="tipo">
                      <label>Tipo<span class="text-danger">*</span></label>
                      <div class="controls">
                          <select 
                              id="id_product_type"
                              name="id_product_type"
                              class="form-control select2">
                          </select>
                      </div>
                    </div>
                    <div class="col-md-12 mt-3">
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" id="zerados" name="zerados" value="1">
                          <label class="form-check-label text-info" for="zerados">Mostrar lotes zerados?</label>
                      </div>
                      <br />
                    </div>
                    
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
      $(document).on('change', '#by_client', function() {
        // verifica se o switch está ativado
        console.log($("#by_client").is(':checked'))
        if ($("#by_client").is(':checked')) {
          // se o switch está ativado, mostra o elemento
          $("#produto").show(500);
        } else {
          // se o switch não está ativado, oculta o elemento
          $("#produto").hide(500);
        }
      });

      $(document).on('change', '#by_type', function() {
        // verifica se o switch está ativado
        console.log($("#by_type").is(':checked'))
        if ($("#by_type").is(':checked')) {
          // se o switch está ativado, mostra o elemento
          $("#tipo").show(500);
        } else {
          // se o switch não está ativado, oculta o elemento
          $("#tipo").hide(500);
        }
      });
      $(function(){
        $("#produto").hide()
        $("#tipo").hide()

        $("#id_product_type").select2({
          placeholder: 'Escolha um tipo',
          ajax: {
            url: '{{route("product_type.getToSelect")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
              return {
                results: $.map(data, function(obj) {
                  return { id: obj.id, text: obj.name };
                })
              };
            },
            cache: true
          }
        });

        $("#id_product").select2({
            placeholder: 'Escolha um produto',
            ajax: {
            url: '{{route("products.getProducts")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function(obj) {
                        return { id: obj.id, text: obj.name };
                    })
                };
            },
            cache: true
            }
        });
      })

    </script>
@endpush
