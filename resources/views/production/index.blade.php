@extends('layouts.layout')
@push('css')
<style>
    .custom-card{
        border: 1px solid #c1c1c1;
        border-radius: 7px;
        padding: 10px 15px;
    }
</style>
@endpush
@section('content')
<div class="row">
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Produções</h4>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table id="list-productions" class="table table-responsive table-striped table-bordered nowrap display">
                    <thead>
                        <tr>
                            <th>Nª da solicitação</th>
                            <th>Venda</th>
                            <th>NF-e</th>
                            <th>Cliente</th>
                            <th>Solicitante</th>
                            <th>Estoque</th>
                            <th>Data Limite</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">

                    </tbody>
                </table>
            </div>
        </div>
      </div>
    </div>
  </div>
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
<script src="{{url('/js/jquery.md5.js')}}"></script>

<script>
    !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
            event.preventDefault();
                store();
            }
        });
    })(window, document, jQuery);

    $(function(){
        listProductions();
    });

    function listProductions(){
        $('#list-productions').DataTable( {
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
            url: "{{route('production.list')}}",
            dataSrc: 'data'
            },
            columns: [
                { data: 'production_number', render: function(data){
                    return data;
                }},
                { data: null, render: function(data){
                    if(data.sale_code){
                        return data.sale_code;
                    }else{
                        return ' - ';
                    }
                }},
                { data: null, render: function(data){
                    if(data.sale_invoice_number){
                        return data.sale_invoice_number;
                    }else{
                        return ' - ';
                    }
                }},
                { data: null, render: function(data){
                    if(data.client_corporate_name){
                        return data.client_corporate_name;
                    }else{
                        return ' - ';
                    }
                }},
                { data: null, render: function(data){

                    return data.user_f_name+" "+data.user_s_name
                }},
                { data: 'stock_name' },
                { data: 'custom_date' },
                { data: null, render: function(data){
                    var max_date = new Date(data.production_maxdate);
                    max_date.setDate(max_date.getDate() + 1);
                    var atrasado = '';

                    if(max_date < new Date())
                        atrasado = ' (Atrasado)';
                    
                    if(data.production_status == 1)
                        return 'Em aberto'+atrasado;
                    else if(data.production_status == 2)
                        return 'Em produção'+atrasado;
                    else if(data.production_status == 3)
                        return 'Finalizada'+atrasado;
                    else
                        return 'Cancelada';

                }},
                { data: null, render: function(data, idx, tp){
                    if(data.production_status != 4){
                        return '<div  class="action-btn" style="float: right; font-size: 22px;">'
                                +'<a href="production/viewProduction/'+data.id_production+'" class="text-primary edit">'
                                    +'<i class="mdi mdi-eye"></i>'
                                +'</a>'
                                /*+'<a href="javascript:void(0)" onclick="openModalDeleteClient('+data.id_production+')" class="text-danger delete ">'
                                    +'<i class="mdi mdi-delete"></i>'
                                +'</a>'*/
                            +'</div>';
                    }
                    
                    return '';
                }},
            ]
        });
    }
</script>


@endpush
