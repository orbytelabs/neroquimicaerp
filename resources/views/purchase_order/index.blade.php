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
          <h4 class="card-title">Ordens de Pagamento</h4>
          <div class="ms-auto">
          </div>
        </div>
        <div>
            <table id="list-purchase_order" class="table table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Entrega</th>
                    <th>Frete</th>
                    <th>Total</th>
                    <th>Banco</th>
                    <th>Termo de pagamento</th>
                    <th>Metodo de pagamento</th>
                    <th>Fornecedor</th>
                    <!-- <th>Comprador</th> -->
                    <th>Data Limite</th>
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
                    url: "{{route('purchase_order.list')}}",
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'id_purchase_order' },
                    { data: 'purchase_budget_deliverytime', render: function(data){
                      return data+" Dias.";
                    }},
                    { data: 'purchase_budget_shippingprice', render: function(data){
                      return data.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                    }},
                    { data: 'budget_product_total', render: function(data){
                      return data.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                    }},
                    { data: 'purchase_budget_paymentbank', render: function(data){
                      return data != null ? data : '-'
                    }},
                    { data: 'purchase_budget_paymentterm'},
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
                    { data: 'provider_name'},
                    //{ data: 'buyer_name'},
                    { data: 'custom_maxdate'},
                    { data: null, render: function(data, idx, tp){
                        return '<div  class="action-btn" style="float: right; font-size: 22px;">'
                                  +'<a href="/purchase_order/'+data['id_purchase_order']+'/launch_nf"  class="text-primary delete ms-2">'
                                    +'<i class="mdi mdi-currency-usd"></i>'
                                  +'</a>'
                                  +'<a href="/purchase_order/'+data['id_purchase_order']+'/conciliate"  class="text-success delete ms-2">'
                                    +'<i class="mdi mdi-eye"></i>'
                                  +'</a>'
                                +'</div>';
                    }},
                ]
            });
        }

    </script>

@endpush
