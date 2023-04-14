@extends('layouts.layout')
@push('css')
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
@endpush
@section('content')
<div class="row">
  <!-- Column -->
    <div class="col-lg-12 col-xl-12 col-md-12">
        <div class="card mx-2">
            <div class="card-body">
                <div class="d-flex no-block align-items-center mb-4">
                    <h4 class="card-title">Gerenciar Cotações</h4>
                    <div class="ms-auto">
                        <div class="btn-group">
                            <a href="{{route('quotations.create', 0)}}">
                                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Nova Cotação </button>
                            </a>
                        </div>
                    </div>
                    </div>
                        <table id="list-quotations" class="table table-bordered nowrap display">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Cliente</th>
                                    <th>CNPJ</th>
                                    <th>Telefone</th>
                                    <th>Data</th>
                                    <th>Validade</th>
                                    <th>Valor Total</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        
  <!-- Column fim -->
</div>

<!-- Modal delete user -->
<div id="modal-delete-quotation" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-quotation-id_quotation">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deletar Cotação
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao deletar um usuario, todos os dados atrelados a ele serão apagados junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="destroy()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<!-- Modal start order selling -->
<div id="modal-start_order-quotation" class="modal fade" tabindex="-1" aria-labelledby="warning-header-modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header modal-colored-header bg-warning text-white">
        <h4 class="modal-title" id="warning-header-modalLabel">Gerar Ordem de Venda</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h5 class="mt-0">Atenção</h5>
        <p>Ao iniciar a ordem de venda, não sera mais possível apagar a cotação da mesma.</p>
        <p><b>Realmente deseja seguir com essa ação?</b></p>
        <div id="div-create-production" class="mb-2">
          <p>se sim, preencha os campos para dar inicio a produção dos itens.</p>
          <form id="form-modal-start_order">
            <input type="hidden" id="modal-start_order-quotation-id_quotation">
            <div class="row">
              @csrf
              <input type="hidden" name="can_start" id="modal-start_order-can_start">
              <div class="col-md-8 mb-2 form-group">
                <label>Estoque</label>
                <select class="form-control select2" id="id_stock" name="id_stock">
                  
                </select>
              </div>
              <div class="col-md-4 form-group">
                <label>Data limite</label>
                <input class="form-control" type="date" id="max_date" name="max_date">
              </div>
              <div class="col-md-12">
                <label>Observação</label>
                <textarea class="form-control" id="description" name="description"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
        <button type="button" onclick="startOrder()" class="btn btn-warning font-medium">SIM</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal start order selling -->
<div id="modal-send_email-quotation" class="modal fade" tabindex="-1" aria-labelledby="warning-header-modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header modal-colored-header bg-warning text-white">
        <h4 class="modal-title" id="warning-header-modalLabel">Enviar e-mail da cotação</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h5 class="mt-0">Atenção</h5>
        <p>Favor verifique se o e-mail abaixo é o correto antes de realizar o envio! Caso não apareça um e-mail, favor inserir um.</p>
        <div id="div-send_email-production" class="mb-2">
          <form id="form-modal-send_email">
            <input type="hidden" id="modal-send_email-quotation-id_quotation">
            <div class="row">
              @csrf
              <div class="col-md-12 form-group">
                <label>E-mail cliente</label>
                <input class="form-control" type="email" id="modal-send_email-client_email" name="email">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
        <button type="button" onclick="sendEmail()" class="btn btn-warning font-medium">ENVIAR</button>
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

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<script>
        $(function(){
          listQuotations();

          $("#id_stock").select2({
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
        });

        function listQuotations(){
          $('#list-quotations').DataTable( {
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
                url: "{{route('quotations.list')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_quotation', name: 'id_quotation'},
                  { data: 'client_name', name: 'client_name'},
                  { data: 'client_cnpj', name: 'client_cnpj'},
                  { data: 'client_contact_phone', name: 'client_contact_phone'},
                  { data: 'c_quotation_date', name: 'DATE_FORMAT(quotation_date, "%d/%m/%Y")'},
                  { data: 'c_validation_date', name: 'DATE_FORMAT(quotation_validation_date, "%d/%m/%Y")'},
                  { data: 'total_selling', name: 'sum(quotation_product_quantity * quotation_product_sale_price)', render: function(data){
                    if(data)
                      return data.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
                    
                    return '';
                  }},
                  { data: null, render: function(data, idx, tp){
                    var html =  '<div class="dropdown">'
                                  +'<button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'
                                    +'Ações'
                                  +'</button>'
                                  +'<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">'
                                    +'<a href="quotations/'+data.id_quotation+'/copy" class="dropdown-item text-primary edit">'
                                      +'<i class="mdi mdi-content-copy"></i> Copiar'
                                    +'</a>'
                                    +'<a href="quotations/'+data.id_quotation+'/mirror" target="_blank" class="dropdown-item text-primary edit">'
                                      +'<i class="mdi mdi-content-copy"></i> Ver espelho da cotação'
                                    +'</a>'
                                    // quotations/'+data.id_quotation+'/send
                                    +'<a href="#" onClick="openModalSendQuotation('+data.id_quotation+')" class="dropdown-item text-primary edit">'
                                      +'<i class="mdi mdi-content-copy"></i> Enviar e-mail'
                                    +'</a>';
                          if(data.quotation_status == 1){
                            html += '<a href="javascript:void(0)" onclick="openModalStartOrder('+data.id_quotation+')" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-calendar-text"></i> Criar ordem de venda'
                                    +'</a>'
                                    +'<a href="quotations/'+data.id_quotation+'/edit" class="dropdown-item text-primary edit">'
                                      +'<i class="mdi mdi-eye"></i> Editar'
                                    +'</a>'
                                    +'<a href="javascript:void(0)" onclick="openModalDelete('+data.id_quotation+')" class="dropdown-item text-danger delete">'
                                      +'<i class="mdi mdi-delete"></i> Deletar'
                                    +'</a>'
                          }
                          html += '</div>'
                                +'</div>';
                    return html;
                  }},
              ]
          });
        }

        function openModalSendQuotation(id_quotation){
          $("#modal-send_email-quotation-id_quotation").val(id_quotation);

          $.ajax({
            url : "/quotations/"+id_quotation+"/getQuotationClient",
            type : 'get',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
            $("#modal-send_email-client_email").val(data['client_contact_email']);
            $("#modal-send_email-quotation").modal('show');
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("");
          });
        }

        function sendEmail(){
          var quotation_id = $("#modal-send_email-quotation-id_quotation").val();

          $.ajax({
            url : "/quotations/"+quotation_id+"/send",
            type : 'get',
            data : {'_token': "{{csrf_token()}}", 'email': $("#modal-send_email-client_email").val()},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
            $("#modal-send_email-quotation").modal('hide');
            successmsg("E-mail enviado com sucesso!");
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("");
          });
        }

        function openModalStartOrder(quotation_id){
          $("#modal-start_order-quotation-id_quotation").val(quotation_id);

          $("#id_stock").html("");
          $("#max_date").val("");
          $("#description").val("");

          $.ajax({
            url : "/quotations/"+quotation_id+"/canStartOrder",
            type : 'get',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
            
            if(data['can_start_order']){
              $("#div-create-production").hide()
            }
            else{
              $("#div-create-production").show()
            }

            $("#modal-start_order-can_start").val(data['can_start_order']);
            $("#modal-start_order-quotation").modal('show');
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("");
          });
        }

        function startOrder(){
          var quotation_id = $("#modal-start_order-quotation-id_quotation").val()

          $.ajax({
            url : "/quotations/"+quotation_id+"/startOrder",
            type : 'post',
            data : $("#form-modal-start_order").serialize(),
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(data){
            $('#list-quotations').DataTable().destroy()  

            setTimeout(() => {
              listQuotations();
            }, 500);
            
            successmsg("Ordem iniciada com sucesso");
            $("#modal-start_order-quotation").modal('hide');
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel iniciar a ordem");
          });
        }

        function openModalDelete(quotation_id){
          $("#modal-delete-quotation").modal('show');
          $("#modal-delete-quotation-id_quotation").val(quotation_id);
        }

        function destroy(){
          $id = $("#modal-delete-quotation-id_quotation").val();
          $.ajax({
            url : "/quotations/"+$id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-quotations').DataTable().destroy()  

            setTimeout(() => {
                listQuotations();
            }, 500);
            
            $("#modal-delete-quotation").modal('hide');
            successmsg("Cotação deletada com sucesso!!!");
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel deletar a cotação");
          });
        }
    </script>


@endpush
