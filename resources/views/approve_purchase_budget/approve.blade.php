@extends('layouts.layout')
@push('css')
<style>
    .custom-card{
        border: 1px solid #c1c1c1;
        border-radius: 7px;
        padding: 10px 15px;
    }

    .custom-border{
        border-right: 1px solid gray;
    }
</style>
@endpush
@section('content')
<div class="row">
  <div class="col-lg-12 col-xl-12 col-md-12">
    <div class="card mx-2">
      <div class="card-body">
        <div class="d-flex no-block align-items-center">
          <h4 class="card-title">Gerar orçamento para compra de produtos</h4>
        </div>
        <div class="row">
            <form autocomplete="off" class="mt-4" novalidate id="form-purchase_budget">
                @csrf
                <div>
                    @if($purchase_request->purchase_request_justify_provider)
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label>Motivo de ter menos que 3 fornecedores: </label>
                                <textarea disabled class="form-control">{{$purchase_request->purchase_request_justify_provider}}</textarea>
                            </div>
                        </div>
                    @endif
                    @foreach($budgets as $i => $budget)
                    
                        <div class="custom-card mb-2">
                            <div class="row">
                                <h4 class="mb-2">Fornecedor: {{$budget['provider_name']}} 
                                    @if($i == 0)
                                        <span class="badge bg-success">Recomendado</span>
                                    @endif
                                </h4>
                                <div class="mb-2">
                                    <div class="btn-group">
                                        <div>
                                            <p style="margin-bottom: 0px">Produto</p>
                                            <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($budget['avg_provider_rate_product'], 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        <div>
                                            <p style="margin-bottom: 0px; margin-left: 20px;">Entrega</p>
                                            <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($budget['avg_provider_rate_delivery'], 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        <div>
                                            <p style="margin-bottom: 0px; margin-left: 20px;">Atendimento</p>
                                            <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($budget['avg_provider_rate_attendance'], 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="mt-1">

                            <div class="row">
                                <h4 class="mb-2">Transportadora: {{$budget['shipping_name']}} </h4>
                                <div class="mb-2">
                                    <div class="btn-group">
                                        <div>
                                            <p style="margin-bottom: 0px">Tempo de Entrega</p>
                                            <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($budget['avg_shipping_rate_time'], 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        <div>
                                            <p style="margin-bottom: 0px; margin-left: 20px;">Atendimento</p>
                                            <label style="width: 100%; text-align: center;"><span style="font-size: 17px; font-weight: bold; top: -2px; position: relative;">{{round($budget['avg_shipping_rate_attendance'], 2)}}</span> <i style="font-size: 24px; color: #e9ba10" class="mdi mdi-star"></i></label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="mt-1">

                            <div class="row">
                                <h4 class="mb-4">Informações do orçamento</h4>
                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Tempo de entrega</label>
                                        <p>{{$budget['purchase_budget_deliverytime']}} Dias</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Data limite</label>
                                        <p>{{$budget['max_date']}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Frete</label>
                                        <p>R${{number_format($budget['purchase_budget_shippingprice'], 2, ',', '.')}}</p>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Condição de pag.</label>
                                        <p>{{$budget['purchase_budget_paymentterm']}}</p>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Metodo de pag.</label>
                                        @if($budget['purchase_budget_paymentmethod'] == 1)
                                            <p>Cartão</p>
                                        @elseif($budget['purchase_budget_paymentmethod'] == 2)
                                            <p>Boleto</p>
                                        @elseif($budget['purchase_budget_paymentmethod'] == 3)
                                            <p>Dinheiro</p>
                                        @elseif($budget['purchase_budget_paymentmethod'] == 4)
                                            <p>PIX</p>
                                        @elseif($budget['purchase_budget_paymentmethod'] == 5)
                                            <p>TED</p>
                                        @elseif($budget['purchase_budget_paymentmethod'] == 6)
                                            <p>Cheque</p>
                                        @endif
                                    </div>
                                </div>

                                @if($budget['purchase_budget_paymentmethod'] == 5)
                                    <div class="col-md-3">
                                        <div class="mb-3 form-group">
                                            <label>Banco</label>
                                            <p>{{$budget['purchase_budget_paymentbank']}}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3 form-group">
                                            <label>Agência</label>
                                            <p>{{$budget['purchase_budget_paymentagency']}}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3 form-group">
                                            <label>Conta</label>
                                            <p>{{$budget['purchase_budget_paymentaccount']}}</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Total</label>
                                        <p>R${{number_format($budget['budget_product_total'], 2, ',', '.')}}</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div id="div-provider-products-'+count_provider+'" class="mt-2 row">
                                <div class="col-md-12">
                                    <table class="table table-striped table-responsive table-bordered nowrap display">
                                        <thead>
                                            <tr>
                                                <th>Produto</th>
                                                <th>Preço</th>
                                                <th>Quantidade</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($budget['products'] as $index => $product)
                                            <tr>
                                                <td>{{$product['custom_product']}}</td>
                                                <td>R${{number_format($product['budget_product_price'], 4, ',', '.')}}</td>
                                                <td>{{number_format($product['budget_product_qty'],4,',','.')}}</td>
                                                <td>R${{number_format($product['budget_product_qty'] * $product['budget_product_price'], 4, ',', '.')}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if($i == 0) <!-- definir o mais barato -->
                                <button type="button" onclick="modalApprovedBudget(1, {{$budget['id_purchase_budget']}} , 1)" class="btn btn-info rounded-pill px-4 mt-2">Aprovar</button>
                            @else
                                <button type="button" onclick="modalApprovedBudget(1, {{$budget['id_purchase_budget']}})" class="btn btn-info rounded-pill px-4 mt-2">Aprovar</button>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div id="div-justify" class="mt-2" style="display: none">
                    <label>Justificativa</label>
                    <textarea class="form-control" id="textarea-justify" name="justify"></textarea>
                </div>
                <div class="text-xs-right mt-4">
                    <button type="button" onclick="modalApprovedBudget(0)" class="btn btn-danger rounded-pill px-4">Reprovar</button>
                    <a href="{{route('purchase_budget.indexApprove')}}">
                        <button type="button" class="btn btn-secondary rounded-pill px-4">Voltar</button>
                    </a>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal delete provider -->
<div id="modal-repprove-budget" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Reprovar Orçamento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao reprovar um orçamento não tem como reabrir o mesmo.</p>
                <p>Realmente deseja seguir com essa ação?.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" onclick="approveBudget()" class="btn btn-danger font-medium">SIM</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal delete provider -->
<div id="modal-approve-budget" class="modal fade" tabindex="-1"
    aria-labelledby="success-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-provider-id_provider">
            <div class="modal-header modal-colored-header bg-success text-white">
                <h4 class="modal-title" id="success-header-modalLabel">Aprovar Orçamento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao aprovar um orçamento, o mesmo será enviado para o setor financeiro.</p>
                <div id="div-modal-lowest">
                    <p><b>O orçamento escolhido não é o recomendado, por favor justifique sua escolha.</b></p>
                    <textarea class="form-control mb-2" id="input-justify" name="justify"></textarea>
                </div>    
                <p>Realmente deseja seguir com essa ação?.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn text-secondary btn-light-secondary" data-bs-dismiss="modal">VOLTAR</button>
                <button type="button" id="btn-approve" type="button" onclick="approveBudget()" class="btn btn-success font-medium">SIM</button>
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

<script>
    $(function(){
        $("#input-justify").on('keyup', function(){
            if($(this).val() != '')
                $("#btn-approve").prop("disabled",false);
            else
                $("#btn-approve").prop("disabled",true);
        })
    })

    function modalApprovedBudget(appr, id = null, low = 0){
        approved = appr;
        lowest = low;
        $id = id;
        
        if(approved == 1){
            if(lowest == 0){
                $("#div-modal-lowest").show();
                $("#btn-approve").prop("disabled",true);
            }
            else{
                $("#div-modal-lowest").hide();
                $("#btn-approve").prop("disabled",false);
            }

            $("#modal-approve-budget").modal('show');
        }
        else{
            $("#modal-repprove-budget").modal('show');
        }
    }

    function approveBudget(){
        $.ajax({
            url : "{{route('purchase_budget.approveBudget')}}",
            type : 'post',
            data: {
                'is_approved': approved,
                'id': $id,
                'purchase_request_id': {{$purchase_request_id}},
                'justify': $("#input-justify").val(),
                "_token": "{{ csrf_token() }}"
            },
            beforeSend : function(){
                // chamar loading.
            }
        })
        .done(function($data){
            successmsg("Solicitação atualizada com sucesso!!!");
            setTimeout(() => {
                window.location.replace("{{route('purchase_budget.indexApprove')}}")
            }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg();
        });
    }

</script>


@endpush
