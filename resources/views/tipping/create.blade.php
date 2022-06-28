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
            <form class="mt-4" novalidate method="post" enctype="multipart/form-data" id="form-tipping">
                @csrf
                <input type="hidden" name="id_product_batch" value="{{$product->id_product_batch}}">
                <div class="mb-1 row">
                    <div class="col-md-12">
                        <div class="row mb-3">
                            <div class="col-md-4 form-group">
                                <label>Produto <span class="text-danger">*</span></label>
                                <div class="controls">
                                  <input type="hidden" name="id_product" value="{{$product->id_product}}">
                                    <input
                                    type="text"
                                    name="product_id"
                                    id="product_id"
                                    class="form-control"
                                    disabled
                                    required
                                    value="({{$product->product_sku}}) {{$product->product_name}}"
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Valor <span class="text-danger">*</span></label>
                                <div class="controls">
                                  <input
                                    type="text"
                                    name="product_id"
                                    id="product_id"
                                    class="form-control"
                                    disabled
                                    required
                                    value="R${{$product->product_batch_price * (1-($product->product_category_depreciation/100*$product->time_different))}}"
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-3 mb-3 form-group">
                                <label>Setor <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <select
                                      name="id_department"
                                      id="id_department"
                                      class="form-control"
                                      required
                                      data-validation-required-message="Esse campo é obrigatório">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 mb-3 form-group">
                                <label>Data <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="date"
                                    name="product_patrimony_date"
                                    id="product_patrimony_date"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-2 mb-3 form-group">
                                <label>Tag <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_patrimony_tag"
                                    id="product_patrimony_tag"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 form-group">
                                <label>Modelo <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_patrimony_model"
                                    id="product_patrimony_model"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-3 mb-3 form-group">
                                <label>Serial <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_patrimony_serial"
                                    id="product_patrimony_serial"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-3 mb-3 form-group">
                                <label>Marca <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    type="text"
                                    name="product_patrimony_brand"
                                    id="product_patrimony_brand"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3 form-group">
                                <label>Especificações <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <textarea
                                    type="text"
                                    name="product_patrimony_specs"
                                    id="product_patrimony_specs"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    ></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3 form-group">
                                <label>Acessorios <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <textarea
                                    type="text"
                                    name="product_patrimony_acessories"
                                    id="product_patrimony_acessories"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <h5><b>Dados Contábeis</b></h5>
                <div class="row mt-3 mb-4">
                  <div class="col-md-2">
                    <label>Categoria:</label>
                    <p>{{$product->product_category_name}}</p>
                  </div>
                  <div class="col-md-3">
                    <label>Tx. Depreciação Anual:</label>
                    <p>{{$product->product_category_depreciation}}%</p>
                  </div>
                  <div class="col-md-2">
                    <label>Vida Útil:</label>
                    <p>{{$product->product_category_lifespan}}</p>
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
            store();
          }
        });
      })(window, document, jQuery);

      $(function(){
        $("#id_department").select2({
            placeholder: 'Escolha um departamento',
            ajax: {
                url: '{{route("department.getToSelect")}}',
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

      function store(){
        $.ajax({
          url : "{{route('tippings.store')}}",
          type : 'post',
          data : $("#form-tipping").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(data){
          // chamar função de acerto.
          successmsg("Tombamento realizado com sucesso!!!");

          setTimeout(() => {
            window.location.replace("{{route('tippings.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }
    </script>
@endpush
