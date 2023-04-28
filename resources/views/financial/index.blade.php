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
          <h4 class="card-title">Listagem de lançamentos</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="#" data-bs-toggle="modal" data-bs-target="#add-new-event">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Novo lançamento </button>
              </a>
            </div>
            <div class="btn-group">
              <a href="{{route('financial.calendar')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Calendário </button>
              </a>
            </div>
          </div>
        </div>
          <table id="list-cashbooks" class="table table-responsive table-striped table-bordered nowrap display">
            <thead>
              <tr>
                <th></th>
                <th>Descrição</th>
                <th>NFE</th>
                <th>Data da criação</th>
                <th>Data referência</th>
                <th>Valor</th>
                <th>Tipo</th>
                <th>Status</th>
                <th>Data da quitação</th>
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
                <button type="button" onclick="deleteCashbook()" class="btn btn-danger font-medium">SIM</button>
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
                <h4 class="modal-title" id="title-modal"><strong>Registrar</strong> nova movimentação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hideModal()"></button>
            </div>
            <div class="modal-body">
                <form>
                    @csrf
                    <div class="row">
                        <div class="col-8 mt-4">
                            <label class="control-label">Descrição</label>
                            <input class="form-control form-white"  type="text"id="cashbook_description"  />
                            <input class="form-control form-white"  type="hidden"id="id_cashbook"  />
                            
                        </div>
                        <div class="col-4 mt-4">
                            <label class="control-label">Data</label>
                            <input class="form-control form-white"  type="date"id="cashbook_date"  />
                        </div>
                        <div class="col-12 mt-4">
                            <label class="control-label">Valor</label>
                            <input class="form-control form-white"  type="text"id="cashbook_value"  />
                            
                        </div>

                        <div class="col-12 mt-4"  id="tipo">
                            <label class="control-label col-12 ">Tipo</label>
                            <div class="form-check-inline">
                                    <input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_r" onchange="showElement('#paymenteToggle')" value="0">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Receita
                                    </label>
                                </div>
                                <div class="form-check-inline">
                                    <input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_d" onchange="showElement('#paymenteToggle')" value="1">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Despesa
                                    </label>
                                </div>
                        </div>
                        

                        
                        
                        
                        <div class="col-4 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" onclick="showElement('#recurrence_number')" type="checkbox" id="cashbook_recurrence">
                                <label class="form-check-label" for="flexSwitchCheckDefault">Recorrente?</label>
                            </div>
                            

                        </div>
                        <div class="col-6 mt-4" style="display:none" id="recurrence_number">
                                <label class="control-label">Numero de repetições</label>
                                <input class="form-control form-white"   type="number" id="cashbook_recurrencetime" />
                        </div>

                        <div class="col-12 mt-4" style="display:none" id="paymenteToggle">
                            <label class="control-label "></label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" onclick="showElement('#paymentInformation')" type="checkbox" id="cashbook_paymentinfo">
                                <label class="form-check-label" for="flexSwitchCheckDefault">Informações de pagamento?</label>
                            </div>
                            

                        </div>
                        <div class="col-12" style="display:none" id="paymentInformation">
                            <div class="col-12 mt-4"  >
                                    <label class="control-label">Metodo</label>
                                    <select class="form-control form-white" onchange="showPaymentsInfo(this)" id="cashbook_paymentinfotype">
                                        <option ></option>
                                        <option value="1">Cartão</option>
                                        <option value="2">Boleto</option>
                                        <option value="3">Dinheiro</option>
                                        <option value="4">PIX</option>
                                        <option value="5">TED</option>
                                        <option value="6">Cheque</option>
                                    </select>
                            </div>

                            <div class="col-12 mt-4" style="display:none" id="pixKey">
                                <label class="control-label">Chave Pix</label>
                                <input class="form-control form-white"   type="text"
                                    id="cashbook_pixkey" />
                            </div>
                            <div class="row col-12" style="display:none" id="bancInfo">
                                <div class="col-8 mt-4" >
                                    <label class="control-label">Banco</label>
                                    <input class="form-control form-white"   type="text"
                                        id="cashbook_pibank" />
                                </div>
                                
                                <div class="col-4 mt-4" >
                                    <label class="control-label">Agência</label>
                                    <input class="form-control form-white"   type="text"
                                        id="cashbook_piagency" />
                                </div>

                                <div class="col-8 mt-4" >
                                    <label class="control-label">Conta</label>
                                    <input class="form-control form-white"   type="text"
                                        id="cashbook_piaccount" />
                                </div>

                            </div>

                        </div>
                        
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button"  id="salvar" class="btn btn-info waves-effect waves-light " 
                    onclick="storeCashbook()">Save
                </button>
                <button type="button" class="btn btn-secondary waves-effect"
                    data-bs-dismiss="modal" onclick="hideModal()">Close
                </button>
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
            listCashbooks();
        });

        function listCashbooks(){
          $('#list-cashbooks').DataTable( {
              processing: true,
              //serverSide: true,
              autoWidth: true,
              columnDefs: [
                { responsivePriority: 1, targets: 1 },
                { responsivePriority: 2, targets: -1 }
              ],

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
                url: "{{route('financial.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_cashbook' },
                  { data: 'cashbook_description' },
                  { data: null, render: function(data) {
                    if(data['nf_pdf'] && data['nf_id'])
                      return '<a target="_blank" href="'+data['nf_pdf']+'">'+data['nf_id']+'</a>'
                    else
                      return data['nf_id'] ? data['nf_id'] : '';
                  }},
                  { data: 'date_format_create' },
                  { data: null, render: function(data){
                    if(data['status'] === 'Em abertoA'){
                      return data['date_format']+' <span class="badge bg-warning"><i class="fas fa-exclamation"></i></span>'
                    }
                    else if(data['status'] === 'Quitação parcialA'){
                      return data['date_format']+' <span class="badge bg-warning"><i class="fas fa-exclamation"></i></span>'
                    }else{
                      return data['date_format']
                    }
                  } },
                  { data: 'cashbook_value', render: function(data){
                      return data.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
                  }},
                  { data: 'cashbook_type', render: function(data){
                      if(data == 1){
                        return '<span class="badge bg-danger">Despesa</span>'
                      }else{
                        return '<span class="badge bg-success">Receita</span>'
                      }
                  }},
                  { data: null, render: function(data){
                    if(data['status'] === 'Em aberto'){
                      return '<span class="badge bg-danger">Em aberto</span>'
                    }
                    else if(data['status'] === 'Em abertoA'){
                      return '<span class="badge bg-danger">Em aberto</span>'
                    }
                    else if(data['status'] === 'Quitação parcial'){
                      return '<span class="badge bg-warning">Quitação parcial</span>'
                    }
                    else if(data['status'] === 'Quitação parcialA'){
                      return '<span class="badge bg-warning">Quitação parcial</span>'
                    }else{
                      return '<span class="badge bg-info">Quitado</span>'
                    }
                     
                  }},
                  { data: 'data_quitacao', render: function(data){
                    if (data !== null) {
                      return data;
                    }else{
                      return '';
                    }
                  }},
                  { data: null, render: function(data, idx, tp){
                    return '<div class="action-btn" style="float: right; font-size: 22px;">'
                              +'<a href="financial/cashbooks/'+data.id_cashbook+'/edit" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="openModalDeleteCashbook('+data.id_cashbook+')" class="text-danger delete ">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }}
                  
              ]
          });
        }

        function openModalDeleteCashbook(user_id){
          $("#modal-delete-user").modal('show');
          $("#modal-delete-user-id_user").val(user_id);
        }


        function deleteCashbook(){
          $id = $("#modal-delete-user-id_user").val();
          $.ajax({
            url : "/financial/"+$id+'/removeCashbook',
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-cashbooks').DataTable().destroy()  

            setTimeout(() => {
              listCashbooks();
            }, 500);
            
            $("#modal-delete-user").modal('hide');
            successmsg("usuario deletado com sucesso!!!");
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar o usuario");
          });
        }
        function storeCashbook(){

$.ajax({
    url : "{{route('financial.storeCashbook')}}",
    type : 'post',
    data : {
        '_token': "{{csrf_token()}}",
        'cashbook_description' : $('#cashbook_description').val(),
        'cashbook_type' : $("[name='cashbook_type']:checked").val(),
        'cashbook_date' : $('#cashbook_date').val(),
        'cashbook_value' : $('#cashbook_value').val(),
        'cashbook_recurrence' : $('#cashbook_recurrence').val(),
        'cashbook_recurrencetime' : $('#cashbook_recurrencetime').val(),
        'cashbook_paymentinfo' : $('#cashbook_paymentinfo').val(),
        'cashbook_paymentinfotype' : $('#cashbook_paymentinfotype').val(),
        'cashbook_pixkey' : $('#cashbook_pixkey').val(),
        'cashbook_pibank' : $('#cashbook_pibank').val(),
        'cashbook_piagency' : $('#cashbook_piagency').val(),
        'cashbook_piaccount' : $('#cashbook_piaccount').val(),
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
        window.location.replace("{{route('financial.index')}}")
    }, 1500);
})
.fail(function(jqXHR, textStatus, msg){
    // chamar função de erro
    errormsg("Não foi possivel inserir o registro!");
});
}

function showElement($this){
    $($this).slideToggle();
}

function showPaymentsInfo($this){
    

    if($($this).val() == 4){
        $('#pixKey').show(300);
        $('#bancInfo').hide(300);
        
    }
    if($($this).val() == 5){
        $('#bancInfo').show(300);
        $('#pixKey').hide(300);
    }
        
}
$( document ).ready(function() {
  $('#editar').hide();
  $('#apagar').hide();
  $('#cashbook_type_r').attr('checked', 'checked')
})

function hideModal(){
    $('#editar').hide();
    $('#apagar').hide();
    $('#salvar').show();
    $('#tipo').html('')
    $('#tipo').html('<label class="control-label col-12 ">Tipo</label>'+
                    '<div class="form-check-inline">'+
                            '<input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_r" checked="checked" onchange="showElement(`#paymenteToggle`)">'+
                            '<label class="form-check-label" for="flexRadioDefault2">'+
                                'Receita'+
                            '</label>'+
                        '</div>'+
                        '<div class="form-check-inline">'+
                            '<input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_d" onchange="showElement(`#paymenteToggle`)">'+
                            '<label class="form-check-label" for="flexRadioDefault2">'+
                                'Despesa'+
                            '</label>'+
                        '</div>'
        )
    $('#cashbook_paymentinfo').removeAttr('checked')
    $('#cashbook_recurrence').removeAttr('checked')
 
    $('#cashbook_paymentinfotype').val('').change()
    $('#cashbook_recurrencetime').val('')
    $('#cashbook_value').val('')
    $('#cashbook_date').val('')
    $('#cashbook_pixkey').val('')
    $('#cashbook_pibank').val('')
    $('#cashbook_piagency').val('')
    $('#cashbook_piaccount').val('') 
    $('#cashbook_description').val('')
    $('#id_cashbook').val('') 
    $('#pixKey').hide(300);
    $('#bancInfo').hide(300);
    $('#paymentInformation').hide(300);
    $('#paymenteToggle').hide(300);
    $('#recurrence_number').hide(300);
    $('#add-new-event').hide();
    
}
    </script>


@endpush
