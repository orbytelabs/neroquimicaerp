@extends('layouts.layout')
@push('css')

@endpush
@section('content')
<div class="row">
  <!-- Column -->
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Listagem de Cheques</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="#" data-bs-toggle="modal" data-bs-target="#add-new-event">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" > Novo Cheque </button>
              </a>
            </div>
          </div>
        </div>
          <table id="list-Checks" class="table table-responsive table-striped table-bordered nowrap display">
            <thead>
              <tr>
                <th></th>
                <th>Numero</th>
                <th>Cruzado</th>
                <th>Nominal</th>
                <th>Para</th>
                <th>Bom para</th>
                <th>Valor</th>
                <th>Status</th>
                <th>Data baixa</th>
                <th>Vínculos</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
      </div>
    </div>
  </div>
  <!-- Column -->
</div>

<!-- Modal delete user -->
<div id="modal-delete-user" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-user-id_user">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Lançamento
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um lançamento, todos os dados atrelados a ele serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteCheck()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal View and Add -->
                  <div class="modal none-border" id="add-new-event" >
                    <div class="modal-dialog">
                      <div class="modal-content">
                          <div class="modal-header d-flex align-items-center">
                              <h4 class="modal-title" id="title-modal"><strong>Registrar</strong> novo cheque</h4>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" id="close-button" aria-label="Close" onclick="$('#add-new-event').hide()"></button>
                          </div>
                          <div class="modal-body">
                              <form>
                                  @csrf
                                  <div class="row">
                                    <div class="col-8 mt-4">
                                        <label class="control-label">Numero do Cheque</label>
                                        <input class="form-control form-white"  type="text" id="check_number"  />
                                        <input class="form-control form-white"  type="hidden"id="id_check"  />
                                    </div>
                                    <div class="col-4 mt-4">
                                        <label class="control-label">Bom para</label>
                                        <input class="form-control form-white"  type="date" id="check_maxdate"  />
                                    </div>
                                    <div class="col-12 mt-4">
                                        <label class="control-label">Valor</label>
                                        <input class="form-control form-white"  type="text" id="check_value"  />
                                    </div>

                                    <div class="col-12 mt-4"  id="tipo">
                                        <label class="control-label col-12 ">Tipo</label>
                                        <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" onclick="loadCashbooks()" name="cashbook_type" id="cashbook_type_r" value="0">
                                          <label class="form-check-label" for="flexRadioDefault2">
                                              Receita
                                          </label>
                                        </div>
                                        <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" onclick="loadCashbooks()" name="cashbook_type" id="cashbook_type_d" value="1">
                                          <label class="form-check-label" for="flexRadioDefault2">
                                              Despesa
                                          </label>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                      <label class="control-label "></label>
                                      <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="check_status" name="check_status" value="1">
                                        <label class="form-check-label" for="flexSwitchCheckDefault">Cheque baixado?</label>
                                      </div>    
                                    </div>
                                    <div class="col-12 mt-4">
                                      <label class="control-label "></label>
                                      <div class="form-check form-switch">
                                        <input class="form-check-input" onclick="showElement('#check_person')" type="checkbox" id="check_nominal" name="check_nominal" value="1">
                                        <label class="form-check-label" for="flexSwitchCheckDefault">Nominal?</label>
                                      </div>    
                                    </div>
                                    <div class="col-12 mt-4" style="display:none;" id="check_person">
                                        <label class="control-label">Nome</label>
                                        <input class="form-control form-white"  type="text"id="check_person_name"  />
                                    </div>
                                    <div class="col-12 mt-4" id="check_crossed_menu">
                                      <label class="control-label "></label>
                                      <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="check_crossed" name="check_crossed" value="1">
                                        <label class="form-check-label" for="flexSwitchCheckDefault">Cruzado?</label>
                                      </div>    
                                    </div>
                                    <div class="col-12 mt-4" id="vincula">
                                      <label class="control-label "></label>
                                      <div class="form-check form-switch">
                                        <input class="form-check-input" onclick="showElement2('#cashbooklist')" type="checkbox" id="cashbook" name="cashbook">
                                        <label class="form-check-label" for="flexSwitchCheckDefault">Vinculado à registro?</label>
                                      </div>    
                                    </div>
                                    <div class="col-md-12 mt-4 form-group" style="display:none;" id="cashbooklist">
                                      <label>Definir o vinculo</label>
                                      <select class="form-control select2" required id="id_cashbook" name="id_cashbook">
                                      </select>
                                    </div>
                                </div>
                              </form>
                            </div>
                            <div class="modal-footer">
                              <button type="button"  id="salvar" class="btn btn-info waves-effect waves-light " 
                                onclick="storeCheck()" >Salvar
                              </button>
                              <button type="button"  id="editar" class="btn btn-info waves-effect waves-light " 
                                onclick="editCheckStore()" >Editar
                              </button>
                              <button type="button" class="btn btn-secondary waves-effect"
                                data-bs-dismiss="modal" onclick="$('#add-new-event').hide()" id="close-button2">Cancelar
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                <!-- END MODAL -->

               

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
$(function(){
    listChecks();
    $('#editar').hide();
});

function listChecks(){
  $('#list-Checks').DataTable( {
      processing: true,
      //serverSide: true,
      autoWidth: true,
      responsive: true,
      "dom": '<"pull-right"f><"pull-left"l>tip',
      "language": {
            "lengthMenu": "Exibindo _MENU_ registros por página",
            "zeroRecords": "Nenhum registro",
            "info": "Exibindo a página _PAGE_ de _PAGES_",
            "infoEmpty": "Nenhum registro",
            "infoFiltered": "(Exibindo _MAX_ resultados)",
            "sSearch":       	"Pesquisar",
            "oPaginate": {
                "sFirst":    	"Primeira",
                "sPrevious": 	"<",
                "sNext":     	">",
                "sLast":     	"Ultima"
            },
      },
      ajax: {
        url: "{{route('financial.listChecks')}}",
        dataSrc: 'data'
      },
      columns: [
          { data: 'id_check' },
          { data: 'check_number' },
          { data: 'check_crossed', render: function(data){
              if(data == 1){
                return 'SIM'
              }else{
                return 'NÃO'
              }
          } },
          { data: 'check_nominal', render:  function(data){
              if(data == 1){
                return 'SIM'
              }else{
                return 'NÃO'
              }
          } },
          { data: 'check_person_name' },
          { data: 'date_format' },
          { data: 'check_value', render: function(data){
              return data.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
          }},
          { data: 'check_status', render: function(data){
              if(data == 0){
                return '<span class="badge bg-warning">Em aberto</span>'
              }else{
                return '<span class="badge bg-success">Baixado</span>'
              }
          }},
          { data: 'data_baixa'},
          { data:'vinculos'},
          { data: null, render: function(data, idx, tp){
            return '<div class="action-btn" style="float: right; font-size: 22px;">'
                      +'<a href="#" onclick="editCheck('+data.id_check+')" class="text-primary edit">'
                        +'<i class="mdi mdi-eye"></i>'
                      +'</a>'
                      +'<a href="javascript:void(0)" onclick="openModalDeleteCheck('+data.id_check+')" class="text-danger delete ">'
                        +'<i class="mdi mdi-delete"></i>'
                      +'</a>'
                    +'</div>';
          }}
          
      ]
  });
}

function openModalDeleteCheck(user_id){
  $("#modal-delete-user").modal('show');
  $("#modal-delete-user-id_user").val(user_id);
}

function deleteCheck(){
  $id = $("#modal-delete-user-id_user").val();
  $.ajax({
    url : "/financial/"+$id+'/removeChecks',
    type : 'delete',
    data : {'_token': "{{csrf_token()}}"},
    beforeSend : function(){
      // chamar loading.
    }
  })
  .done(function(msg){
    $('#list-Checks').DataTable().destroy()  

    setTimeout(() => {
      listChecks();
    }, 500);
    
    $("#modal-delete-user").modal('hide');
    successmsg("usuario deletado com sucesso!!!");
  })
  .fail(function(jqXHR, textStatus, msg){
    // chamar função de erro
    errormsg("Não foi possivel deletar o usuario");
  });
}

function showElement($this){
  $($this).slideToggle();
}
function showElement2($this){
  $($this).slideToggle();
  loadCashbooks();
}
function loadCashbooks(){
  $("#id_cashbook").select2({
    placeholder: 'Escolha o registro',
    ajax: {
    url: '{{route("financial.getAllCashbook")}}',
    type: 'get',
    dataType: 'json',
    delay: 250,
    processResults: function (data) {
        return {
            results: $.map(data, function(obj) {
              if(obj.type == $("[name='cashbook_type']:checked").val()){
                return { id: obj.id, text: obj.description +' ( '+obj.name+' )' };
              }
            })
        };
    },
    cache: true
    }
  });
}

function storeCheck(){
  $.ajax({
      url : "{{route('financial.storeCheck')}}",
      type : 'post',
      data : {
          '_token': "{{csrf_token()}}",
          'check_number' : $('#check_number').val(),
          'cashbook_type' : $("[name='cashbook_type']:checked").val(),
          'cashbook' : $("[name='cashbook']:checked").val(),
          'id_cashbook' : $("#id_cashbook").val(),
          'check_maxdate' : $('#check_maxdate').val(),
          'check_value' : $('#check_value').val(),
          'check_crossed' : $("[name='check_crossed']:checked").val(),
          'check_nominal' : $("[name='check_nominal']:checked").val(),
          'check_person_name' : $('#check_person_name').val(),
          'check_status' : $("[name='check_status']:checked").val(),
      },
      beforeSend : function(){
          // chamar loading.
          $('.preloader').show()
      }
  })
  .done(function(data){
      $('.preloader').hide()
      successmsg("Registro salvo com sucesso!");
      setTimeout(() => {
          window.location.replace("{{route('financial.Checks')}}")
      }, 1500);
  })
  .fail(function(jqXHR, textStatus, msg){
      // chamar função de erro
      errormsg("Não foi possivel inserir o registro!");
  });
}

function editCheck(id){
  $.ajax({
      url : "{{route('financial.editCheck', '')}}/"+id,
      type : 'get',
      data : {'_token': "{{csrf_token()}}"},
      beforeSend : function(){
          // chamar loading.
      }
  })
  .done(function(data){
      $('.preloader').hide()
      $('#add-new-event').show()
      $("#salvar").hide();
      $("#editar").show();

      $('#check_number').val(data.check_number)
      $('#id_check').val(data.id_check)
      $('#check_value').val(data.check_value)
      $('#check_maxdate').val(data.check_maxdate.substr(0,10))
      $('#tipo').hide();
      if(data.check_status == 1){

        $('#check_status').click() 

      }

      if(data.check_nominal == 1){

        $('#check_nominal').click() 

        $('#check_person_name').val(data.check_person_name)
      }
      if(data.check_crossed == 1){

        $('#check_crossed').click() 

      }
      $('#vincula').hide()
  
  })
  .fail(function(jqXHR, textStatus, msg){
      // chamar função de erro
      errormsg("Não foi possivel editar o registro!");
  });
}

function editCheckStore(){
  $.ajax({
      url : "{{route('financial.editCheckStore','')}}/"+$('#id_check').val(),
      type : 'post',
      data : {
          '_token': "{{csrf_token()}}",
          'check_number' : $('#check_number').val(),
          'check_maxdate' : $('#check_maxdate').val(),
          'check_value' : $('#check_value').val(),
          'check_crossed' : $("[name='check_crossed']:checked").val(),
          'check_nominal' : $("[name='check_nominal']:checked").val(),
          'check_person_name' : $('#check_person_name').val(),
      },
      beforeSend : function(){
          // chamar loading.
      }
  })
  .done(function(data){
      successmsg("Registro salvo com sucesso!");
      setTimeout(() => {
          window.location.replace("{{route('financial.Checks')}}")
      }, 1500);
  })
  .fail(function(jqXHR, textStatus, msg){
      // chamar função de erro
      errormsg("Não foi possivel inserir o registro!");
  });
}

$("#close-button").on("click",function(){
  $("#salvar").show();
  $("#editar").hide();
  $('#check_number').val("")
  $('#check_value').val("")
  $('#check_maxdate').val("")
  $('#tipo').show();
  if($('#check_nominal').is(':checked') == true){

    $('#check_nominal').click();

  }
  
  $('#check_status').prop("checked", false);
  $('#check_nominal').prop("checked", false);
  $('#check_person_name').val("")
  $('#id_check').val("")
  $('#check_crossed').prop("checked", false);
  $('#vincula').show()
})
$("#close-button2").on("click",function(){
  $("#salvar").show();
  $("#editar").hide();
  $('#check_number').val("")
  $('#check_value').val("")
  $('#check_maxdate').val("")
  $('#tipo').show();
  if($('#check_nominal').is(':checked') == true){

    $('#check_nominal').click();

  }
  
  $('#check_status').prop("checked", false);
  $('#check_nominal').prop("checked", false);
  $('#check_person_name').val("")
  $('#id_check').val("")
  $('#check_crossed').prop("checked", false);
  $('#vincula').show()
})
</script>


@endpush
