@extends('layouts.layout')
@push('css')
<link href="/css/select2.css" rel="stylesheet" />
<link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">
@endpush
@section('content')
<div class="col-12 mx-2">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Editar contrato</h4>
              </div>
              <div class="card-body">
                <form autocomplete="off" class="mt-4" novalidate id="form-update-contracts">
                  @csrf
                  <div class="row">
                    <div class="col-md-3 form-group">
                      <label>Cliente <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                            autocomplete="off"
                            type="text"
                            name="id_client"
                            id="id_client"
                            class="form-control"
                            value="{{$contracts->name}}"
                            required
                            data-validation-required-message="Esse campo é obrigatório"
                            disabled
                          />
                      </div>
                    </div>
                    <div class="col-md-3 form-group">
                      <label>Valor Mensal do contrato <span class="text-danger">*</span></label>
                      <div class="controls">
                        <input
                          autocomplete="off"
                          type="text"
                          name="value_month_contract"
                          id="value_month_contract"
                          class="form-control"
                          value="{{$contracts->value_month_contract}}"
                          required
                          data-validation-required-message="Esse campo é obrigatório"
                        />
                      </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Vencimento do contrato <span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="date"
                              name="contract_expiration"
                              value="{{date_format($contracts->contract_expiration, 'Y-m-d')}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                            />
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                      <label>Enviar contrato<span class="text-danger">*</span></label>
                          <input id="contract_file" type="file" value="{{$contracts->contract_file}}"name="contract_file[]" class="form-control" multiple/>
                    </div>
                  </div>
                  <div class="row mt-4">
                    <div class="col-md-12 form-group ">
                        <p>Contratos</p>
                        <div>
                        <table id="list-contracts" class="table table-bordered nowrap display">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nome do arquivo</th>
                                    <th>Vigente</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>{{$contracts->contract_file}}</td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input checkboxVigente1" checked type="checkbox" role="switch" name="checkboxVigente[]" id="checkboxVigente1">
                                            <a href="javascript:void(0)" onclick="openModalcloseDocument()" class="text-danger delete ms-2">
                                              <i style='font-size: 19px;' class='mdi mdi-delete'></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>
            </div>

                  <div class="text-xs-right">
                    <button type="submit" class="btn btn-info rounded-pill px-4">
                      Salvar
                    </button>
                    <a href="{{route('clients.index')}}">
                      <button type="button" class="btn btn-danger rounded-pill px-4">
                        Cancelar
                      </button>
                    </a>
                  </div>
                </form>
              </div>
            </div>
          </div>

<!-- Modal encerrar contrato -->
<div id="modal-delete-document" class="modal fade" tabindex="-1"
    aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" id="modal-delete-document-id_document">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title" id="danger-header-modalLabel">Deseja encerrar contrato ?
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
                <button type="button" onclick="closeDocument()" class="btn btn-danger font-medium">SIM</button>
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
            updateContracts();
          }
        });
      })(window, document, jQuery);

      function updateContracts(){
        $.ajax({
          url : "{{route('contracts.update', $contracts->id_contract)}}",
          type : 'put',
          data : $("#form-update-contracts").serialize(),
          beforeSend : function(){
            // chamar loading.
          }
        })
        .done(function(msg){
          // chamar função de acerto.
          successmsg("Contrato cadastrado com sucesso!!!");
          setTimeout(() => {
            window.location.replace("{{route('contracts.index')}}")
          }, 1500);
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }
      

    var contContratos=1;
    function addContractTable(arquivo){
        contContratos++;
        if(contContratos==2){
            var checked='checked';
        }else{
            var checked='';
        }

        var tr= '<tr>'
        +'<td>'+contContratos+'</td><td>'+arquivo+'</td>'
          +'<td><div class="form-check form-switch"><input class="form-check-input checkboxVigente" '+checked+' type="checkbox" role="switch" name="checkboxVigente[]" id="checkboxVigente'+contContratos+'"> '
          +'<a href="javascript:void(0)" onclick="openModalcloseDocument('+contContratos+')" class="text-danger delete ms-2">'
            +'<i style="font-size: 19px;" class="mdi mdi-delete"></i>'
          +'</a>'
        +'</td></div></tr>';
        $("table#list-contracts tbody").append(tr);     
        load_events();                           
    }
    
    $("#contract_file").change(function(){
        var arquivo= this.value;
        var string='C:\\fakepath\\';
        arquivo= arquivo.toString().replace(string,"");

        if(arquivo !==''){
            addContractTable(arquivo);
        }
    });
    function load_events(){
        $("input.checkboxVigente").change(function(e){
            var ele = this;
            $("input.checkboxVigente").each(function() {
            $(this).prop('checked',false);
            });
            $(ele).prop('checked',true);
        });
    }

      
    function openModalcloseDocument(id_document){
          $("#modal-delete-document").modal('show');
          $("#modal-delete-document-id_document").val(id_document);
        }


    function closeDocument(){
          var id = $("#modal-delete-document-id_document").val();
          $.ajax({
            url : "/contracts/"+id+"/closeDocument",
            type : 'post',
            data : {'_token': "{{csrf_token()}}"},
            beforeSend : function(){
              // chamar loading.
            }
          })
          .done(function(msg){
            $('#list-contracts').DataTable().destroy()
            $("#modal-delete-document").modal('hide');
            setTimeout(() => {
               listContracts();
            }, 500);
           
          })
          .fail(function(jqXHR, textStatus, msg){
            // chamar função de erro
            errormsg("Não foi possivel apagar o documento!!");
          });
        }

    load_events();

   
    
    </script>
@endpush
