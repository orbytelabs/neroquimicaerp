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
                <form autocomplete="off" class="mt-4" id="form-create-products">
                  @csrf
                  <div class="mb-3 row">
                    <div class="col-md-6 form-group">
                      <label>Nome <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_name"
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
                              type="text"
                              pattern="\d*"
                              maxlength="8"
                              name="product_ncm"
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
                          pattern="\d*"
                          maxlength="7"
                          name="product_cest"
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
                        <!-- <input
                          autocomplete="off"
                          type="text"
                          name="product_unit"
                          class="form-control"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        /> -->

                        <select autocomplete="off" id="product_unit" name="product_unit" class="form-control" required data-validation-required-message="Esse campo é obrigatório">
                          <option value="AMPOLA">AMPOLA</option>
                          <option value="BALDE">BALDE</option>
                          <option value="BANDEJ">BANDEJA (BANDEJ)</option>
                          <option value="BARRA">BARRA</option>
                          <option value="BISNAG">BISNAGA (BISNAG)</option>
                          <option value="BLOCO">BLOCO</option>
                          <option value="BOBINA">BOBINA</option>
                          <option value="BOMB">BOMBONA (BOMB)</option>
                          <option value="CAPS">CAPSULA (CAPS)</option>
                          <option value="CART">CARTELA (CART)</option>
                          <option value="CENTO">CENTO</option>
                          <option value="CJ">CONJUNTO (CJ)</option>
                          <option value="CM">CENTIMETRO (CM)</option>
                          <option value="CM2">CENTIMETRO QUADRADO (CM2)</option>
                          <option value="CX">CAIXA (CX)</option>
                          <option value="CX2">CAIXA COM 2 UNIDADES (CX2)</option>
                          <option value="CX3">CAIXA COM 3 UNIDADES (CX3)</option>
                          <option value="CX5">CAIXA COM 5 UNIDADES (CX5)</option>
                          <option value="CX10">CAIXA COM 10 UNIDADES (CX10)</option>
                          <option value="CX15">CAIXA COM 15 UNIDADES (CX15)</option>
                          <option value="CX20">CAIXA COM 20 UNIDADES (CX20)</option>
                          <option value="CX25">CAIXA COM 25 UNIDADES (CX25)</option>
                          <option value="CX50">CAIXA COM 50 UNIDADES (CX50)</option>
                          <option value="CX100">CAIXA COM 100 UNIDADES (CX100)</option>
                          <option value="DISP">DISPLAY (DISP)</option>
                          <option value="DUZIA">DUZIA</option>
                          <option value="EMBAL">EMBALAGEM (EMBAL)</option>
                          <option value="FARDO">FARDO</option>
                          <option value="FOLHA">FOLHA</option>
                          <option value="FRASCO">FRASCO</option>
                          <option value="GALAO">GALÃO</option>
                          <option value="GF">GARRAFA (GF)</option>
                          <option value="GRAMAS">GRAMAS</option>
                          <option value="JOGO">JOGO</option>
                          <option value="KG">QUILOGRAMA (KG)</option>
                          <option value="KIT">KIT</option>
                          <option value="LATA">LATA</option>
                          <option value="LITRO">LITRO</option>
                          <option value="M">METRO (M)</option>
                          <option value="M2">METRO QUADRADO (M2)</option>
                          <option value="M3">METRO CÚBICO (M3)</option>
                          <option value="MILHEI">MILHEIRO (MILHEI)</option>
                          <option value="ML">MILILITRO (ML)</option>
                          <option value="MWH">MEGAWATT HORA (MWH)</option>
                          <option value="PACOTE">PACOTE</option>
                          <option value="PALETE">PALETE</option>
                          <option value="PARES">PARES</option>
                          <option value="PC">PEÇA (PC)</option>
                          <option value="POTE">POTE</option>
                          <option value="K">QUILATE (K)</option>
                          <option value="RESMA">RESMA (RESMA)</option>
                          <option value="ROLO">ROLO</option>
                          <option value="SACO">SACO</option>
                          <option value="SACOLA">SACOLA</option>
                          <option value="TAMBOR">TAMBOR</option>
                          <option value="TANQUE">TANQUE</option>
                          <option value="TON">TONELADA (TON)</option>
                          <option value="TUBO">TUBO</option>
                          <option value="UNID">UNIDADE (UNID)</option>
                          <option value="VASIL">VASILHAME (VASIL)</option>
                          <option value="VIDRO">VIDRO</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4 form-group">
                      <label>Nivel crítico<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="number"
                          step="0.0001"
                          name="product_stock_low"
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
                          type="number"
                          name="product_ipi"
                          class="form-control"
                          maxlength="6"
                          step="0.01"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-4 mt-4 form-group">
                      <label>PIS<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="number"
                          name="product_pis"
                          class="form-control"
                          step="0.01"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-4 mt-4 form-group">
                      <label>COFINS<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="number"
                          name="product_cofins"
                          class="form-control"
                          step="0.01"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-4 form-group mt-4">
                      <label>CFOP<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_cfop"
                          class="form-control"
                          maxlength="4"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>

                    <div class="col-md-4 form-group mt-4">
                      <label>CST<span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="product_cst"
                          class="form-control"
                          maxlength="3"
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
                    ></textarea>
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
                              data-validation-required-message="Esse campo é obrigatório">
                          </select>
                      </div>
                  </div>

                  <div class="col-md-5 form-group">
                      <label>Estoque</label>
                      <div class="controls">
                          <select 
                              id="id_stock"
                              name="id_stock[]"
                              multiple
                              class="form-control select2">
                          </select>
                      </div>
                  </div>
                </div>

                <div class="row mt-3 mb-3">
                  <div class="col-md-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" checked type="checkbox" role="switch" name="product_active" id="product_active">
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
            createProducts();
          }
        });
      })(window, document, jQuery);

      $(function(){
        count = 0;
      });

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
      $("#product_unit").select2();
      $("#id_stock").select2({
        placeholder: 'Escolha um estoque',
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

      function createProducts(){
        $.ajax({
          url : "{{route('products.store')}}",
          type : 'post',
          data : $("#form-create-products").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Produto cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('products.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }

      function newProductTax(){
        var html = "<tr id='tr-"+count+"'>"
                    +"<td>"
                      +"<select id='product_tax_state-"+count+"' name='product_tax_state[]' class='form-control select2'>"
                        +"<option value='AC'>Acre</option>"
                        +"<option value='AL'>Alagoas</option>"
                        +"<option value='AP'>Amapá</option>"
                        +"<option value='AM'>Amazonas</option>"
                        +"<option value='BA'>Bahia</option>"
                        +"<option value='CE'>Ceará</option>"
                        +"<option value='DF'>Distrito Federal</option>"
                        +"<option value='ES'>Espírito Santo</option>"
                        +"<option value='GO'>Goiás</option>"
                        +"<option value='MA'>Maranhão</option>"
                        +"<option value='MT'>Mato Grosso</option>"
                        +"<option value='MS'>Mato Grosso do Sul</option>"
                        +"<option value='MG'>Minas Gerais</option>"
                        +"<option value='PA'>Pará</option>"
                        +"<option value='PB'>Paraíba</option>"
                        +"<option value='PR'>Paraná</option>"
                        +"<option value='PE'>Pernambuco</option>"
                        +"<option value='PI'>Piauí</option>"
                        +"<option value='RJ'>Rio de Janeiro</option>"
                        +"<option value='RN'>Rio Grande do Norte</option>"
                        +"<option value='RS'>Rio Grande do Sul</option>"
                        +"<option value='RO'>Rondônia</option>"
                        +"<option value='RR'>Roraima</option>"
                        +"<option value='SC'>Santa Catarina</option>"
                        +"<option value='SP'>São Paulo</option>"
                        +"<option value='SE'>Sergipe</option>"
                        +"<option value='TO'>Tocantins</option>"
                      +"</select>"
                    +"</td>"
                    +"<td>"
                      +"<input type='number' step='0.01' class='form-control' id='product_tax_value-"+count+"' name='product_tax_value[]'>"
                    +"</td>"
                    +"<td>"
                      +"<a href='javascript:void(0)' onclick='deleteTax("+count+")' class='text-danger delete'><i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i></a>"
                    +"</td>"
                  +"</tr>"

        $("#table-body").append(html);
        $("#product_tax_state-"+count).select2();
        count++;
      }

      function deleteTax(id){
        $("#tr-"+id).remove();
      }

    </script>
@endpush
