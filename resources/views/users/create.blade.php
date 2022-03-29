@extends('layouts.layout')

@section('content')
<div class="col-12">
            <div class="card">
              <div class="border-bottom title-part-padding">
                <h4 class="card-title mb-0">Criar novo usuário</h4>
              </div>
              <div class="card-body">
                <form class="mt-4" novalidate>
                  <div class="mb-3 form-group">
                    <label>Nome <span class="text-danger">*</span></label>
                    <div class="controls">
                      <input
                        type="text"
                        name="text"
                        class="form-control"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label>CPF <span class="text-danger">*</span></label>
                    <div class="controls">
                      <input
                        type="text"
                        name="text"
                        class="form-control cpf-inputmask"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label>Email<span class="text-danger">*</span></label>
                    <div class="controls">
                      <input
                        type="email"
                        name="email"
                        class="form-control"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label>Senha<span class="text-danger">*</span></label>
                    <div class="controls">
                      <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label
                      >Confirmação de Senha<span class="text-danger"
                        >*</span
                      ></label
                    >
                    <div class="controls">
                      <input
                        type="password"
                        name="password2"
                        data-validation-match-match="password"
                        class="form-control"
                        required
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label
                      >Anexar imagem<span class="text-danger">*</span></label
                    >
                    <div class="controls">
                      <input
                        type="file"
                        name="file"
                        class="form-control"
                        required
                        data-validation-required-message="Esse campo é obrigatório"
                      />
                    </div>
                  </div>
                  <div class="mb-3 form-group">
                    <label>Permissões <span class="text-danger">*</span></label>
                    <div class="controls">
                      <select id="selectcountry" name="country[]" class="form-control" multiple style="width: 100%"></select>
                    </div>
                  </div>
                  <div class="text-xs-right">
                    <button
                      type="submit"
                      id="ts-success"
                      class="btn btn-info rounded-pill px-4"
                    >
                      Salvar
                    </button>
                    <button
                      type="button"
                      id="ts-error"
                      class="btn btn-danger rounded-pill px-4"
                    >
                      Cancelar
                    </button>
                  </div>
                </form>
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
    <script src="{{url('/js/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="{{url('/js/pages/datatable/datatable-advanced.init.js')}}"></script>
@endpush