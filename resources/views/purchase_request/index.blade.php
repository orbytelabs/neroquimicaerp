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
          <h4 class="card-title">Listagem Solicitações de compra</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="{{route('purchase_request.create')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Nova Solicitação </button>
              </a>
            </div>
          </div>
        </div>
        <div>
            <table id="list-purchase_request" class="table table-striped table-responsive table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>OC</th>
                    <th>NF-e</th>
                    <th>Motivo da compra</th>
                    <th>Criado por</th>
                    <th>Comprador</th>
                    <th>Data Limite</th>
                    <th>Status</th>
                    <th>Ações</th>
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

<!-- Modal delete purchase_request -->
<div id="modal-delete-purchase_request" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-purchase_request-id_purchase_request">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Motivo de compra
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um Motivo, todos os dados atrelados a ele serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deletePurchaseReason()" class="btn btn-danger font-medium">SIM</button>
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
            list();
        });

        function list(){
          $('#list-purchase_request').DataTable( {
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
                url: "{{route('purchase_request.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_purchase_request' },
                  { data: 'id_purchase_order'},
                  { data: 'purchase_invoice_number'},
                  { data: 'purchase_reason_name'},
                  { data: 'u_name' },
                  { data: 'buyer_name'},
                  { data: 'custom_max_data'},
                  { data: null, render: function(data){
                    if(data.purchase_request_approved == 0)
                      return 'Reprovado';
                    if(data.purchase_request_status == 0)
                      return 'Aguardando Aprovação';
                    else if(data.purchase_request_status == 1)
                      return 'Aguardando Orçamento';
                    else if(data.purchase_request_status == 2)
                      return 'Aprovação do Orçamento';
                    else if(data.purchase_request_status == 3)
                      return 'Aguardando Ordem de Compra';
                    else if(data.purchase_request_status == 4)
                      return 'Aguardando Pagamento';
                    else if(data.purchase_request_status == 5)
                      return 'Aguardando Entrega';
                    else if(data.purchase_request_status == 6)
                      return 'Finalizado';
                    else if(data.purchase_request_status == 7)
                      return 'Ordem Cancelada';
                  }},
                  { data: null, render: function(data, idx, tp){
                    if(data.purchase_request_status == 0){
                      return '<div  class="action-btn" style="float: right; font-size: 22px;">'
                              +'<a href="javascript:void(0)" onclick="openModalDelete('+data.id_purchase_request+')" class="text-danger delete ">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                    }
                    
                    return '';
                  }},
              ]
          });
        }

        function openModalDelete(purchase_request_id){
          $("#modal-delete-purchase_request").modal('show');
          $("#modal-delete-purchase_request-id_purchase_request").val(purchase_request_id);
        }

        function deletePurchaseReason(){
          $id = $("#modal-delete-purchase_request-id_purchase_request").val();
          $.ajax({
            url : "/purchase_request/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-purchase_request').DataTable().destroy()
            $("#modal-delete-purchase_request").modal('hide');
            successmsg("Motivo deletado com sucesso!!!");

            setTimeout(() => {
              list();  
            }, 500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar o motivo");
          });
        }
    </script>

@endpush
