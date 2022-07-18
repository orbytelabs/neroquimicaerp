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
          <h4 class="card-title">Produtos Patrimoniados</h4>
          <div class="ms-auto">
            <div class="btn-group">
            </div>
          </div>
        </div>
        <div>
            <table id="list-tippings" class="table table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Tag</th>
                    <th>Produto</th>
                    <th>Serial</th>
                    <th>Marca</th>
                    <th>Setor</th>
                    <th>Patrimonio</th>
                    <th>Aquisição</th>
                    <th>Valor Residual</th>
                    <th>Status</th>
                    <th>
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

<!-- Modal write off patrimony -->
<div id="modal-write-off-patrimony" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-write-off-patrimony-id_patrimony">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Dar baixa no patrimonio
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao dar baixa em um produto patrimoniado, não será possível voltar atrás.
                </p>
                <p>Realmente deseja seguir com essa ação? se sim, escolha um motivo da baixa.
                </p>
                <p>Motivo da baixa:</p>
                <select class="form-control select2" id="modal-write-off-patrimony-status">
                  <option value="Venda">Venda</option>
                  <option value="Perda">Perda</option>
                  <option value="Danificado">Danificado</option>
                  <option value="Doação">Doação</option>
                </select>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
              <button type="button" onclick="writeOffPatrimony()" class="btn btn-danger font-medium">SIM</button>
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
          listProductsPatrimony()
          $(".select2").select2();
        });

        function listProductsPatrimony(){
          $('#list-tippings').DataTable( {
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
              url: "{{route('product_patrimony.list')}}",
              dataSrc: 'data'
            },
            columns: [
              { data: 'id_product_patrimony', name: 'id_product_patrimony'},
              { data: 'product_patrimony_tag', name: 'product_patrimony_tag'},
              { data: 'p_name', name: 'CONCAT("(", product_sku, ") ", product_name)'},
              { data: 'product_patrimony_serial', name: 'product_patrimony_serial'},
              { data: 'product_patrimony_brand', name: 'product_patrimony_brand'},
              { data: 'department_name', name: 'department_name'},
              { data: 'patrimony_date', name: 'DATE_FORMAT(product_patrimony_date, "%d/%m/%Y")'},
              { data: 'acquisition_date', name: 'DATE_FORMAT(product_patrimony_acquisition_date, "%d/%m/%Y")'},
              { data: null, name: 'product_patrimony_price', render: function(data){
                var valor = data['product_patrimony_price'] * (1-(data['product_category_depreciation']/100*data['time_different']));
                return valor.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
              }},
              { data: 'product_patrimony_status', name: 'product_patrimony_status'},
              { data: null, render: function(data, idx, tp){
                var html = '<div  class="action-btn" style="float: right; font-size: 22px;">';
                  if(data.product_patrimony_status == 'Ativo'){
                    html += '<a href="javascript:void(0);" onClick="openModalWriteOffPatrimony('+data.id_product_patrimony+')" class="text-danger edit">'
                                  +'<i class="mdi mdi-clipboard-arrow-down"></i>'
                              +'</a>';
                  }
                      html += '<a href="product_patrimony/'+data.id_product_patrimony+'/edit" class="text-primary edit">'
                                  +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                          +'</div>';
                return html;
              }},
            ]
          });
        }

        
        function openModalWriteOffPatrimony(id){
          $("#modal-write-off-patrimony").modal('show');
          $("#modal-write-off-patrimony-id_patrimony").val(id);
        }

        function writeOffPatrimony(){
          $id = $("#modal-write-off-patrimony-id_patrimony").val();
          $.ajax({
            url : "/product_patrimony/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}", 'status': $("#modal-write-off-patrimony-status").val()},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            successmsg("Baixa realizada com sucesso!!!");
            setTimeout(() => {
              window.location.replace("{{route('product_patrimony.index')}}")
          }, 1500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel realizar a baixa no produto");
          });
        }
    </script>

@endpush
