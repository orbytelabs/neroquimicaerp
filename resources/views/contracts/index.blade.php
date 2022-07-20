@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
   <div class="card">
      <div class="card-body">
      <div class="d-flex no-block align-items-center mb-4">
            <h4 class="card-title">Contratos</h4>
            <div class="ms-auto">
                <a href="{{route('contracts.create')}}">
                  <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Novo contrato </button>
                </a>
            </div>
          </div>
         @csrf
         <table id="list-contracts" class="table table-striped table-responsive table-bordered nowrap display">
            <thead>
               <tr>
                  <th class= "col-sm-1">#</th>
                  <th class= "col-sm-3">Cliente</th>
                  <th class= "col-sm-2">Valor Mensal</th>
                  <th class= "col-sm-2">Vencimento</th>
                  <th class= "col-sm-2">Status</th>
                  <th class= "col-sm-2">Ações</th>
               </tr>
            </thead>
            <tbody id="table-body">
           
            </tbody>
         </table>
      </div>
   </div>
</div>

<!-- Modal renovar contrato -->
<div id="modal-renew-contracts" class="modal fade bd-example-modal-lg" tabindex="-1"
    aria-labelledby="primary-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <input type="hidden" id="modal-renew-contracts-id_contract">
            <div class="modal-header modal-colored-header bg-success text-white">
                <h4 class="modal-title" id="primary-header-modalLabel">Deseja renovar contrato ?
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form autocomplete="off" class="mt-4" novalidate id="form-renew-contract">
                  @csrf
                    <div class="mb-3 row">
                      <div class="col-md-5 form-group">
                        <label>Valor Mensal</label>
                        <div class="controls">
                          <input
                            autocomplete="off"
                            type="number"
                            name="value_month_contract"
                            class="form-control"
                          />
                        </div>
                      </div>
                      <div class="col-md-5 form-group">
                        <label>Vencimento <span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="date"
                              name="contract_expiration"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-8 mt-5 ml-auto"> 
                        <label>Contrato PDF<span class="text-danger">*</span></label>
                        <input id="renew-contract_file" type="file" name="contract_file" class="form-control"/>
                      </div>
                    </div>
                    </div>
            </div>
            <div class="modal-footer">
                      <div class="row mt-4">
                              <div class="text-xs-right">
                                  <button type="button" class="btn text-secondary btn-light-secondary"data-bs-dismiss="modal">VOLTAR</button>
                                  <button type="button" onclick="RenewContracts()" class="btn btn-success font-medium">SALVAR</button>
                              </div>
                      </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal encerrar contrato -->
<div id="modal-delete-contracts" class="modal fade" tabindex="-1"
    aria-labelledby="primary-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-contracts-id_contract">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title" id="primary-header-modalLabel">Deseja encerrar contrato ?
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="closeContract()" class="btn btn-danger font-medium">SIM</button>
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
<!-- mask cpf -->
<script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
<script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
<script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>

<script>
   
    !(function (window, document, $) {
      "use strict";
      $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
        preventSubmit: true,
        submitSuccess: function($form, event){
          event.preventDefault();
        }
      });
    })(window, document, jQuery);
    $(function(){
      listContracts();
   });
    function listContracts(){

          $('#list-contracts').DataTable( {
              processing: true,
              //serverSide: true,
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
                url: "{{route('contracts.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_contract' },
                  { data: 'name'},
                  { data: 'value_month_contract'},
                  { data: 'expiration_date'},
                  { data: 'id_status'},
                  { data: null, render: function(data, idx, tp){
                    return '<div  class="action-btn" style="float: right; font-size: 22px;">'
                              +'<a href="/contracts/'+data.id_contract+'/edit" class="text-primary edit" title="Editar Contrato">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="/contracts/'+data.id_contract+'/billings" class="text-primary edit">'
                                +'<i class="mdi mdi-clipboard-check"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" title="Renovar Contrato" onclick="openModalRenewContract('+data.id_contract+')" class="text-success ms-2">'
                                +'<i class="mdi mdi-autorenew"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="openModalcloseContract('+data.id_contract+')" class="text-danger delete ms-2">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }},
              ]
          });
        }

        function openModalRenewContract(id_contract){
          $("#modal-renew-contracts").modal('show');
          $("#modal-renew-contracts-id_contract").val(id_contract);
        }
      
      $("#renew-contract_file").change(function(){
      
      var id = $("#modal-renew-contracts-id_contract").val();
      var arquivo= this.value;
      var string='C:\\fakepath\\';
      arquivo = arquivo.toString().replace(string,"");

      var $form = document.getElementById("form-renew-contract")
      $form = new FormData($form)

      $.ajax({ // adicionar arquivo no banco de dados
        url : "/contracts/newFile/"+id+"",
        type : 'post',
        data : $form,
        contentType: false,
        // cache: false,
        processData: false,
      })
      .done(function(data){
        // chamar função de acerto.
        successmsg("Arquivo adicionado com sucesso!!!");
      })
      .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg();
      });
    });

        function RenewContracts(){
          var id = $("#modal-renew-contracts-id_contract").val();

          $.ajax({
            url : "/contracts/renew/"+id+"",
            type : 'put',
            data : $("#form-renew-contract").serialize(),
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            // chamar função de acerto.
            successmsg("Contrato renovado atualizado com sucesso!!!");
            setTimeout(() => {
              window.location.replace("{{route('contracts.index')}}")
            }, 1500);
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
          });
        }
        
        function openModalcloseContract(id_contract){
          $("#modal-delete-contracts").modal('show');
          $("#modal-delete-contracts-id_contract").val(id_contract);
        }

        function closeContract(){
          var id = $("#modal-delete-contracts-id_contract").val();
          $.ajax({
            url : "/contracts/"+id+"/closeContract",
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-contracts').DataTable().destroy()
            $("#modal-delete-contracts").modal('hide');
            setTimeout(() => {
               listContracts();
            }, 500);
           
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel encerrar o contrato!!");
          });
        }

</script>

@endpush
