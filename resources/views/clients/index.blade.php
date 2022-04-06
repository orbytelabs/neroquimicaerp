@extends('layouts.layout') 
@section('content')
<div class="row">
  <!-- Column -->
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Listagem de Clientes</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="{{route('clients.create')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Criar novo cliente </button>
              </a>
            </div>
          </div>
        </div>
        <div class="table-responsive">
            <table id="list-clients" class="table table-bordered nowrap display">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nome</th>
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

    <script>
        $(function(){
            listClients();
        });

        function listClients(){
          $('#list-clients').DataTable( {
              processing: true,
              serverSide: true,
              autoWidth: true,
              ajax: {
                url: "{{route('clients.list')}}",
                dataSrc: ''
              },
              columns: [
                  { data: 'id_client' },
                  { data: 'client_name' },
                  { data: null, render: function(data, idx, tp){
                    return '<div class="action-btn" style="float: right;">'
                              +'<a href="clients/'+data.id_client+'/edit" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="deleteClient('+data.id_client+')" class="text-danger delete ms-2">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }},
                  // { data: 'state_date' },
                  // { data: 'office' },
                  // { data: 'extn' }
              ]
          });
        }

        function deleteClient(client_id){

        }
    </script>

@endpush