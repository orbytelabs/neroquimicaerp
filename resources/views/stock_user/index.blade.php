@extends('layouts.layout')
@push('css')

@endpush
@section('content')
<div class="row">
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Liberação de estoque por usuario</h4>
        </div>
        <div class="row">
        <form autocomplete="off" class="mt-4" novalidate id="form-stock_user_access">
          @csrf
          <div class="col-md-6">
            <div class="mb-3 form-group">
              <label>Usuario <span class="text-danger">*</span></label>
              <div class="controls">
                <select id="select-user_id" name="user_id" class="form-control">
                  <option selected>Selecionar</option>
                  @foreach($users as $user)
                    <option value="{{$user->id_user}}">{{$user->user_f_name." ".$user->user_s_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="row" id="div-stock_user_access">

          </div>
          <div class="row" id="div-new-stock_user_access">

          </div>
          <button id="new-access-button" style="display: none;" type="button" onclick="newStockUserAccess();" class="btn btn-success rounded-pill px-4">
            Adicionar
          </button>
          <div class="text-xs-right mt-4">
            <button type="submit" class="btn btn-info rounded-pill px-4">
            Salvar
            </button>
            <a href="{{route('users.index')}}">
              <button type="button" class="btn btn-danger rounded-pill px-4">
                  Voltar
              </button>
            </a>
          </div>
        </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal delete user -->
<div id="modal-delete-access" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-access-id_access">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar liberação de estoque
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar uma liberação de estoque, todos os dados atrelados a ela serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
              <button type="button" onclick="deleteAccess()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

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

<script>
    !(function (window, document, $) {
      "use strict";
      $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
        preventSubmit: true,
        submitSuccess: function($form, event){
          event.preventDefault();
          updateAccess();
        }
      });
    })(window, document, jQuery);

    $(function(){
      $("#select-user_id").select2();

      $("#select-user_id").on('change', function(){
        var $id = $(this).val();
        $.ajax({
          url : "/stock_user/"+$id+"/get_stock",
          type : 'get',
          data : {'_token': "{{csrf_token()}}"},
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(data){
          console.log(data);
          listStocks(data);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      })
    });

    function updateAccess(){
      $.ajax({
        url : "{{route('stock_user.update')}}",
        type : 'post',
        data : $("#form-stock_user_access").serialize(),
        beforeSend : function(){
          // chamar loading.
        }
      })
      .done(function(msg){
        // chamar função de acerto.
        successmsg("Liberação de estoque atualizada com sucesso!!!");
        setTimeout(() => {
          window.location.replace("{{route('stock_user.index')}}")
        }, 1500);
      })
      .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg();
      });
    }

    function listStocks(data){
      $("#div-new-stock_user_access").html("");
      var html = "";
      count = 0;
      $("#new-access-button").show();
      console.log(data);
      $.each(data, function(idx, value){
        console.log(value);
        html += 
              "<div class='col-md-6 col-lg-6 mb-2' id='div-new-access-"+count+"'>"
                +"<div class='row'>"
                  +"<div class='col-md-5'>"
                    +"<label>Estoque</label>"
                    +"<select id='select-stock_id-"+count+"' name='stock_id[]' class='form-control select-stock'>"
                      +"<option>Selecionar</option>"
                      +"<option selected value='"+value['id_stock']+"'>"+value['stock_name']+"</option>"
                    +"</select>"
                  +"</div>"
                  +"<div class='col-md-5'>"
                    +"<label>Permissão</label>"
                    +"<select id='select-permission-"+count+"' name='permission[]' class='form-control select-permission'>"
                      +"<option "+(value['permission'] == 1? 'selected' : '')+" value='1'>Solicitar</option>"
                      +"<option "+(value['permission'] == 2? 'selected' : '')+" value='2'>Atender</option>"
                      +"<option "+(value['permission'] == 3? 'selected' : '')+" value='3'>Solicitar e Atender</option>"
                    +"</select>"
                  +"</div>"
                  +"<div class='col-md-2'>"
                    +"<a href='javascript:void(0)' onclick='openModalDeleteAccess("+count+")' class='text-danger delete ms-2'>"
                      +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                    +"</a>"
                  +"</div>"
                +"</div>"
              +"</div>"

        count++;
      });

      $("#div-stock_user_access").html(html);
      $(".select-permission").select2();
      $(".select-stock").select2({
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
    }

    function newStockUserAccess(){
      var html = "";

      html += 
              "<div class='col-md-6 col-lg-6 mb-2' id='div-new-access-"+count+"'>"
                +"<div class='row'>"
                  +"<div class='col-md-5'>"
                    +"<label>Estoque</label>"
                    +"<select id='select-stock_id-"+count+"' name='stock_id[]' class='form-control'>"
                      +"<option selected>Selecionar</option>"
                    +"</select>"
                  +"</div>"
                  +"<div class='col-md-5'>"
                    +"<label>Permissão</label>"
                    +"<select id='select-permission-"+count+"' name='permission[]' class='form-control'>"
                      +"<option value='1'>Solicitar</option>"
                      +"<option value='2'>Atender</option>"
                      +"<option value='3'>Solicitar e Atender</option>"
                    +"</select>"
                  +"</div>"
                  +"<div class='col-md-2'>"
                    +"<a href='javascript:void(0)' onclick='openModalDeleteAccess("+count+")' class='text-danger delete ms-2'>"
                      +"<i style='bottom: 0; display: block; font-size: 23px;' class='mdi mdi-delete'></i>"
                    +"</a>"
                  +"</div>"
                +"</div>"
              +"</div>"

      $("#div-new-stock_user_access").append(html);
      $("#select-permission-"+count).select2();
      $("#select-stock_id-"+count).select2({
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

      count++;
    }

    function openModalDeleteAccess(access_id){
      $("#modal-delete-access").modal('show');
      $("#modal-delete-access-id_access").val(access_id);
    }

    function deleteAccess(){
      $id = $("#modal-delete-access-id_access").val();
      $("#modal-delete-access").modal('hide');

      $("#div-new-access-"+$id).remove();
    }
</script>


@endpush
