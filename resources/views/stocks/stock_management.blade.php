@extends('layouts.layout')
@push('css')
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
<style>
  .pull-left{float:left!important;}
  .pull-right{float:right!important;}
  .stock-low{
    border: 1px solid orange;
    color: orange;
  }
  .stock-zero{
    border: 1px solid tomato;
    color: tomato;
  }
  .form-control:disabled {
    background-color: white;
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
                        <h4 class="card-title">Gerencia de estoque</h4>
                    </div>
                <form autocomplete="off" class="mt-4" novalidate id="form-product_stock">
                  @csrf
                    <div class="row mb-3">   
                        <div class="col-md-4 form-group">
                            <label>Estoque<span class="text-danger"></span></label>
                            <div class="controls">
                                <select 
                                    id="select-id_stock"
                                    name="id_stock[]"
                                    multiple
                                    class="form-control select2"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório">
                                </select>
                            </div>
                        </div>
                    </div>
                    </form>
                        <table id="list-show-product" class="table table-bordered nowrap display">
                            <thead>
                            <tr id="tr-stock-product">
                                <th>#</th>
                                <th>SKU</th>
                                <th>Produto</th>
                                <th>Tipo</th>
                                <th>Categoria</th>
                                <th>Descrição</th>
                                <th>Quantidade</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                                <tbody id="table-body">

                                </tbody>
                    </table>
           </div>
      </div>
  </div>
  <!-- Column -->
</div>

<!-- Modal delete Tipo de produto -->
<div id="modal-delete-request_product" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-request-product-id_request_product">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deseja rejeitar movimentação ?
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
                <button type="button" onclick="deleteRequest()" class="btn btn-danger font-medium">SIM</button>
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
      
            
        $("#select-id_stock").select2({
          placeholder: 'Escolha um estoque',
          ajax: {
            url: '{{route("stock_product.getStockAccess")}}',
            type: 'get',
            dataType: 'json',
            delay: 250,

            processResults: function (data) {
              return {
                results: $.map(data, function(obj) {
                  return { id: obj.id_stock, text: obj.stock_name };
                })
              };
            },
            cache: true
          }
        });

        $("#select-id_stock").on('change', function(){

            var $id = $(this).val();
            $.ajax({
              url : "/stock_product/listShowProduct",
                type : 'post',
                data : $("#form-product_stock").serialize(),
                beforeSend : function(){
                  // chamar loading.
              }
            })
            .done(function(data){
              console.log(data);
              listStocks(data);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        });

      });

      function listStocks(data){

          $("#div-new-stock_product").html("");
          var html = "";

          $("#list-show-product").DataTable( {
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
            }
          });

          $("#table-body").html(html);
          count = 0;
          $("#list-show-product").show();
          
          $.each(data, function(idx, value){
            console.log(value);
            var classe= (value['quantity'] == 0) ? 'stock-zero' : ( (value['quantity'] <= value['product_stock_low']) ? 'stock-low' : '');
            var title= (value['quantity'] == 0) ? 'Sem estoque' : ( (value['quantity'] <= value['product_stock_low']) ? 'Estoque crítico' : '');
            var quantity= (value['quantity'] == 0) ? 'Sem estoque' : ( (value['quantity'] <= value['product_stock_low']) ? 'Estoque crítico' : value['quantity']);

            html += '<tr id="tr-stock-product-'+count+'">'

                        +'<td class="col-md-1">'
                            +'<input data-id="'+count+'" id="id_product-'+count+'" class="form-control" value="'+value['id_product']+'" disabled>'
                        +'</td>'
                        +'<td class="col-md-1">'
                            +'<input data-id="'+count+'" id="sku_id-'+count+'"  class="form-control" value="'+value['product_sku']+'" disabled>'
                        +'</td>'
                        +'<td class="col-md-2">'
                            +'<input data-id="'+count+'" id="product_name_id-'+count+'"  class="form-control" value="'+value['product_name']+'" title="'+value['product_name']+'" disabled>'
                        +'</td>'
                        +'<td class="col-md-2">'
                            +'<input data-id="'+count+'" id="type_id-'+count+'"  class="form-control" value="'+value['product_type_name']+'" disabled>'
                        +'</td>'
                        +'<td class="col-md-2">'
                            +'<input data-id="'+count+'" id="category_id-'+count+'"  class="form-control" value="'+value['product_category_name']+'" disabled>'
                        +'</td>'
                        +'<td class="col-md-2">'
                            +'<input data-id="'+count+'" id="description-'+count+'" class="form-control" value="'+value['product_description']+'"  title="'+value['product_description']+'"  disabled>'
                        +'</td>'
                        +'<td class="col-md-1">'
                            +'<input data-id="'+count+'" id="quantity-'+count+'" class="form-control '+ classe +'" value="'+quantity+'" title="'+title+'" disabled>'
                        +'</td>'
                        +'<td class="col-md-1">'
                            +'<input data-id="'+count+'" id="active-'+count+'" class="form-control" value="'+(value['product_active']==1 ? 'Ativo' : 'Inativo' )+'" disabled>'
                        +'</td>'
                        
                    +'</tr>'; 
            count++;
              
          $("#table-body").append(html);
              
        });
      }
        function openModalDeleteRequest(id_request_product){
          $("#modal-delete-request_product").modal('show');
          $("#modal-delete-request-product-id_request_product").val(id_request_product);
        }

        function deleteRequest(){
          var id = $("#modal-delete-request-product-id_request_product").val();
          $.ajax({
            url : "/stock_request/"+ id,
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-request-product').DataTable().destroy()
            $("#modal-delete-request_product").modal('hide');
            setTimeout(() => {
                listRequestProduct();
            }, 500);
           
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel cancelar a solicitação");
          });
        }

    </script>

@endpush
