@extends('layouts.layout')
@push('css')

@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Novo produto</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-products">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-6 form-group">
                      <label>Nome <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_name"
                          value="{{$product->product_name}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    
                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>NCM <span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="number"
                              name="product_ncm"
                              value="{{$product->product_ncm}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>CEST <span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_cest"
                          value="{{$product->product_cest}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>SKU <span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_sku"
                          value="{{$product->product_sku}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    
                  </div>
                  <div class="mb-3 row">
                    <div class="col-md-4 form-group">
                        <label>Unidade<span class="text-danger">*</span></label>
                        <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_unit"
                          value="{{$product->product_unit}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                      <label>Nivel crítico<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_stock_low"
                          value="{{$product->product_stock_low}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-4 form-group">
                      <label>Aliq. IPI<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_ipi"
                          value="{{$product->product_ipi}}"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                  </div>
                
                <div class="col-md-12 form-group mb-3">
                        <label>Descrição<span class="text-danger">*</span></label>
                        <div class="controls">
                        <textarea
                          autocomplete="off"
                          type="text"
                          name="product_description"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                          rows="3"
                        >{{$product->product_description}}</textarea>
                        </div>
                    </div>

                        <div class="mb-3 row">
                          <div class="col-md-3 form-group">
                            <label>Categoria<span class="text-danger">*</span></label>
                            <div class="controls">
                                <select 
                                    id="id_product_category"
                                    name="id_product_category"
                                    class="form-control select2"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                >
                                    <option value="{{$product->id_product_category}}" selected>{{$product->product_category_name}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Tipo<span class="text-danger">*</span></label>
                            <div class="controls">
                                <select 
                                    id="id_product_type"
                                    name="id_product_type"
                                    class="form-control select2"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                >
                                    <option value="{{$product->id_product_type}}" selected>{{$product->product_type_name}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-5 form-group">
                          <label>Estoque<span class="text-danger">*</span></label>
                          <div class="controls">
                              <select 
                                id="id_stock"
                                name="id_stock[]"
                                multiple
                                class="form-control select2"
                                required
                                data-validation-required-message="Esse campo é obrigatório">
                              @foreach($product_stock as $ps)
                                <option value="{{$ps['id']}}" selected>{{$ps['name']}}</option>
                              @endforeach
                              </select>
                          </div>
                      </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" {{$product->product_active ? 'checked' : ''}} type="checkbox" role="switch" name="product_active" id="product_active">
                      <label class="form-check-label text-info" for="product_active">Produto ativo?</label>
                    </div>
                  </div>
                </div>

<!--
                  <div class="mb-3 form-group">
                    <label>Permissões <span class="text-danger">*</span></label>
                    <div class="controls">
                      <select id="selectcountry" name="country[]" class="form-control" multiple></select>
                    </div>
                  </div> -->
                  <div class="text-xs-right">
                    <button type="submit" class="btn btn-info rounded-pill px-4">
                      Salvar
                    </button>
                    <a href="{{route('products.index')}}">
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
<script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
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
<!-- mask cpf -->
<script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
<script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
      !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
          preventSubmit: true,
          submitSuccess: function($form, event){
            event.preventDefault();
            updateProducts();
          }
        });
      })(window, document, jQuery);

      $("#id_product_category").select2({
        placeholder: 'Escolha uma Categoria',
        ajax: {
          url: '{{route("product_category.getToSelect")}}',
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

      $("#id_stock").select2({
        placeholder: 'Escolha um tipo',
        ajax: {
          url: '{{route("stocks.getToSelect")}}',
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

      function updateProducts(){
        $.ajax({
          url : "{{route('products.update', $product->id_product)}}",
          type : 'put',
          data : $("#form-create-products").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Produto atualizado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('products.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

    </script>
@endpush
