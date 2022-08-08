@extends('layouts.layout')
@push('css')
<link href="{{url('/css/fullcalendar/dist/fullcalendar.min.css')}}" rel="stylesheet" />
<link href="{{url('/css/calendar/calendar.css')}}" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="">
                                <div class="row">
                                    <div class="col-lg-12 border-end pe-0">
                                        <div class="card-body">
                                            <div class="row">
                                                   
                                                    <div class="form-inline col-sm-12 col-md-6 col-lg-2">
                                                        <a href="#" data-bs-toggle="modal"
                                                            data-bs-target="#add-new-event"
                                                            class="btn  mt-3 btn-info d-block w-100 waves-effect waves-light">
                                                            <i class="ti-plus"></i> Registro
                                                        </a>
                                                    </div>
                                                    <div class="form-inline  col-sm-12 col-md-6 col-lg-2">
                                                        <a href="#" data-bs-toggle="modal"
                                                            data-bs-target="#add-new-event"
                                                            class="btn  mt-3 btn-info d-block w-100 waves-effect waves-light">
                                                            <i class="ti-plus"></i> Chueque
                                                        </a>
                                                    </div>
                                                    <div class="form-inline col-sm-12 col-md-6 col-lg-2">
                                                        <a href="#" data-bs-toggle="modal"
                                                            data-bs-target="#add-new-event"
                                                            class="btn  mt-3 btn-info d-block w-100 waves-effect waves-light">
                                                            <i class="ti-plus"></i> Boleto
                                                        </a>
                                                    </div>
                                                    
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="card-body calender-sidebar">
                                            <div id="calendar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal View and Add -->
                <div class="modal none-border" id="add-new-event" >
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header d-flex align-items-center">
                                <h4 class="modal-title" id="title-modal"><strong>Registrar</strong> nova movimentação</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hideModal()"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    @csrf
                                    <div class="row">
                                        <div class="col-8 mt-4">
                                            <label class="control-label">Descrição</label>
                                            <input class="form-control form-white"  type="text"id="cashbook_description"  />
                                            <input class="form-control form-white"  type="hidden"id="id_cashbook"  />
                                            
                                        </div>
                                        <div class="col-4 mt-4">
                                            <label class="control-label">Data</label>
                                            <input class="form-control form-white"  type="date"id="cashbook_date"  />
                                        </div>
                                        <div class="col-12 mt-4">
                                            <label class="control-label">Valor</label>
                                            <input class="form-control form-white"  type="text"id="cashbook_value"  />
                                            
                                        </div>

                                        <div class="col-12 mt-4"  id="tipo">
                                            <label class="control-label col-12 ">Tipo</label>
                                            <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_r" onchange="showElement('#paymenteToggle')">
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Receita
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_d" onchange="showElement('#paymenteToggle')">
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Despesa
                                                    </label>
                                                </div>
                                        </div>
                                        

                                        
                                       
                                        
                                        <div class="col-4 mt-4">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" onclick="showElement('#recurrence_number')" type="checkbox" id="cashbook_recurrence">
                                                <label class="form-check-label" for="flexSwitchCheckDefault">Recorrente?</label>
                                            </div>
                                            

                                        </div>
                                        <div class="col-6 mt-4" style="display:none" id="recurrence_number">
                                                <label class="control-label">Numero de repretições</label>
                                                <input class="form-control form-white"   type="number" id="cashbook_recurrencetime" />
                                        </div>

                                        <div class="col-12 mt-4" style="display:none" id="paymenteToggle">
                                            <label class="control-label "></label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" onclick="showElement('#paymentInformation')" type="checkbox" id="cashbook_paymentinfo">
                                                <label class="form-check-label" for="flexSwitchCheckDefault">Informações de pagamento?</label>
                                            </div>
                                            

                                        </div>
                                        <div class="col-12" style="display:none" id="paymentInformation">
                                            <div class="col-12 mt-4"  >
                                                    <label class="control-label">Metodo</label>
                                                    <select class="form-control form-white" onchange="showPaymentsInfo(this)" id="cashbook_paymentinfotype">
                                                        <option ></option>
                                                        <option value="1">Cartão</option>
                                                        <option value="2">Boleto</option>
                                                        <option value="3">Dinheiro</option>
                                                        <option value="4">PIX</option>
                                                        <option value="5">TED</option>
                                                        <option value="6">Cheque</option>
                                                    </select>
                                            </div>

                                            <div class="col-12 mt-4" style="display:none" id="pixKey">
                                                <label class="control-label">Chave Pix</label>
                                                <input class="form-control form-white"   type="text"
                                                    id="cashbook_pixkey" />
                                            </div>
                                            <div class="row col-12" style="display:none" id="bancInfo">
                                                <div class="col-8 mt-4" >
                                                    <label class="control-label">Banco</label>
                                                    <input class="form-control form-white"   type="text"
                                                        id="cashbook_pibank" />
                                                </div>
                                                
                                                <div class="col-4 mt-4" >
                                                    <label class="control-label">Agência</label>
                                                    <input class="form-control form-white"   type="text"
                                                        id="cashbook_piagency" />
                                                </div>

                                                <div class="col-8 mt-4" >
                                                    <label class="control-label">Conta</label>
                                                    <input class="form-control form-white"   type="text"
                                                        id="cashbook_piaccount" />
                                                </div>

                                            </div>

                                        </div>
                                        
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button"  id="salvar" class="btn btn-danger waves-effect waves-light " 
                                    onclick="storeCashbook()">Save
                                </button>
                                <button type="button" id="editar"  class="btn btn-danger waves-effect waves-light " 
                                    onclick="updateCashbook()">Editar
                                </button>
                                <button type="button" id="apagar"  class="btn btn-danger waves-effect waves-light " 
                                    onclick="removeCashbook()">Apagar
                                </button>
                                <button type="button" class="btn btn-secondary waves-effect"
                                    data-bs-dismiss="modal" onclick="hideModal()">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END MODAL -->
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
<script src="{{url('/js/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="{{url('/js/extra-libs/taskboard/js/jquery-ui.min.js')}}"></script>
<script src="{{url('/js/pages/datatable/datatable-advanced.init.js')}}"></script>
<script src="{{url('/js/extra-libs/toastr/dist/build/toastr.min.js')}}"></script>
<script src="{{url('/js/extra-libs/toastr/toastr-init.js')}}"></script>
<script src="{{url('/js/notification-toast.js')}}"></script>
<script src="{{url('js/libs/moment/min/moment.min.js')}}"></script>
<script src="{{url('js/libs/fullcalendar/dist/fullcalendar.js')}}"></script>
<script>
  
    ! function($) {
    "use strict";
    var CalendarApp = function() {
        
        this.$body = $("body")
        this.$calendar = $('#calendar'),
            this.$event = ('#calendar-events div.calendar-events'),
            this.$categoryForm = $('#add-new-event form'),
            this.$extEvents = $('#calendar-events'),
            this.$modal = $('#my-event'),
            this.$saveCategoryBtn = $('.save-category'),
            this.$calendarObj = null
    };


    /* on drop */
    CalendarApp.prototype.onDrop = function(eventObj, date) {
            var $this = this;
            successmsg('Você arrastou um item de fora');
            // retrieve the dropped element's stored Event Object
            var originalEventObject = eventObj.data('eventObject');
            var $categoryClass = eventObj.attr('data-class');
            // we need to copy it, so that multiple events don't have a reference to the same object
            var copiedEventObject = $.extend({}, originalEventObject);
            // assign it the date that was reported
            copiedEventObject.start = date;
            if ($categoryClass)
                copiedEventObject['className'] = [$categoryClass];
            // render the event on the calendar
            $this.$calendar.fullCalendar('renderEvent', copiedEventObject, true);
            // is the "remove after drop" checkbox checked?
            if ($('#drop-remove').is(':checked')) {
                // if so, remove the element from the "Draggable Events" list
                eventObj.remove();
            }

        },
        /* on click on event */
        // CalendarApp.prototype.onEventClick = function(calEvent, jsEvent, view) {

        //     var $this = this;
        //     // successmsg()
        //     console.log(calEvent)
        //     $.ajax({
        //         url : "{{route('financial.getCashbook')}}",
        //         type : 'post',
        //         data : {'_token': "{{csrf_token()}}", id_cashbook: $(calEvent).data('id')},
        //         beforeSend : function(){
        //             // chamar loading.
        //             // $('#preloader').show()
        //         }
        //         })
        //     .done(function(data){
        //         $('#preloader').hide()
        //         successmsg("Registro salvo com sucesso!");
                
        //     })
        //     .fail(function(jqXHR, textStatus, msg){
        //         // chamar função de erro
        //         errormsg("Não foi possivel inserir o registro!");
        //     });

        // },
        /* Clicar em uma data do calendário */
        CalendarApp.prototype.onSelect = function(start, end, allDay) {
            
            var $this = this;
            successmsg('Você selecionou um item')            
        },
        CalendarApp.prototype.enableDrag = function() {
                      

            //init events
            $(this.$event).each(function() {
                // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
                // it doesn't need to have a start or end
                var eventObject = {
                    title: $.trim($(this).text()) // use the element's text as the event title
                };
                // store the Event Object in the DOM element so we can get to it later
                $(this).data('eventObject', eventObject);
                // make the event draggable using jQuery UI
                $(this).draggable({
                    zIndex: 999,
                    revert: true, // will cause the event to go back to its
                    revertDuration: 0 //  original position after the drag
                });
            });
            
        }
    /* Initializing */
    CalendarApp.prototype.init = function() {
            this.enableDrag();
            /*  Initialize the calendar  */
            var date = new Date();
            var d = date.getDate();
            var m = date.getMonth();
            var y = date.getFullYear();
            var form = '';
            var today = new Date($.now());
            
            
            var $this = this;
            
            console.log(defaultEvents)
            $this.$calendarObj = $this.$calendar.fullCalendar({
            slotDuration: '00:15:00',
            /* If we want to split day time each 15minutes */
            minTime: '08:00:00',
            maxTime: '19:00:00',
            defaultView: 'month',
            handleWindowResize: true,

            header: {
                left: 'prev,next,today',
                center: 'title',
                right: null,
            },
            
            events: defaultEvents,
            editable: true,
            droppable: true, // this allows things to be dropped onto the calendar !!!
            eventLimit: true, // allow "more" link when too many events
            selectable: true,
            drop: function(date) {$this.onDrop($(this), date);},
            select: function(start, end, allDay) { $this.onSelect(start, end, allDay); },
            eventClick: function(calEvent, jsEvent, view) { $this.onEventClick(calEvent, jsEvent, view); }

            });
            
            

            //on new event
            this.$saveCategoryBtn.on('click', function() {
                var categoryName = $this.$categoryForm.find("input[name='category-name']").val();
                var categoryColor = $this.$categoryForm.find("select[name='category-color']").val();
                if (categoryName !== null && categoryName.length != 0) {
                    $this.$extEvents.append('<div class="calendar-events mb-3" data-class="bg-' + categoryColor + '" style="position: relative;"><i class="fa fa-circle text-' + categoryColor + ' me-2" ></i>' + categoryName + '</div>')
                    $this.enableDrag();
                }

            });
        },
   
        //init CalendarApp
        $.CalendarApp = new CalendarApp, $.CalendarApp.Constructor = CalendarApp
        
}(window.jQuery),

//initializing CalendarApp
$(window).on('load', function() {
    const defaultEvents = [];
});
$('.fc-draggable').on('drop', function() {
    $('.fc-time').hide();
    console.log('asd')

});
$( document ).ready(function() {
    $('#editar').hide();
    $('#apagar').hide();
    $('#cashbook_type_r').attr('checked', 'checked')

    $.ajax({
        url : "{{route('financial.getEvents')}}",
        type : 'get',
        data : {'_token': "{{csrf_token()}}"},
        beforeSend : function(){
        // chamar loading.
            $('#preloader').show()
        }
    })
    .done(function(data){
        
        defaultEvents = data
        $.CalendarApp.init()
        $('#preloader').hide()
        
    })
    .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel realizar a baixa no produto");
    });
})

function showElement($this){
    $($this).slideToggle();
}

function showPaymentsInfo($this){
    

    if($($this).val() == 4){
        $('#pixKey').show(300);
        $('#bancInfo').hide(300);
        
    }
    if($($this).val() == 5){
        $('#bancInfo').show(300);
        $('#pixKey').hide(300);
    }
        
}

function storeCashbook(){
    $.ajax({
        url : "{{route('financial.storeCashbook')}}",
        type : 'post',
        data : {
            '_token': "{{csrf_token()}}",
            'cashbook_description' : $('#cashbook_description').val(),
            'cashbook_type' : $('#cashbook_type').val(),
            'cashbook_date' : $('#cashbook_date').val(),
            'cashbook_value' : $('#cashbook_value').val(),
            'cashbook_recurrence' : $('#cashbook_recurrence').val(),
            'cashbook_recurrencetime' : $('#cashbook_recurrencetime').val(),
            'cashbook_paymentinfo' : $('#cashbook_paymentinfo').val(),
            'cashbook_paymentinfotype' : $('#cashbook_paymentinfotype').val(),
            'cashbook_pixkey' : $('#cashbook_pixkey').val(),
            'cashbook_pibank' : $('#cashbook_pibank').val(),
            'cashbook_piagency' : $('#cashbook_piagency').val(),
            'cashbook_piaccount' : $('#cashbook_piaccount').val(),
        },
        beforeSend : function(){
        // chamar loading.
            $('#preloader').show()
        }
    })
    .done(function(data){
        $('#preloader').hide()
        successmsg("Registro salvo com sucesso!");
        setTimeout(() => {
            window.location.replace("{{route('financial.calendar')}}")
        }, 1500);
    })
    .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel inserir o registro!");
    });
}

function viewCashbook(id){
    $.ajax({
        url : "{{route('financial.getCashbook')}}",
        type : 'post',
        data : {'_token': "{{csrf_token()}}", id_cashbook:id},
        beforeSend : function(){
            // chamar loading.
            // $('#preloader').show()
        }
        })
    .done(function(data){
        $('#add-new-event').show()       
        $('#title-modal').html('Visualizar Registro')    
        
        $('#cashbook_description').val(data.cashbook_description)
        if(data.cashbook_type == 1){
            $('#cashbook_type_d').attr('checked', 'checked')
            showElement('#paymenteToggle')
        }
        $('#cashbook_date').val(data.cashbook_date)
        $('#cashbook_value').val(data.cashbook_value)
        if(data.cashbook_recurrence == 1){
            $('#cashbook_recurrence').attr('checked', 'checked')
            showElement('#recurrence_number')
        }
        $('#cashbook_recurrencetime').val(data.cashbook_recurrencetime)
        if(data.cashbook_paymentinfo == 1){
            $('#cashbook_paymentinfo').attr('checked', 'checked')
            showElement('#paymentInformation')
        }
        $('#cashbook_paymentinfotype').val(data.cashbook_paymentinfotype).change()
        $('#cashbook_pixkey').val(data.cashbook_pixkey)
        $('#cashbook_pibank').val(data.cashbook_pibank)
        $('#cashbook_piagency').val(data.cashbook_piagency)
        $('#cashbook_piaccount').val(data.cashbook_piaccount)   
        $('#id_cashbook').val(data.id_cashbook)  
        console.log(data.cashbook_date); 
        $('#editar').show();
        $('#apagar').show();
        $('#salvar').hide();
    })
    .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel inserir o registro!");
    });
}
function removeCashbook(){
    var id = $('#id_cashbook').val();
    console.log(id)
    $.ajax({
        url : '/financial/'+id+'/removeCashbook',
        type : 'delete',
        data : {'_token': "{{csrf_token()}}"},
        beforeSend : function(){
            // chamar loading.
            // $('#preloader').show()
        }
        })
    .done(function(data){
        successmsg('Registro apagado!!')
        setTimeout(() => {
            window.location.replace("{{route('financial.calendar')}}")
        }, 1500);
    })
    .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg("Não foi possivel apagar o registro!");
    });
}
function hideModal(){
    $('#editar').hide();
    $('#apagar').hide();
    $('#salvar').show();
    $('#tipo').html('')
    $('#tipo').html('<label class="control-label col-12 ">Tipo</label>'+
                    '<div class="form-check-inline">'+
                            '<input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_r" checked="checked" onchange="showElement("#paymenteToggle")">'+
                            '<label class="form-check-label" for="flexRadioDefault2">'+
                                'Receita'+
                            '</label>'+
                        '</div>'+
                        '<div class="form-check-inline">'+
                            '<input class="form-check-input" type="radio" name="cashbook_type" id="cashbook_type_d" onchange="showElement("#paymenteToggle")">'+
                            '<label class="form-check-label" for="flexRadioDefault2">'+
                                'Despesa'+
                            '</label>'+
                        '</div>'
        )
    $('#cashbook_paymentinfo').removeAttr('checked')
    $('#cashbook_recurrence').removeAttr('checked')
 
    $('#cashbook_paymentinfotype').val('').change()
    $('#cashbook_recurrencetime').val('')
    $('#cashbook_value').val('')
    $('#cashbook_date').val('')
    $('#cashbook_pixkey').val('')
    $('#cashbook_pibank').val('')
    $('#cashbook_piagency').val('')
    $('#cashbook_piaccount').val('') 
    $('#cashbook_description').val('')
    $('#id_cashbook').val('') 
    $('#pixKey').hide(300);
    $('#bancInfo').hide(300);
    $('#paymentInformation').hide(300);
    $('#paymenteToggle').hide(300);
    $('#recurrence_number').hide(300);
    $('#add-new-event').hide();
    
}
</script>
@endpush