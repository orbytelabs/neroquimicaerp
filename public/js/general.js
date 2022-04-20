$(function(){
    callNotificatios();

    setInterval(function(){
        callNotificatios();
    },900000);
});

function callNotificatios(){
    $.ajax({
        url : "/notifications/list",
        type : 'get',
    })
    .done(function(data){
    $html = '';

    if(data){
        $("#notification-alert").html('<span class="heartbit"></span><span class="point"></span>');

        $.each(data, function($idx, $value){
            $date = dateFormated();
            n_date = new Date($value['created_at'])

            if($date == n_date)
                $date_custom = n_date;
            else
                $date_custom = getDateTime($value['created_at']);
            
            $html +=
            '<a href="javascript:void(0)" class="message-item d-flex align-items-center border-bottom px-3 py-2">'
                +'<span class="btn btn-light-danger text-danger btn-circle">'
                    +'<i data-feather="link" class="feather-sm fill-white"></i>'
                +'</span>'
                +'<div class="w-75 d-inline-block v-middle ps-3">'
                    +'<h5 class="message-title mb-0 mt-1 fs-3 fw-bold">'+$value['notification_title']+'</h5>'
                    +'<span class="fs-2 text-nowrap d-block time text-truncate fw-normal text-muted mt-1">'+$value['notification_body']+'</span>'
                    +'<span class="fs-2 text-nowrap d-block subtext text-muted">'+$date_custom+'</span>'
                +'</div>'
            +'</a>';

            infomsg("Você possui uma nova notificação");
        });
    }

    if($html == '')
        $html = "<b>Você não possui novas notificações</b>"

    $("#notification-body").html($html);
    })
    .fail(function(jqXHR, textStatus, msg){
    // chamar função de erro
    });
}

function getDateTime($date = null){
    if($date)
        var data = new Date($date)
    else    
        var data = new Date();

        return data.getHours() + ':' + data.getMinutes();
}

function dateFormated($date = null){
    if($date)
        var data = new Date($date)
    else    
        var data = new Date();

    var dia  = data.getDate().toString(),
        diaF = (dia.length == 1) ? '0'+dia : dia,
        mes  = (data.getMonth()+1).toString(), //+1 pois no getMonth Janeiro começa com zero.
        mesF = (mes.length == 1) ? '0'+mes : mes,
        anoF = data.getFullYear();

    return diaF+"/"+mesF+"/"+anoF;
}