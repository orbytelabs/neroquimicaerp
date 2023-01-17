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
          <h4 class="card-title">Listagem de Estoque</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="javascript:void(0)" onclick="openModalCreateStock()">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Novo Estoque </button>
              </a>
            </div>
          </div>
        </div>
        <div>
            <table id="list-stocks" class="table table-striped table-responsive table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Setor</th>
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

<!-- Modal create stock -->
<div id="modal-create-stock" class="modal fade" tabindex="-1"
    aria-labelledby="success-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-create-stock-id_stock">
            <div class="modal-header modal-colored-header bg-success text-white">
                <h4 class="modal-title" id="success-header-modalLabel">Novo Estoque
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-modal-create-stock">
                    @csrf
                    <div class="mb-3 row">
                        <div class="col-md-6 form-group">
                            <label>Nome<span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="stock_name"
                                id="modal-create-stock-stock_name"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Setor<span class="text-danger">*</span></label>
                            <select 
                                id="modal-create-stock-id_department"
                                name="id_department"
                                class="form-control select2"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                            >

                            </select>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Descrição<span class="text-danger">*</span></label>
                            <div class="controls">
                                <textarea
                                autocomplete="off"
                                type="text"
                                name="stock_description"
                                id="modal-create-stock-stock_description"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" checked type="checkbox" role="switch" name="stock_active" id="modal-create-stock-stock_active">
                                <label class="form-check-label text-info" for="modal-create-stock-stock_active">Estoque ativo?</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="storeStock()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal edit stock -->
<div id="modal-edit-stock" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-edit-stock-id_stock">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Editar Estoque
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-modal-edit-stock">
                    @csrf
                    <input type="hidden" id="modal-edit-stock-id_stock">
                    <div class="mb-3 row">
                        <div class="col-md-6 form-group">
                            <label>Nome<span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="stock_name"
                                id="modal-edit-stock-stock_name"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Setor<span class="text-danger">*</span></label>
                            <div class="controls">
                                <select 
                                    id="modal-edit-stock-id_department"
                                    name="id_department"
                                    class="form-control select2"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                >
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Descrição<span class="text-danger">*</span></label>
                            <div class="controls">
                                <textarea
                                autocomplete="off"
                                type="text"
                                name="stock_description"
                                id="modal-edit-stock-stock_description"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="stock_active" id="modal-edit-stock-stock_active">
                                <label class="form-check-label text-info" for="modal-edit-stock-stock_active">Estoque ativo?</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="updateStock()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal delete stock -->
<div id="modal-delete-stock" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-stock-id_stock">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Estoque
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um estoque, todos os dados atrelados a ele serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteStock()" class="btn btn-danger font-medium">SIM</button>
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
    <!-- select2 -->
    <script>
      !(function (window, document, $) {
        "use strict";
      })(window, document, jQuery);

        $(function(){
            listStocks();
            $("#modal-edit-stock-id_department, #modal-create-stock-id_department").select2({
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
        });

        function listStocks(){
          $('#list-stocks').DataTable( {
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
                url: "{{route('stocks.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_stock' },
                  { data: 'stock_name' },
                  { data: 'stock_description' },
                  { data: 'department_name' },
                  { data: 'stock_active', render: function(data){
                    return (data == 0 ? "Inativo" : "Ativo");
                  }},
                  { data: null, render: function(data, idx, tp){
                    return '<div class="action-btn" style="float: right; font-size: 22px;">'
                              +'<a href="javascript:void(0)" onclick="openModalEditStock('+data.id_stock+')" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="openModalDeleteStock('+data.id_stock+')" class="text-danger delete ">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }},
              ]
          });
        }

        function openModalCreateStock(){
          $("#modal-create-stock").modal('show');
          $("#modal-create-stock-stock_name").val("")
          $("#modal-create-stock-stock_description").val("")
          $("#modal-create-stock-id_department").val("").change();
        }

        function storeStock(){
          // to do
          $.ajax({
            url : "{{route('stocks.store')}}",
            type : 'post',
            data : $("#form-modal-create-stock").serialize(),
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            // chamar função de acerto.
            successmsg("Estoque cadastrada com sucesso!!!");
            setTimeout(() => {
              window.location.replace("{{route('stocks.index')}}")
            }, 1500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Erro ao tentar cadastrar a estoque");
          });
        }

        function openModalEditStock(stock_id){
          $("#modal-edit-stock").modal('show');
          $("#modal-edit-stock-id_stock").val(stock_id);
          $("#modal-edit-stock-stock_name").val("")
          $("#modal-edit-stock-stock_description").val("")
          $("#modal-edit-stock-id_department").val("").change();
          

          $.ajax({
            url : "/stocks/"+stock_id+"/show",
            type : 'get',
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
            console.log(data)
            $("#modal-edit-stock-stock_name").val(data['stock_name'])
            $("#modal-edit-stock-stock_description").val(data['stock_description'])
            option = "<option value='"+data['id_department']+"' selected>"+data['department_name']+"</option>"
            $("#modal-edit-stock-id_department").html(option);
            $("#modal-edit-stock-stock_active").prop('checked', (data['stock_active'] == 1 ? true : false));
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Ocorreu um erro!!");
          });
        }

        function updateStock(){
          // to do
          stock_id = $("#modal-edit-stock-id_stock").val()
          $.ajax({
            url : "/stocks/"+stock_id,
            type : 'put',
            data : $("#form-modal-edit-stock").serialize(),
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            // chamar função de acerto.
            successmsg("Estoque atualizado com sucesso!!!");
            setTimeout(() => {
              window.location.replace("{{route('stocks.index')}}")
            }, 1500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Erro ao tentar atualizar a estoque");
          });
        }

        function openModalDeleteStock(stock_id){
          $("#modal-delete-stock").modal('show');
          $("#modal-delete-stock-id_stock").val(stock_id);
        }

        function deleteStock(){
          $id = $("#modal-delete-stock-id_stock").val();
          $.ajax({
            url : "/stocks/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-stocks').DataTable().destroy()
            $("#modal-delete-stock").modal('hide');
            successmsg("Estoque deletado com sucesso!!!");
            
            setTimeout(() => {
              listStocks();  
            }, 500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar o Estoque");
          });
        }
    </script>

@endpush
