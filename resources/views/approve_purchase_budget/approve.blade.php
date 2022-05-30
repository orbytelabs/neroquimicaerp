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
                    @if($purchase_request->justify)
                        <div class="row">
                            <div class="col-md-12">
                                <label>Motivo de ter menos que 3 fornecedores: </label>
                                <textarea disabled class="form-control">$purchase_request->justify</textarea>
                            </div>
                        </div>
                    @endif
                    @foreach($budgets as $budget)
                        <div class="custom-card mb-2">
                            <div class="row">
                                <h4 class="mb-2">Fornecedor: {{$budget['provider_name']}}</h4>
                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Tempo de entrega <span class="text-danger">*</span></label>
                                        <p>{{$budget['purchase_budget_deliverytime']}} Dias</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3 form-group">
                                        <label>Data limite <span class="text-danger">*</span></label>
                                        <p>{{$budget['max_date']}}</p>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3 form-group">
                                        <label>Frete <span class="text-danger">*</span></label>
                                        <p>{{$budget['purchase_buget_shippingprice']}}</p>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-3 form-group">
                                        <label>Termo de pag. <span class="text-danger">*</span></label>
                                        <p>{{$budget['purchase_buget_paymentterm']}}</p>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-3 form-group">
                                        <label>Metodo de pag. <span class="text-danger">*</span></label>
                                        @if($budget['purchase_buget_paymentmethod'] == 1)
                                            <p>Cartão</p>
                                        @elif($budget['purchase_buget_paymentmethod'] == 2)
                                            <p>Boleto</p>
                                        @else
                                            <p>Dinheiro</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div id="div-provider-products-'+count_provider+'" class="mt-2 row">
                                <h4>Produtos:</h4>
                                @foreach($budget['products'] as $index => $product)
                                    <div class="col-md-6" id="div-product-'+count_provider+'-'+count_product[count_provider]+'">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3 form-group">
                                                    <label>Produto</label>
                                                    <p>{{$product['custom_product']}}</p>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="mb-3 form-group">
                                                    <label>Preço</label>
                                                    <p>{{$product['budget_product_price']}}</p>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3 form-group">
                                                    <label>Quantidade</label>
                                                    <p>{{$product['budget_product_qty']}}</p>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3 form-group {{$index == 0 || $index % 2 == 0 ? 'custom-border' : ''}}">
                                                    <label>Total</label>
                                                    <p>{{$product['budget_product_qty'] * $product['budget_product_price']}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-info rounded-pill px-4 mt-2">Aprovar</button>
                        </div>
                    @endforeach
                </div>
                <div id="div-justify" class="mt-2" style="display: none">
                    <label>Justificativa</label>
                    <textarea class="form-control" id="textarea-justify" name="justify"></textarea>
                </div>
                <div class="text-xs-right mt-4">
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Reprovar</button>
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
    !(function (window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation({
            preventSubmit: true,
            submitSuccess: function($form, event){
            event.preventDefault();
            createPurchaseBudget();
            }
        });
    })(window, document, jQuery);

</script>


@endpush
