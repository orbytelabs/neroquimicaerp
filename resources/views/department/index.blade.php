@extends('layouts.layout')
@push('css')
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
          <h4 class="card-title">Listagem de Setores</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="javascript:void(0)" onclick="openModalCreateDepartment()">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Novo Setor </button>
              </a>
            </div>
          </div>
        </div>
        <div>
            <table id="list-departments" class="table table-responsive table-striped table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Centro de Custo</th>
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

<!-- Modal create department -->
<div id="modal-create-department" class="modal fade" tabindex="-1"
    aria-labelledby="success-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-create-department-id_department">
            <div class="modal-header modal-colored-header bg-success text-white">
                <h4 class="modal-title" id="success-header-modalLabel">Novo Setor
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-modal-create-department">
                    @csrf
                    <div class="mb-3 row">
                        <div class="col-md-6 form-group">
                            <label>Nome<span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="department_name"
                                id="modal-create-department-department_name"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Centro de custo<span class="text-danger">*</span></label>
                            <select 
                                id="modal-create-department-id_cost_center"
                                name="id_cost_center"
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
                                name="department_description"
                                id="modal-create-department-department_description"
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
                                <input class="form-check-input" checked type="checkbox" role="switch" name="department_active" id="modal-create-department-department_active">
                                <label class="form-check-label text-info" for="modal-create-department-department_active">Setor ativo?</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="storeDepartment()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal edit department -->
<div id="modal-edit-department" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-edit-department-id_department">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Editar Setor
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-modal-edit-department">
                    @csrf
                    <input type="hidden" id="modal-edit-department-id_department">
                    <div class="mb-3 row">
                        <div class="col-md-6 form-group">
                            <label>Nome<span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="department_name"
                                id="modal-edit-department-department_name"
                                class="form-control"
                                required
                                data-validation-required-message="Esse campo é obrigatório"
                                />
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Centro de Custo<span class="text-danger">*</span></label>
                            <div class="controls">
                                <select 
                                    id="modal-edit-department-id_cost_center"
                                    name="id_cost_center"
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
                                name="department_description"
                                id="modal-edit-department-department_description"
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
                                <input class="form-check-input" type="checkbox" role="switch" name="department_active" id="modal-edit-department-department_active">
                                <label class="form-check-label text-info" for="modal-edit-department-department_active">Setor ativo?</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="updateDepartment()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal delete department -->
<div id="modal-delete-department" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-department-id_department">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Setor
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um Setor, todos os dados atrelados a ele serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="deleteDepartment()" class="btn btn-danger font-medium">SIM</button>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{url('/js/pages/forms/select2/select2.js')}}"></script>

    <script>
        $(function(){
            listDepartments();

            $("#modal-edit-department-id_cost_center, #modal-create-department-id_cost_center").select2({
                placeholder: 'Escolha um Centro de custo',
                ajax: {
                    url: '{{route("cost_center.getToSelect")}}',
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

        function listDepartments(){
          $('#list-departments').DataTable( {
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
                url: "{{route('department.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_department' },
                  { data: 'department_name' },
                  { data: 'department_description' },
                  { data: 'cost_center_name' },
                  { data: 'department_active', render: function(data){
                    return (data == 0 ? "Inativo" : "Ativo");
                  }},
                  { data: null, render: function(data, idx, tp){
                    return '<div class="action-btn" style="float: right; font-size: 22px;">'
                              +'<a href="javascript:void(0)" onclick="openModalEditDepartment('+data.id_department+')" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="openModalDeleteDepartment('+data.id_department+')" class="text-danger delete ">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }},
              ]
          });
        }

        function openModalCreateDepartment(){
          $("#modal-create-department").modal('show');
          $("#modal-create-department-department_name").val("")
          $("#modal-create-department-department_description").val("")
          $("#modal-create-department-id_cost_center").val("").change();
        }

        function storeDepartment(){
          // to do
          $.ajax({
            url : "{{route('department.store')}}",
            type : 'post',
            data : $("#form-modal-create-department").serialize(),
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            // chamar função de acerto.
            successmsg("Setor cadastrada com sucesso!!!");
            setTimeout(() => {
              window.location.replace("{{route('department.index')}}")
            }, 1500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Erro ao tentar cadastrar a Setor");
          });
        }

        function openModalEditDepartment(department_id){
          $("#modal-edit-department").modal('show');
          $("#modal-edit-department-id_department").val(department_id);
          $("#modal-edit-department-department_name").val("")
          $("#modal-edit-department-department_description").val("")
          $("#modal-edit-department-id_cost_center").val("").change();
          

          $.ajax({
            url : "/department/"+department_id+"",
            type : 'get',
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
            $("#modal-edit-department-department_name").val(data['department_name'])
            $("#modal-edit-department-department_description").val(data['department_description']);
            option = "<option value='"+data['id_cost_center']+"' selected>"+data['cost_center_name']+"</option>"
            $("#modal-edit-department-id_cost_center").html(option);
            $("#modal-edit-department-department_active").prop('checked', (data['department_active'] == 1 ? true : false));
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Ocorreu um erro!!");
          });
        }

        function updateDepartment(){
          // to do
          department_id = $("#modal-edit-department-id_department").val()
          $.ajax({
            url : "/department/"+department_id,
            type : 'put',
            data : $("#form-modal-edit-department").serialize(),
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            // chamar função de acerto.
            successmsg("Setor atualizado com sucesso!!!");
            setTimeout(() => {
              window.location.replace("{{route('department.index')}}")
            }, 1500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Erro ao tentar atualizar a Setor");
          });
        }

        function openModalDeleteDepartment(department_id){
          $("#modal-delete-department").modal('show');
          $("#modal-delete-department-id_department").val(department_id);
        }

        function deleteDepartment(){
          $id = $("#modal-delete-department-id_department").val();
          $.ajax({
            url : "/department/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-departments').DataTable().destroy()
            $("#modal-delete-department").modal('hide');
            successmsg("Setor deletado com sucesso!!!");
            
            setTimeout(() => {
              listDepartments();  
            }, 500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar o Setor");
          });
        }
    </script>

@endpush
