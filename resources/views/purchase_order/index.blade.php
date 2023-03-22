@extends('layouts.layout')
@push('css')
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<style>
  .pull-left{float:left!important;}
  .pull-right{float:right!important;}

  .div-purchase-request p{
    margin-bottom: 2px;
  }
</style>
@endpush
@section('content')
<div class="row">
  <!-- Column -->
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Ordens de Compra</h4>
          <div class="ms-auto">
          </div>
        </div>
        <div>
            <table id="list-purchase_order" class="table table-striped table-responsive table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Fornecedor</th>
                    <th>Pag.</th>
                    <th>Condição</th>
                    <th>Entrega</th>
                    <th>Frete</th>
                    <th>Total</th>
                    <!-- <th>Comprador</th> -->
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
<div id="modal-delete-purchase_order" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-purchase_request-id_purchase_request">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Cancelar Ordem
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao cancelar uma ordem, todos os dados atrelados a ela serão apagadas junto.
                </p>
                <p>Realmente deseja seguir com essa ação?.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="cancelOrder()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal xml purchase_request -->
<div id="modal-xml-purchase_order" class="modal fade" tabindex="-1"
    aria-labelledby="info-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-xml-purchase_request-id_purchase_request">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Importar XML da NF
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form method="post" enctype="multipart/form-data" action="{{route('purchase_invoice.xml')}}">
                @csrf
                <label>Anexar XML<span class="text-danger">*</span></label>
                <div class="col-md-12">
                  <input id="xml" type="file" name="xml" class="form-control"/>
                  <input id="id_xml" type="hidden" name="id" class="form-control"/>
                </div>
              <form method="post" enctype="multipart/form-data">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary"
                    data-bs-dismiss="modal">VOLTAR</button>
                <button type="submit" class="btn btn-success font-medium">Entrar com NF</button>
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
            $('#list-purchase_order').DataTable( {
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
                    url: "{{route('purchase_order.list')}}",
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'id_purchase_order' },
                    { data: 'provider_name'},
                    { data: 'purchase_budget_paymentmethod', render: function(data){
                      if(data == 1)
                        return 'Cartão'
                      else if(data == 2)
                        return 'Boleto'
                      else if(data == 3)
                        return 'Dinheiro'
                      else if(data == 4)
                        return 'PIX'
                      else if(data == 5)
                        return 'TED'
                      else if(data == 6)
                        return 'Cheque'
                    }},
                    { data: 'purchase_budget_paymentterm', render:function(data){
                      return data == 0 ? 'À Vista' : data;
                    }},
                    { data: 'purchase_budget_deliverytime', render: function(data){
                      return data+" Dias.";
                    }},
                    { data: 'purchase_budget_shippingprice', render: function(data){
                      return data.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                    }},
                    { data: 'budget_product_total', render: function(data){
                      return data.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                    }},
                    //{ data: 'buyer_name'},
                    { data: 'custom_maxdate'},
                    { data: 'purchase_request_status', render: function(data){
                      if(data == 0)
                        return 'Aprovar Solicitação';
                      else if(data == 1)
                        return 'Aguardando Orçamento';
                      else if(data == 2)
                        return 'Aprovar Orçamento';
                      else if(data == 3)
                        return 'Aguardando Ordem de Compra';
                      else if(data == 4)
                        return 'Aguardando Pagamento';
                      else if(data == 5)
                        return 'Aguardando Entrega';
                      else if(data == 6)
                        return 'Finalizado';
                    }},
                    { data: null, render: function(data, idx, tp){
                      
                      var html = '<div  class="action-btn" style="float: right; font-size: 22px;">';
                      if(data['purchase_request_status'] == 5){
                        html += '<a href="/purchase_order/'+data['id_purchase_order']+'/launch_nf"  class="text-primary delete">'
                                  +'<i class="mdi mdi-receipt"></i>'
                                +'</a>';
                        html +=
                        '<a href="javascript::void();" onclick="openModalXML('+data['id_purchase_order']+')" class="text-primary delete">'
                          +'<i class="far fa-file-code"></i>'
                        +'</a>';
                      }

                      if(data['purchase_request_status'] < 4){
                        html += '<a href="/purchase_order/'+data['id_purchase_order']+'/conciliate"  class="text-success delete">'
                          +'<i class="mdi mdi-currency-usd"></i>'
                        +'</a>'
                      }
                                    
                      if(data['purchase_request_status'] != 5){
                        html +=
                              '<a href="javascript::void();" onclick="openModalCancelOrder('+data['id_purchase_order']+')" class="text-danger delete">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>';
                      }
                                  
                      html += '</div>';

                      return html;
                    }},
                ]
            });
      }

      function openModalCancelOrder(id){
        $id = id;
        $("#modal-delete-purchase_order").modal('show');
      }
      function openModalXML(id){
        $id = id;
        $("#modal-xml-purchase_order").modal('show');
        $('#id_xml').val(id);
      }
      function cancelOrder(){
        $.ajax({
          url : "/purchase_order/"+$id+"/cancelOrder",
          type : 'delete',
          data : {'_token': "{{csrf_token()}}"},
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          $('#list-purchase_order').DataTable().destroy()
          $("#modal-delete-purchase_order").modal('hide');
          setTimeout(() => {
            list();
          }, 500);
          successmsg("Ordem cancelada com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg("Não foi possivel deletar o motivo");
        });
      }

    </script>

@endpush
