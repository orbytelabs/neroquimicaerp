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
                    <div class="col-md-4 form-group">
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
                    <div class="col-md-4 form-group">
                      <label>Valor Mensal <span class="text-danger">*</span></label>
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
                        <label>Vencimento <span class="text-danger">*</span></label>
                        <div class="controls">
                            <input
                              autocomplete="off"
                              type="date"
                              name="contract_expiration"
                              value="{{date_format($contracts->contract_expiration, 'Y-m-d')}}"
                              class="form-control"
                              required
                              data-validation-required-message="Esse campo é obrigatório"
                              readonly
                            />
                        </div>
                    </div>
                    <div class="col-md-6 mt-4 form-group">
                      <label>Contrato PDF<span class="text-danger">*</span></label>
                      <input id="contract_file" type="file" name="contract_file" class="form-control"/>
                    </div>
                  </div>
                  <div class="row mt-4">
                    <div class="col-md-12 form-group ">
                        <h5><b>Contratos</b></h5>
                        <div>
                        <table id="list-contracts" class="table table-bordered nowrap display">
                            <thead>
                                <tr>
                                  <th>#</th>
                                  <th>Nome do arquivo</th>
                                  <th>Vigente</th>
                                  <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                              @foreach($files as $index => $data)
                                <tr id="tr-{{$index}}">
                                  <td>{{$index+1}}</td>
                                  <td><a target="_blank" href="{{'/uploads/contracts/'.$data['contract_file']}}">{{$data['contract_file']}}</a></td>
                                  <td>
                                    <input type="hidden" value="{{$data['id_contract_file']}}" id="id_file-{{$index}}">
                                    <div class="form-check form-switch">
                                      <input data-id="{{$data['id_contract_file']}}" class="form-check-input checkboxVigente" {{$data['status'] == '1' ? 'checked' : ''}} type="checkbox" role="switch" name="checkboxVigente[]">
                                    </div>
                                  </td>
                                  <td>
                                    <a target="_blank" class="text-info" download href="{{'/uploads/contracts/'.$data['contract_file']}}">
                                      <i style='font-size: 22px;' class='mdi mdi-cloud-download'></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="openModalcloseDocument({{$index}})" class="text-danger delete">
                                      <i style='font-size: 22px;' class='mdi mdi-delete'></i>
                                    </a>
                                  </td>
                                </tr>
                              @endforeach
                            </tbody>
                        </table>
                        </div>
                    </div>
            </div>

                  <div class="text-xs-right">
                    <button type="submit" class="btn btn-info rounded-pill px-4">
                      Salvar
                    </button>
                    <a href="{{route('contracts.index')}}">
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
                <h4 class="modal-title" id="danger-header-modalLabel">Deseja deletar o arquivo?
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0">Cuidado</h5>
                <p>Ao excluir o arquivo ele será apagado permanentemente.</p>
                <p>Realmente deseja seguir com essa ação?.</p>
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
        successmsg("Contrato atualizado com sucesso!!!");
        setTimeout(() => {
          window.location.replace("{{route('contracts.index')}}")
        }, 1500);
      })
      .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg();
      });
    }

    contContratos = {{count($files)}};

    $(".checkboxVigente").change(function(){
      if(this.checked){
        $(".checkboxVigente").prop('checked', false);
        $(this).prop('checked', true);

        var $id = $(this).data('id');

        console.log($id);

        $.ajax({ // adicionar arquivo no banco de dados
          url : "{{route('contracts.changeMainFile', $contracts->id_contract)}}",
          type : 'put',
          data : {
            'file_id': $id,
            "_token": "{{ csrf_token() }}"
          },
        })
        .done(function(data){
          // chamar função de acerto.
          successmsg("Arquivo atualizado com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
          // chamar função de erro
          errormsg();
        });
      }
    });
    
    $("#contract_file").change(function(){
      var arquivo= this.value;
      var string='C:\\fakepath\\';
      arquivo = arquivo.toString().replace(string,"");

      var $form = document.getElementById("form-update-contracts")
      $form = new FormData($form)

      $.ajax({ // adicionar arquivo no banco de dados
        url : "{{route('contracts.newFile', $contracts->id_contract)}}",
        type : 'post',
        data : $form,
        contentType: false,
        // cache: false,
        processData: false,
      })
      .done(function(data){
        // chamar função de acerto.
        successmsg("Arquivo adicionado com sucesso!!!");
        addContractTable(arquivo, data);
      })
      .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg();
      });

      $("#contract_file").val("");
    });

    function addContractTable(arquivo, id){
      var tr= 
      '<tr id="tr-'+contContratos+'">'
        +'<td>'+contContratos+'</td>'
        +'<td>'+arquivo+'</td>'
        +'<td>'
          +'<input type="hidden" value="'+id+'" id="id_file-'+contContratos+'">'
          +'<div class="form-check form-switch">'
            +'<input class="form-check-input checkboxVigente" data-id="'+id+'" type="checkbox" role="switch" name="checkboxVigente[]" id="checkboxVigente'+contContratos+'"> '
          +'</div>'
        +'</td>'
        +'<td>'
          +'<a href="javascript:void(0)" onclick="openModalcloseDocument('+contContratos+')" class="text-danger delete">'
            +'<i style="font-size: 22px;" class="mdi mdi-delete"></i>'
          +'</a>'
        +'</td>'
      +'</tr>'

      $("table#list-contracts tbody").append(tr);     
      contContratos++;
      load_events();                           
    }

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
      var file_id = $("#id_file-"+id).val();

      $.ajax({
        url : "/contracts/"+file_id+"/closeDocument",
        type : 'delete',
        data : {'_token': "{{csrf_token()}}"},
        beforeSend : function(){
          // chamar loading.
        }
      })
      .done(function(msg){
        $("#modal-delete-document").modal('hide');
        $("#tr-"+id).remove();

        successmsg("Arquivo apagado com sucesso!!!");
      })
      .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel apagar o documento!!");
      });
    }

    load_events();
    </script>
@endpush
