@extends('layouts.layout')
@section('content')
<div class="row">
  <!-- Column -->
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center mb-4">
          <h4 class="card-title">Listagem de usuários</h4>
          <div class="ms-auto">
            <div class="btn-group">
              <a href="{{route('users.create')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Novo usuário </button>
              </a>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table id="list-users" class="table table-bordered nowrap display">
            <thead>
              <tr>
                <th></th>
                <th>Nome</th>
                <th>Email</th>
                <th>CPF</th>
                <th>Data de criação</th>
                <th>Action</th>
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

<script>
        $(function(){
            listUsers();
        });

        function listUsers(){
          $('#list-users').DataTable( {
            processing: true,
              serverSide: true,
              autoWidth: true,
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
                url: "{{route('users.list')}}",
                dataSrc: ''
              },
              columns: [
                  { data: 'id_user' },
                  { data: null, render: function(data){
                    return data.user_f_name+' '+data.user_s_name
                  }},
                  { data: 'user_email' },
                  { data: 'user_cpf' },
                  { data: 'created_at' },
                  { data: null, render: function(data, idx, tp){
                    return '<div class="action-btn" style="float: right;">'
                              +'<a href="users/'+data.id_user+'/edit" class="text-primary edit">'
                                +'<i class="mdi mdi-eye"></i>'
                              +'</a>'
                              +'<a href="javascript:void(0)" onclick="deleteUsers('+data.id_user+')" class="text-danger delete ms-2">'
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
