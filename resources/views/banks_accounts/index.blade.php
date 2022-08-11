@extends('layouts.layout')
<style>
  .transactions-list{
    font-size: 1.5em !important;
  }
  .delete-bank{
    font-size: 1.5em !important;
  }

  .delete-bank:hover, .transactions-list:hover{
    transform: translateY(-4px) scale(1.1);
    box-shadow: 0 14px 24px rgb(62 57 107 / 10%);
    cursor: pointer;
  }
</style>

@section('content')
<div class="mx-4">
  <div class="d-flex border-bottom title-part-padding px-0 mb-3 align-items-center">
    <div>
      <h4 class="mb-0">Contas bancárias</h4>
    </div>
    <div class="ms-auto">
            <div class="btn-group">
              <a href="{{route('bank_accounts.create')}}">
                <button type="button" class="btn btn-light-info text-info font-weight-medium rounded-pill px-4" href=""> Nova conta </button>
              </a>
            </div>
          </div>
  </div>
  <div class="row">
  @foreach($accounts as $account)
    <div id="div-bank_account-{{$account['id_bank_account']}}" class="col-md-4 col-xl-2 d-flex align-items-stretch">
      <div onclick="openEditBankAccount(event, '{{$account['id_bank_account']}}');" class="card bg-success text-white w-100 card-hover">
        <div class="card-header d-flex align-items-center">
          <h4 class="mb-0 text-white">{{$account['bank_account_name']}}</h4>
          <div class="ms-auto">
            <i style="font-size: 1.5em;" class="fa-1x mdi mdi-bank"></i>
          </div>
        </div>
        <div class="card-body" style="padding: 0.5rem 1rem;">
          <div class="d-flex align-items-center">
            <div class="ms-0 d-flex align-items-center">
              <!--<i class="fa-2x mdi mdi-currency-usd"></i> -->
              <h4 class="mt-2 text-white">R$ {{number_format($account['total'],2,",",".")}}</h4>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <div class="ms-0 d-flex align-items-center">
              <!--<i class="fa-2x mdi mdi-currency-usd"></i> -->
              <label class="mt-1 text-white">{{$account['bank_account_desc']}}</label>
            </div>
          </div>
          <div class="mt-2 d-flex">
            <h5 class="card-title text-white border-end pe-2">{{$account['bank_account_agency']}}</h4>
            <div class="ms-2">
              <h5 class="card-title text-white">{{$account['bank_account_number']}}</h4>
            </div>
            <div class="ms-auto">
              @if($account['id_bank_account'] != 1)
                <i onclick="window.location.replace('{{route('transations.index', $account['id_bank_account'])}}')" class="transactions-list fa-1x mdi mdi-view-list"></i>
                <i onclick="openModalBankAccount({{$account['id_bank_account']}})" class="delete-bank fa-1x mdi mdi-delete"></i>
              @endif
            </div>
            <!-- <h6 class="card-text fw-normal text-white-50">Shoes, Jeans, Party wear, Watchs</h6> -->
          </div>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<!-- Modal delete user -->
<div id="modal-delete-bank_account" class="modal fade" tabindex="-1" aria-labelledby="danger-header-modalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <input type="hidden" id="modal-delete-bank_account-id">
          <div class="modal-header modal-colored-header bg-danger text-white">
              <h4 class="modal-title" id="danger-header-modalLabel">Deletar Conta Bancaria
              </h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <h5 class="mt-0">Cuidado</h5>
              <p>Ao deletar uma conta bancaria, todos os dados atrelados a ela serão apagados junto.
              </p>
              <p>Realmente deseja seguir com essa ação?.
              </p>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn text-secondary btn-light-secondary"
                  data-bs-dismiss="modal">VOLTAR</button>
              <button type="button" onclick="deleteBankAccount()" class="btn btn-danger font-medium">SIM</button>
          </div>
      </div>
      <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
@endsection
@push('scripts')
 <!-- All Jquery -->
  <!-- -------------------------------------------------------------- -->
  <script src="{{url('/js/libs/jquery/dist/jquery.min.js')}}"></script>
  <!-- Bootstrap tether Core JavaScript -->
  <script src="{{url('/js/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
  <!-- apps -->
  <script src="{{url('/js/app.min.js')}}"></script>
  <script src="{{url('/js/app.init.js')}}"></script>
  <script src="{{url('/js/app-style-switcher.js')}}"></script>
  <!-- slimscrollbar scrollbar JavaScript -->
  <script src="{{url('/js/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
  <script src="{{url('/js/extra-libs/sparkline/sparkline.js')}}"></script>
  <!--Wave Effects -->
  <script src="{{url('/js/waves.js')}}"></script>
  <!--Menu sidebar -->
  <script src="{{url('/js/sidebarmenu.js')}}"></script>
  <!--Custom JavaScript -->
  <script src="{{url('/js/feather.min.js')}}"></script>
  <script src="{{url('/js/custom.min.js')}}"></script>
  <!-- This Page JS -->
  <script src="{{url('/js/extra-libs/prism/prism.js')}}"></script>

  <script>
    function openModalBankAccount(bank_id){
      $("#modal-delete-bank_account").modal('show');
      $("#modal-delete-bank_account-id").val(bank_id);
    }

    function openEditBankAccount(e,$id){
      console.log($(e.target))
      if($(e.target).is("div"))
      {
        window.location.replace('bank_accounts/'+$id+'/edit')
      }
    }

    function deleteBankAccount(){
      $id = $("#modal-delete-bank_account-id").val();
      $.ajax({
        url : "/bank_accounts/"+$id,
        type : 'delete',
        data : {'_token': "{{csrf_token()}}"},
        beforeSend : function(){
          // chamar loading.
        }
      })
      .done(function(msg){
        successmsg("Conta Bancaria deletada com sucesso!!!");
        $("#div-bank_account-"+$id).remove();
      })
      .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel deletar a conta bancaria");
      });
    }
  </script>
@endpush
