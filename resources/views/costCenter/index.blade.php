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
          <h4 class="card-title">Centro de Custo</h4>
          <div class="ms-auto">
            <div class="btn-group">
              
                <button type="button" onclick="openModalCreateCostCenter()" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" > Novo Centro de Custo </button>
              
            </div>
          </div>
        </div>
        <div>
            <table id="list-cost-center" class="table table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Status</th>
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


<!-- Modal cost editcenter create -->
<div id="modal-costcenter-create" class="modal fade" tabindex="-1"aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title h4" id="exampleModalFullscreenLabel">Novo Centro de Custo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  
         <div class="modal-body">
            <form class="ps-3 pe-3" action="#">
               
               <div class="mb-3">
                  <label for="emailaddress">Nome</label>
                  <input class="form-control" type="text" id="cost_center_name" name="cost_center_name"
                     required="">
               </div>
               <div class="mb-3">
                  <div class="form-check">
                  <div class="col-sm-4">
                    <div class="custom-control custom-radio">
                      <input type="radio" id="cost_center_active" name="cost_center_active" class="form-check-input">
                      <label class="form-check-label" for="customRadio1">Ativo</label>
                    </div>
                    <div class="custom-control custom-radio">
                      <input type="radio" id="cost_center_active" name="cost_center_active" class="form-check-input">
                      <label class="form-check-label" for="customRadio2">Inativo</label>
                    </div> 
                  </div>
                  </div>
               </div>
               <div class="mb-3 text-center">
                  <button class="btn btn-light-info text-info font-weight-medium" type="submit">Salvar</button>
                  <button class="btn btn-danger text-info font-weight-medium" data-bs-dismiss="modal">Cancelar</button>
               </div>
            </form>
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal cost center edit -->
<div id="modal-costcenter-edit" class="modal fade" tabindex="-1"aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title h4" id="exampleModalFullscreenLabel">Novo Centro de Custo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  
         <div class="modal-body">
            <form class="ps-3 pe-3" action="#">
               
               <div class="mb-3">
                  <label for="emailaddress">Nome</label>
                  <input class="form-control" type="text" id="cost_center_name" name="cost_center_name"
                     required="">
               </div>
               <div class="mb-3">
                  <div class="form-check">
                  <div class="col-sm-4">
                    <div class="custom-control custom-radio">
                      <input type="radio" id="cost_center_active" name="cost_center_active" class="form-check-input">
                      <label class="form-check-label" for="customRadio1">Ativo</label>
                    </div>
                    <div class="custom-control custom-radio">
                      <input type="radio" id="cost_center_active" name="cost_center_active" class="form-check-input">
                      <label class="form-check-label" for="customRadio2">Inativo</label>
                    </div> 
                  </div>
                  </div>
               </div>
               <div class="mb-3 text-center">
                  <button class="btn btn-light-info text-info font-weight-medium" type="submit">Salvar</button>
                  <button class="btn btn-danger text-info font-weight-medium" data-bs-dismiss="modal">Cancelar</button>
               </div>
            </form>
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal cost center delte -->
<div id="modal-delete-costcenter" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-transaction-id-transaction">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Centro de Custo
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteTransaction()" class="btn btn-danger font-medium">SIM</button>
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
            listCostCenter();
        });

        function listCostCenter(){
          $('#list-cost-center').DataTable( {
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
                url: "{{route('cost_center.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_cost_center' },
                  { data: 'cost_center_name' },
                  { data: 'cost_center_active' },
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

        function openModalCreateCostCenter(){
          console.log('teste');
          $("#modal-costcenter-create").modal('show');
        }

        function openModalDeleteCostCenter(bank_account_id){
          $("#modal-transaction-delete").modal('show');
          $("#modal-delete-transaction-id-transaction").val(bank_account_id);
        }

        function deleteCostCenter(){
          $id = $("#modal-delete-transaction-id-transaction").val();
          $.ajax({
            url : "/transations/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-clients').DataTable().destroy()
            $("#modal-transaction-delete").modal('hide');
            successmsg("Centro de custo deletado com sucesso!!!");
            listClients();
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar o centro de custo");
          });
        }
    </script>

@endpush
