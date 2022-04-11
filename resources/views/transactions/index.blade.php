@extends('layouts.layout')
@push('css')
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<style>
  .pull-left{float:left!important;}
  .pull-right{float:right!important;}
</style>
@endpush
@section('content')
<div class="row">
  <!-- Column -->
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Transações</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="{{route('clients.create')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Nova transação </button>
              </a>
            </div>
          </div>
        </div>
        <div>
            <table id="list-trasactions" class="table table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Data</th>
                    <th>Valor</th>
                    <th>Descrição</th>
                    <th>Tipo</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>



                </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
  <!-- Column -->
</div>

<!-- Modal transaction create -->
<div id="modal-transaction-create" class="modal fade" tabindex="-1"
    aria-labelledby="primary-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="control-label">Data:</label>  
              <input type="date" class="form-control">
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="control-label">Valor:</label>  
              <input type="number" class="form-control">
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="control-label">Descrição:</label>  
              <input type="text" class="form-control">
            </div>
          </div>
          <div class="col-sm-4">
            <div class="custom-control custom-radio">
              <input type="radio" id="customRadio1" name="customRadio" class="form-check-input">
              <label class="form-check-label" for="customRadio1">Toggle this custom radio</label>
            </div>
            <div class="custom-control custom-radio">
              <input type="radio" id="customRadio2" name="customRadio" class="form-check-input">
              <label class="form-check-label" for="customRadio2">Toggle this custom radio</label>
            </div> 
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
            listTransactions();
        });

        function listTransactions(){
          $('#list-trasactions').DataTable( {
              processing: true,
              serverSide: true,
              autoWidth: true,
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
                url: "{{route('transactions.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_bank_account_transaction' },
                  { data: 'bank_account_transaction_date' },
                  { data: 'bank_account_transaction_value' },
                  { data: 'bank_account_transaction_description' },
                  { data: 'bank_account_transaction_type' },
                  { data: null, render: function(data, idx, tp){
                    return '<div class="action-btn" style="float: right;">'
                              +'<a href="clients/'+data.id_bank_account_transaction+'/edit" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="openModalDeleteClient('+data.id_bank_account_transaction+')" class="text-danger delete ms-2">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }},
              ]
          });
        }

        function openModalDeleteClient(client_id){
          $("#modal-transaction-create").modal('show');
          $("#modal-delete-client-id_client").val(client_id);
        }

        function deleteClient(){
          $id = $("#modal-delete-client-id_client").val();
          $.ajax({
            url : "/clients/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-clients').DataTable().destroy()
            $("#modal-delete-client").modal('hide');
            successmsg("Cliente deletado com sucesso!!!");
            listClients();
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar o cliente");
          });
        }
    </script>

@endpush
