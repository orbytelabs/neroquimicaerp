@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
    <div class="col-12 mx-2">
        <div class="card">
            <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Lançamento</h4>
            </div>
            <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-create-register">
                    @csrf
                    <div class="mb-12 row">
                        <div class="col-md-12 mb-3 form-group">
                            <label>Descrição <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                name="cashbook_description"
                                value="{{$financial->cashbook_description}}"
                                id="cashbook_title"
                                
                                class="form-control"
                                />
                            </div>
                        </div>
                        <div class="col-md-12 mb-3 form-group">
                            <label>Descrição <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="hidden"
                                name="id_cashbook"
                                value="{{$financial->id_cashbook}}"
                                id="id_cashbook"
                                
                                class="form-control"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Tipo <span class="text-danger">*</span></label>
                            <div class="controls">
                                <select disabled id="cashbook_type" class="form-control select2" name="cashbook_type">
                                    <option {{($financial->cashbook_type == 0 ? 'selected' : '')}} value='0'>Receita</option>
                                    <option {{($financial->cashbook_type == 1 ? 'selected' : '')}} value='1'>Despesa</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2 mb-3 form-group">
                            <label>Data <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                
                                type="text"
                                name="cashbook_date"
                                value="{{$financial->cashbook_date_f}}"
                                id="cashbook_date"
                                class="form-control"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Recorrencia <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                disabled
                                type="text"
                                name="cashbook_recurrence"
                                value="{{$financial->cashbook_recurrence}}"
                                id="cashbook_recurrence"
                                class="form-control"
                                />
                            </div>
                        </div>

                        <div class="col-md-3 mb-3 form-group">
                            <label>Tempo de Recorrencia <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                type="text"
                                disabled
                                name="cashbook_recurrencetime"
                                value="{{$financial->cashbook_recurrencetime}}"
                                id="cashbook_recurrencetime"
                                class="form-control"
                                />
                            </div>
                        </div>

                        <!-- <div class="col-md-3 mb-3 form-group">
                            <label>Info. Pagamento <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                disabled
                                type="text"
                                name="cashbook_paymentinfo"
                                value="{{$financial->cashbook_paymentinfo}}"
                                id="cashbook_paymentinfo"
                                class="form-control"
                                />
                            </div>
                        </div> -->

                        <!-- <div class="col-md-3 mb-3 form-group">
                            <label>Tipo de pagamento <span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                disabled
                                type="text"
                                name="cashbook_paymentinfotype"
                                value="{{$financial->cashbook_paymentinfotype}}"
                                id="cashbook_paymentinfotype"
                                class="form-control"
                                />
                            </div>
                        </div> -->

                        @if($financial->id_purchase_order)
                            <div class="col-md-4 mb-3 form-group">
                                <label>Codigo da Compra <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    autocomplete="off"
                                    disabled
                                    type="text"
                                    name="id_purchase_order"
                                    value="{{$financial->id_purchase_order}}"
                                    id="id_purchase_order"
                                    class="form-control"
                                    />
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 form-group">
                                <label>Fornecedor <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    autocomplete="off"
                                    type="text"
                                    name="client_name"
                                    disabled
                                    value="{{$financial->provider_name}}"
                                    id="client_name"
                                    class="form-control"
                                    />
                                </div>
                            </div>
                        @elseif($financial->id_sale)
                            <div class="col-md-4 mb-3 form-group">
                                <label>Codigo da Venda <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    autocomplete="off"
                                    disabled
                                    type="text"
                                    name="sale_code"
                                    id="sale_code"
                                    value="{{$financial->id_sale}}"
                                    class="form-control"
                                    />
                                </div>
                            </div>

                            <div class="col-md-4 mb-3 form-group">
                                <label>Cliente <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    autocomplete="off"
                                    disabled
                                    type="text"
                                    name="client_name"
                                    value="{{$financial->client_name}}"
                                    id="client_name"
                                    class="form-control"
                                    />
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-md-3 mb-3 form-group">
                            <label>Valor Original<span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                
                                type="text"
                                name="cashbook_value"
                                value="R$ {{number_format($financial->cashbook_value,2,",",".")}}"
                                id="cashbook_value"
                                class="form-control"
                                />
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 form-group">
                            <label>Valor Restante<span class="text-danger">*</span></label>
                            <div class="controls">
                                <input
                                autocomplete="off"
                                disabled
                                type="text"
                                name="s"
                                value="R$ {{number_format($financial->cashbook_value_rest,2,",",".")}}"
                                id="c"
                                class="form-control"
                                />
                            </div>
                        </div>

                       
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            @if($checks != [])
                                <h5 class="mb-2"><b>Cheques</b></h5>
                                <table id="list-checks" class="table table-responsive table-striped table-bordered nowrap display">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Codigo</th>
                                            <th>Valor</th>
                                            <th>Data</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($checks as $index => $data)
                                            <tr>
                                                <td>{{$data['id_check']}}</td>
                                                <td>{{$data['check_number']}}</td>
                                                <td>{{$data['check_value']}}</td>
                                                <td>{{$data['check_maxdate_f']}}</td>
                                                <td>
                                                    @if($data['check_status'] == 0)
                                                    <button onclick="openModalNewRegister('check', {{$data['id_check']}})" class="btn btn-sm btn-outline-primary">Dar Baixa</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @elseif($billets != [])
                                <h5 class="mb-2"><b>Boletos</b></h5>
                                <table id="list-billets" class="table table-responsive table-striped table-bordered nowrap display">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Codigo</th>
                                            <th>Valor</th>
                                            <th>Data</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($billets as $index => $data)
                                            <tr>
                                                <td>{{$data['id_billet']}}</td>
                                                <td>{{$data['billet_number']}}</td>
                                                <td>{{$data['billet_value']}}</td>
                                                <td>{{$data['billet_maxdate_f']}}</td>
                                                <td>
                                                    @if($data['billet_status'] == 0)
                                                    <button onclick="openModalNewRegister('billet', {{$data['id_billet']}})" class="btn btn-sm btn-outline-primary">Dar Baixa</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>

                        <div class="col-md-12 mb-3">
                            <h5 class="mb-2"><b>Pagamentos</b></h5>
                            <table id="list-payments" class="table table-responsive table-striped table-bordered nowrap display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Dia do Pagamento</th>
                                        <th>Valor</th>
                                        <th>Conta</th>
                                        <th>Tipo</th>
                                        <th>
                                            @if($financial->cashbook_value > 0)
                                                <button onclick="openModalNewRegister('manual')" class="btn btn-sm btn-outline-primary">Novo</button>
                                            @endif
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="text-xs-right">
                        <a href="{{route('financial.index')}}">
                            <button type="button" class="btn btn-danger rounded-pill px-4">
                                Voltar
                            </button>
                        </a>
                        <a href="javascript:void();" onclick="storeCashbook()">
                            <button type="button" class="btn btn-primary rounded-pill px-4">
                                Editar
                            </button>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal delete user -->
    <div id="modal-delete-payment" class="modal fade" tabindex="-1"
        aria-labelledby="danger-header-modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-danger text-white">
                    <h4 class="modal-title" id="danger-header-modalLabel">Deletar Pagamento
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5 class="mt-0">Cuidado</h5>
                    <p>Ao deletar um pagamento, todos os dados atrelados a ele serão apagados junto.
                    </p>
                    <p>Realmente deseja seguir com essa ação?.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary btn-light-secondary"
                        data-bs-dismiss="modal">VOLTAR</button>
                    <button type="button" onclick="deletePayment()" class="btn btn-danger font-medium">SIM</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Modal add register -->
    <div id="modal-add-register" class="modal fade" tabindex="-1"
        aria-labelledby="primary-header-modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title" id="primary-header-modalLabel">Adicionar Pagamento
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-new-register">
                        @csrf
                        <input id="cashbook_register_type" name="type" type="hidden">
                        <input id="cashbook_register_id_document" name="id_document" type="hidden">

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Conta Bancaria</label>
                                <select class="form-control select2" id="id_bank_account" name="id_bank_account">
                                    
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Dia de pagamento <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    autocomplete="off"
                                    type="date"
                                    name="cashbook_register_paymentday"
                                    id="cashbook_register_paymentday"
                                    class="form-control"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>

                            <div class="col-md-6 mt-3 form-group" id="div-cashbook_register_value">
                                <label>Valor <span class="text-danger">*</span></label>
                                <div class="controls">
                                    <input
                                    autocomplete="off"
                                    type="number"
                                    name="cashbook_register_value"
                                    id="cashbook_register_value"
                                    class="form-control"
                                    step="0.01"
                                    required
                                    data-validation-required-message="Esse campo é obrigatório"
                                    />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary btn-light-secondary"
                        data-bs-dismiss="modal">VOLTAR</button>
                    <button type="button" onclick="createRegister()" class="btn btn-primary font-medium">SIM</button>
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
    <script src="{{url('/js/extra-libs/jqbootstrapvalidation/validation.js')}}"></script>
    <!-- Toast mensages -->
    <script src="{{url('/js/extra-libs/toastr/dist/build/toastr.min.js')}}"></script>
    <script src="{{url('/js/extra-libs/toastr/toastr-init.js')}}"></script>
    <script src="{{url('/js/notification-toast.js')}}"></script>
    <!-- mask cep -->
    <script src="{{url('/js/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="{{url('/js/libs/inputmask/dist/min/jquery.inputmask.bundle.min.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/jquery.inputmask.js')}}"></script>
    <script src="{{url('/js/libs/inputmask/dist/inputmask/inputmask.extensions.js')}}"></script>
    <script src="{{url('/js/pages/forms/mask/mask.init.js')}}"></script>
    <!-- select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>
    <script src="{{url('/js/pages/forms/select2/select2.js')}}"></script>

    <script>
        !(function (window, document, $) {
            "use strict";
            $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
                event.preventDefault();
                
            }
            });
        })(window, document, jQuery);

        $(function(){
            $(".select2").select2();

            $("#id_bank_account").select2({
                placeholder: 'Escolha uma conta bancaria',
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
            
            listPayments();
        });

        function openModalNewRegister(type, id = null){
            $("#modal-add-register").modal('show');
            
            $("#cashbook_register_type").val(type);
            $("#cashbook_register_id_document").val(id);
            $("#id_bank_account").val("");
            $("#cashbook_register_paymentday").val("");
            $("#cashbook_register_value").val("");

            if(type == 'check' || type == 'billet')
                $("#div-cashbook_register_value").hide();
            else
                $("#div-cashbook_register_value").show();
        }

        function listPayments(){
          $('#list-payments').DataTable( {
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
                url: "{{route('cashbook_register.list', $financial->id_cashbook)}}",
                dataSrc: 'data'
              },
              columns: [
                  { data: 'id_cashbook_register' },
                  { data: 'paymentday' },
                  { data: 'cashbook_register_value', render: function(data){
                    return data.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                  }},
                  { data: 'bank_account_name'},
                  { data: null, render: function(data){
                    if(data.id_billet)
                        return 'Boleto';
                    else if(data.id_check)
                        return 'Cheque';
                    else
                        return 'Manual';
                  }},
                  { data: null, render: function(data, idx, tp){
                    return '<div  class="action-btn" style="float: right; font-size: 22px;">'
                              +'<a href="javascript:void(0)" onclick="openModalDeletePayment('+data.id_cashbook_register+')" class="text-danger delete ">'
                                +'<i class="mdi mdi-delete"></i>'
                              +'</a>'
                            +'</div>';
                  }},
              ]
          });
        }

        function createRegister(){
            $.ajax({
                url : "{{route('cashbook_register.store', $financial->id_cashbook)}}",
                type : 'post',
                data : $("#form-new-register").serialize(),
                beforeSend : function(){
                    // chamar loading.
                }
            })
            .done(function(data){
                // chamar função de acerto.
                $("#modal-add-register").modal('hide');
                successmsg("Pagamento cadastrado com sucesso!!!");
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg();
            });
        }

        function openModalDeletePayment($id){
            id = $id;
            $("#modal-delete-payment").modal('show');
        }

        function deletePayment(){
            $.ajax({
            url : "/cashbook_register/"+id+"/destroy",
            type : 'delete',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
                // chamar loading.
            }
            })
            .done(function(msg){
                $("#modal-delete-payment").modal('hide');
                successmsg("Pagamento deletado com sucesso!!!");
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                errormsg("Não foi possivel deletar o pagamento");
            });
        }
function storeCashbook(){

    $.ajax({
        url : "{{route('financial.editCashbookStore')}}",
        type : 'post',
        data : {
            '_token': "{{csrf_token()}}",
            'id_cashbook' : $('#id_cashbook').val(),
            'cashbook_description' : $('#cashbook_description').val(),
            'cashbook_date' : $('#cashbook_date').val(),
            'cashbook_value' : $('#cashbook_value').val(),
        },
        beforeSend : function(){
            // chamar loading.
            $('.preloader').show()
        }
    })
    .done(function(data){
        $('.preloader').hide()
        successmsg("Registro salvo com sucesso!");
        setTimeout(() => {
            window.location.replace("{{route('financial.index')}}")
        }, 1500);
    })
    .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel inserir o registro!");
    });
}

    </script>
@endpush
