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
          <h4 class="card-title">Aprovar Solicitações de compra</h4>
          <div class="ms-auto">
          </div>
        </div>
        <div>
            <table id="list-purchase_request" class="table table-striped table-responsive table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Estoque</th>
                    <th>Motivo da compra</th>
                    <th>Criado por</th>
                    <th>Comprador</th>
                    <th>Data Limite</th>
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

<!-- Modal approve purchase_request -->
<div id="modal-approve-purchase_request" class="modal fade" tabindex="-1"
    aria-labelledby="success-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-approve-purchase_request-id_purchase_request">
            <div class="modal-header modal-colored-header bg-success text-white">
                <h4 class="modal-title" id="success-header-modalLabel">Solicitação de compra</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Dados da solicitação</h5>
                <div class="div-purchase-request" id="div-purchase_request_data">

                </div>
                <p><b>Deseja aceitar essa solicitação?</b></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="approvePurchaseRequest(true)" class="btn btn-success font-medium">SIM</button>
                <button type="button" onclick="approvePurchaseRequest(false)" class="btn btn-danger font-medium">NÃO</button>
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
                    url: "{{route('purchase_request.listToApprove')}}",
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'id_purchase_request' },
                    { data: 'stock_name' },
                    { data: 'purchase_reason_name'},
                    { data: 'u_name' },
                    { data: 'buyer_name'},
                    { data: 'custom_max_data'},
                    { data: null, render: function(data, idx, tp){
                        return '<div  class="action-btn" style="float: right; font-size: 22px;">'
                                +'<a href="javascript:void(0)" onclick="openModalApprove('+data.id_purchase_request+')" class="text-success delete ms-2">'
                                    +'<i class="mdi mdi-check-circle"></i>'
                                +'</a>'
                                +'</div>';
                    }},
                ]
            });
        }

        function openModalApprove(purchase_request_id){
            getPurchaseRequestData(purchase_request_id);
            $("#modal-approve-purchase_request").modal('show');
            $("#modal-approve-purchase_request-id_purchase_request").val(purchase_request_id);
        }

        function getPurchaseRequestData(purchase_request_id){
            $.ajax({
                url : "/purchase_request/"+purchase_request_id+"/getData",
                type : 'get',
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function($data){
                var html = ""

                if($data != []){
                    console.log($data);
                    html += 
                    "<p><b>Criado por:</b> "+$data['u_name']+"</p>"
                    +"<p><b>Estoque:</b> "+$data['stock_name']+"</p>"
                    +"<p><b>Responsavel pela compra:</b> "+$data['buyer_name']+"</p>"
                    +"<p><b>Motivo da compra:</b> "+$data['purchase_reason_name']+"</p>"
                    +"<p><b>Produtos:</b></p>"
                    +"<p>";
                    $.each($data['products'], function(index, value){
                        html += value['product_name']+" ("+value['quantity']+" "+value['product_unit']+")"

                        if(value['provider_name']){
                            html += " | "+value['provider_name']+" - "+parseFloat(value['budget_product_price']).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});
                        }
                        
                        html += (index+1 < $data['products'].length ? ', ' : '.');
                    })

                    html += "</p>";
                }

                $("#div-purchase_request_data").html(html);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        }

        function approvePurchaseRequest(is_approved){
            $id = $("#modal-approve-purchase_request-id_purchase_request").val();
            $.ajax({
                url : "/purchase_request/"+$id+"/approvePurchaseRequest",
                type : 'post',
                data: {
                    'is_approved': is_approved,
                    "_token": "{{ csrf_token() }}"
                },
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function($data){
                successmsg("Solicitação atualizada com sucesso!!!");
                setTimeout(() => {
                    window.location.replace("{{route('purchase_request.indexToApprove')}}")
                }, 1500);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        }

    </script>

@endpush
