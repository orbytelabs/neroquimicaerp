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
                    <h4 class="card-title">Notas Fiscais Avulsas</h4>
                    <div class="ms-auto">
                        <div class="btn-group">
                          <a href="{{route('quotations.create', 2)}}">
                            <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Novo Venda Avulsa </button>
                          </a>
                        </div>
                    </div>
                    </div>
                        <table id="list-sales" class="table table-bordered nowrap display">
                            <thead>
                                <tr>
                                    <th>Nª da ordem</th>
                                    <th>Nª da NF</th>
                                    <th>Cliente</th>
                                    <th>Data Venda</th>
                                    <th>Data NF</th>
                                    <th>Valor Total</th>
                                    <th>Status</th>
                                    <th>Rastreio</th>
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

<!-- Modal start shipping -->
<div id="modal-start-shipping" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          <form id="form-start-shipping">
            @csrf
            <input type="hidden" id="modal-start-shipping-id_sale">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Iniciar transporte
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Atenção</h5>
                <p>Você realmente deseja iniciar o transporte do produto?.
                </p>
                <p>caso sim e caso o transporte possua codigo de rastreio, insira o mesmo abaixo.
                </p>
                <label>Codigo de Rastreio (Não obrigatorio)</label>
                <input type="text" class="form-control" id="shipping_code" name="shipping_code">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="startShipping()" class="btn btn-info font-medium">SIM</button>
            </div>
          </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal finalize shipping -->
<div id="modal-finalize-shipping" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          <form id="form-start-shipping">
            @csrf
            <input type="hidden" id="modal-finalize-shipping-id_sale">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="info-header-modalLabel">Finalizar transporte
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Atenção</h5>
                <p>Após realizar essa ação, a venda sera considerada como finalizada.</p>
                <p>Você realmente deseja finalizar o transporte do produto?.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="finalizeShipping()" class="btn btn-info font-medium">SIM</button>
            </div>
          </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- modal gerar boleto -->
<div id="modal-generate-billet" class="modal fade" tabindex="-1" aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          <form id="form-generate-billet">
            @csrf
            <input type="hidden" id="modal-generate-billet-id_sale">
            <div class="modal-header modal-colored-header bg-info text-white">
              <h4 class="modal-title" id="info-header-modalLabel">Gerar Boleto</h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Atenção</h5>
                <p>Por favor escolha a conta bancaria e o titulo do boleto.</p>
                <div class="row">
                  <div class="col-md-4">
                    <label>Titulo</label>
                    <input class="form-control" id="billet_title" name="title">
                  </div>
                  <div class="col-md-8">
                    <label>Conta Bancaria</label>
                    <select class="form-control select2" id="bank_id" name="bank_id">
                      
                    </select>
                  </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
              <button type="button" onclick="generateBillet()" class="btn btn-info font-medium">SIM</button>
            </div>
          </form>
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
          listSales();  

          $("#bank_id").select2({
            placeholder: 'Escolha um conta bancaria',
            ajax: {
              url: '{{route("bank_accounts.getBank")}}',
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

          $("#bank_id").on('change', function(){
            var $id = $(this).val();

            $.ajax({
              url : "/bank_accounts/"+$id+"/show",
              type : 'get',
              data : $("#form-generate-billet").serialize(),
            })
            .done(function(data){
              // chamar função de acerto.
              console.log(data);
            })
            .fail(function(jqXHR, textStatus, msg){
              // chamar função de erro
              errormsg();
            });
          });
        });

        function listSales(){
          $('#list-sales').DataTable( {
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
                url: "{{route('sales.listNFSingle')}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'sale_code', name: 'sale_code'},
                  { data: 'sale_invoice_code', name: 'sale_invoice_code'},
                  { data: 'client_name', name: 'client_name'},
                  { data: 'c_sale_date', name: 'DATE_FORMAT(sale_date, "%d/%m/%Y")'},
                  { data: 'sale_invoice_date', name: 'DATE_FORMAT(si.created_at, "%d/%m/%Y")'},
                  { data: 'total_selling', name: 'sum(sale_product_quantity * sale_product_sale_price)', render: function(data){
                    return data.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
                  }},
                  { data: 'sale_status', name: 'sale_status', render: function(data){
                    return data;
                    /*if(data == 2)
                      return "Aguardando produção"
                    else if(data == 3)
                      return "Aguardando NF"
                    else if(data == 4)
                      return 'Aguardando inicio do transporte'
                    else if(data == 5)
                      return 'Produto saiu para entrega'
                    else if(data == 6)
                      return "Finalizado";*/

                  }},
                  { data: 'sale_shipping_code', name: 'sale_shipping_code'},
                  { data: null, render: function(data, idx, tp){
                    var html =  '<div class="dropdown">'
                                  +'<button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">'
                                    +'Ações'
                                  +'</button>'
                                +'<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                          if(data.sale_status == 'Aguardando NF'){
                            html += '<a href="/sales/'+data.id_sale+'/createNF" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-calendar-text"></i> Emitir NF'
                                    +'</a>'
                          }

                          if(data.sale_invoice_code){
                            if(data.sale_status == 'Aguardando inicio do transporte'){
                              html += '<a href="javascript:void();" onclick="openModalStartShipping('+data.id_sale+')" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-car"></i> Iniciar Entrega'
                                    +'</a>';
                            }

                            if(data.sale_status == 'Produto saiu para entrega'){
                              html += '<a href="javascript:void();" onclick="openModalFinalizeShipping('+data.id_sale+')" class="dropdown-item text-success">'
                                      +'<i class="mdi mdi-car"></i> Finalizar Entrega'
                                    +'</a>';
                            }

                            if(data.sale_status == 'Aguardando Emissão Boleto'){
                              html += '<a href="javascript:void();" onclick="openModalBoleto('+data.id_sale+');" class="dropdown-item text-secondary">'
                                      +'<i class="mdi mdi-file"></i> Gerar Boleto'
                                    +'</a>';
                            }

                            if(data.sale_invoice_pdf && !data.sale_invoice_cancel_code){
                              html += '<a href="'+data.sale_invoice_pdf+'" target="_blank" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-magnify"></i> PDF Nota Fiscal'
                                    +'</a>';
                            }

                            if(data.sale_invoice_xml && !data.sale_invoice_cancel_code){
                              html += '<a href="'+data.sale_invoice_xml+'" target="_blank" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-magnify"></i> XML Nota Fiscal'
                                    +'</a>';
                            }

                            if(!data.sale_invoice_cancel_code && data.sale_status != 'Finalizado'){
                              html += '<a href="javascript:void();" onclick="cancelNF('+data.id_sale+')" class="dropdown-item text-danger">'
                                        +'<i class="mdi mdi-close-circle-outline"></i> Cancelar Nota Fiscal'
                                      +'</a>'
                                      +'<a href="sales/'+data.id_sale+'/editNF" class="dropdown-item text-success">'
                                        +'<i class="mdi mdi-border-color"></i> Emitir Carta de Correção'
                                      +'</a>';
                            }
                            else if(data.sale_invoice_cancel_code){
                              if(data.sale_invoice_xml){
                                html += '<a href="'+data.sale_invoice_xml+'" target="_blank" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-magnify"></i> XML de Cancelamento'
                                    +'</a>';
                              }

                              if(data.sale_invoice_pdf){
                                html += '<a href="'+data.sale_invoice_pdf+'" target="_blank" class="dropdown-item text-primary">'
                                      +'<i class="mdi mdi-magnify"></i> PDF de Cancelamento'
                                    +'</a>';
                              }
                            }

                            var invoice_correction = $.parseJSON(data.invoice_correction);
                            
                            $.each(invoice_correction, function(index, value){
                              if(value.id != null){
                                html += '<a href="sales/'+value.id+'/consultCorrectionNF" class="dropdown-item text-primary">'
                                        +'<i class="mdi mdi-magnify"></i> Carta de Correção '+pad(value.number, 3)
                                      +'</a>'
                                      +'<a href="sales/'+value.id+'/consultXMLCorrectionNF" class="dropdown-item text-primary">'
                                        +'<i class="mdi mdi-magnify"></i> XML Carta de Correção '+pad(value.number, 3)
                                      +'</a>'
                              }
                            });
                          }
                          html += '</div>'
                                +'</div>'
                    return html;
                  }},
              ]
          });
        }

        function pad (str, max) {
          str = str.toString();
          return str.length < max ? pad("0" + str, max) : str;
        }

        function openModalBoleto(id){
          $("#modal-generate-billet").modal('show');
          $("#modal-generate-billet-id_sale").val(id); 
        }

        function generateBillet(){
          var $id = $("#modal-generate-billet-id_sale").val();
          $.ajax({
            url : "/sales/"+$id+"/generateBillet",
            type : 'post',
            data : $("#form-generate-billet").serialize(),
          })
          .done(function(msg){
            // chamar função de acerto.
            successmsg("Boleto gerado com sucesso");
            $("#modal-generate-billet").modal('hide');
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
          });
        }

        function openModalStartShipping($id){
          $("#modal-start-shipping").modal('show');
          $("#modal-start-shipping-id_sale").val($id);
          $("#shipping_code").val("");
        }

        function startShipping(){
          var $id = $("#modal-start-shipping-id_sale").val();

          $.ajax({
              url : "/sales/"+$id+"/startShipping",
              type : 'post',
              data : $("#form-start-shipping").serialize(),
          })
          .done(function(msg){
              // chamar função de acerto.
              $('#list-sales').DataTable().destroy()  

              setTimeout(() => {
                listSales();
              }, 500);

              $("#modal-start-shipping").modal('hide');
              successmsg("Transporte iniciado com sucesso");
          })
          .fail(function(jqXHR, textStatus, msg){
              // chamar função de erro
              errormsg();
          });
        }

        function openModalFinalizeShipping($id){
          $("#modal-finalize-shipping-id_sale").val($id);
          $("#modal-finalize-shipping").modal('show');
        }

        function finalizeShipping(){
          var $id = $("#modal-finalize-shipping-id_sale").val();

          $.ajax({
            url : "/sales/"+$id+"/finalizeShipping",
            type : 'post',
            data : {'_token': "{{csrf_token()}}"},
          })
          .done(function(msg){
            // chamar função de acerto.
            $('#list-sales').DataTable().destroy()  

            setTimeout(() => {
              listSales();
            }, 500);

            $("#modal-finalize-shipping").modal('hide');
            successmsg("Transporte finalizado com sucesso");
          })
          .fail(function(jqXHR, textStatus, msg){
              // chamar função de erro
              errormsg();
          });
        }

        function cancelNF($id){
          $.ajax({
              url : "/sales/"+$id+"/cancelNF",
              type : 'delete',
              data : {'_token': "{{csrf_token()}}"},
          })
          .done(function(msg){
              // chamar função de acerto.
              $('#list-sales').DataTable().destroy()  

              setTimeout(() => {
                listSales();
              }, 500);

              $("#modal-start-shipping").modal('hide');
              successmsg("Cancelamento solicitado com sucesso");
          })
          .fail(function(jqXHR, textStatus, msg){
              // chamar função de erro
              errormsg("Erro ao tentar cancelar a NF");
          });
        }
    </script>


@endpush
