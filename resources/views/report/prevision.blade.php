<!DOCTYPE html>
<html>
  <head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <title>
         Relatório de Movimentação Bancária
    </title>
    <style>
      body {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* background-color: #f8f9fa; */
        font-family: Arial, sans-serif;
      }
      h1, h2, p {
        margin-top: 20px;
        margin-bottom: 10px;
        text-align: center;
        color: #222222;
      }
      table {
        border-collapse: collapse;
        width: 100%;
        max-width: 1300px;
        margin-top: 20px;
        margin-bottom: 20px;
        border: 2px solid #0074b8;
        background-color: #ffffff;
      }
      th, td {
        padding: 8px;
        text-align: center;
        border-bottom: 1px solid #0074b8;
      }
      th {
        background-color: #0074b8;
        color: #ffffff;
      }
      td:first-child {
        text-align: left;
        font-weight: bold;
      }
      td:not(:first-child) {
        font-weight: bold;
      }
      tr:nth-child(2n) {
        background-color: #f8f9fa;
      }
      ul {
        margin-top: 20px;
        margin-bottom: 20px;
        color: #222222;
      }
      li {
        margin-top: 10px;
        margin-bottom: 10px;
      }
    </style>
  </head>
  <body>
    <div class="d-flex align-items-center">
            <div style="margin-right: 47px;">
                <img src="https://neroquimica.com.br/wp-content/uploads/2022/12/logoAZUL.png" alt="Logo da Empresa">
            </div>
            <div style="margin-right: 300px;">
                <h1>Fluxo de Caixa</h1>
                <h3 style="margin-left: 94px;">Período: {{date('d/m/Y', strtotime($data_inicial))}} a {{date('d/m/Y', strtotime($data_final))}}</h3>
            </div>
    </div>
    @foreach($content as $i => $c)
    
    <table>
      <tr>
        <th style="background-color: #0074b8;"></th>
        <th style="background-color: #0074b8;">Segunda-feira @isset($c['monday']['data']) {{$c['monday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Terça-feira @isset($c['tuesday']['data']) {{$c['tuesday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Quarta-feira @isset($c['wednesday']['data']) {{$c['wednesday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Quinta-feira @isset($c['thursday']['data']) {{$c['thursday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Sexta-feira @isset($c['friday']['data']) {{$c['friday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Sábado @isset($c['saturday']['data']) {{$c['saturday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Domingo @isset($c['sunday']['data']) {{$c['sunday']['data']}} @endisset</th>
        <th style="background-color: #0074b8;">Previsão de Caixa</th>
      </tr>
      <tr>
        <td style="background-color: #f8f9fa; font-weight: bold;">Entradas</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['monday']['entradas'])? $c['monday']['entradas'] : ''}}">R$ {{isset($valor[$i]['monday']['entradas'])? number_format($valor[$i]['monday']['entradas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['tuesday']['entradas'])? $c['tuesday']['entradas'] : ''}}">R$ {{isset($valor[$i]['tuesday']['entradas'])? number_format($valor[$i]['tuesday']['entradas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['wednesday']['entradas'])? $c['wednesday']['entradas'] : ''}}">R$ {{isset($valor[$i]['wednesday']['entradas'])? number_format($valor[$i]['wednesday']['entradas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['thursday']['entradas'])? $c['thursday']['entradas'] : ''}}">R$ {{isset($valor[$i]['thursday']['entradas'])? number_format($valor[$i]['thursday']['entradas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['friday']['entradas'])? $c['friday']['entradas'] : ''}}">R$ {{isset($valor[$i]['friday']['entradas'])? number_format($valor[$i]['friday']['entradas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['saturday']['entradas'])? $c['saturday']['entradas'] : ''}}">R$ {{isset($valor[$i]['saturday']['entradas'])? number_format($valor[$i]['saturday']['entradas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['sunday']['entradas'])? $c['sunday']['entradas'] : ''}}">R$ {{isset($valor[$i]['sunday']['entradas'])? number_format($valor[$i]['sunday']['entradas'],2,",",'.') : 0,00}}</td>
        
      </tr>
      <tr>
      <tr>
        <td style="background-color: #f8f9fa; font-weight: bold;">Saidas</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['monday']['saidas'])? $c['monday']['saidas'] : ''}}">R$ {{isset($valor[$i]['monday']['saidas'])? number_format($valor[$i]['monday']['saidas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['tuesday']['saidas'])? $c['tuesday']['saidas'] : ''}}">R$ {{isset($valor[$i]['tuesday']['saidas'])? number_format($valor[$i]['tuesday']['saidas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['wednesday']['saidas'])? $c['wednesday']['saidas'] : ''}}">R$ {{isset($valor[$i]['wednesday']['saidas'])? number_format($valor[$i]['wednesday']['saidas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['thursday']['saidas'])? $c['thursday']['saidas'] : ''}}">R$ {{isset($valor[$i]['thursday']['saidas'])? number_format($valor[$i]['thursday']['saidas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['friday']['saidas'])? $c['friday']['saidas'] : ''}}">R$ {{isset($valor[$i]['friday']['saidas'])? number_format($valor[$i]['friday']['saidas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['saturday']['saidas'])? $c['saturday']['saidas'] : ''}}">R$ {{isset($valor[$i]['saturday']['saidas'])? number_format($valor[$i]['saturday']['saidas'],2,",",'.') : 0,00}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{isset($c['sunday']['saidas'])? $c['sunday']['saidas'] : ''}}">R$ {{isset($valor[$i]['sunday']['saidas'])? number_format($valor[$i]['sunday']['saidas'],2,",",'.') : 0,00}}</td>
        
      </tr>
      <tr>
        <td style="background-color: #f8f9fa; font-weight: bold;">Totais</td>
        <td>R$ {{isset($valor[$i]['monday']['total'])? number_format($valor[$i]['monday']['total'],2,",",'.') : 0,00}}</td>
        <td>R$ {{isset($valor[$i]['tuesday']['total'])? number_format($valor[$i]['tuesday']['total'],2,",",'.') : 0,00}}</td>
        <td>R$ {{isset($valor[$i]['wednesday']['total'])? number_format($valor[$i]['wednesday']['total'],2,",",'.') : 0,00}}</td>
        <td>R$ {{isset($valor[$i]['thursday']['total'])? number_format($valor[$i]['thursday']['total'],2,",",'.') : 0,00}}</td>
        <td>R$ {{isset($valor[$i]['friday']['total'])? number_format($valor[$i]['friday']['total'],2,",",'.') : 0,00}}</td>
        <td>R$ {{isset($valor[$i]['saturday']['total'])? number_format($valor[$i]['saturday']['total'],2,",",'.') : 0,00}}</td>
        <td>R$ {{isset($valor[$i]['sunday']['total'])? number_format($valor[$i]['sunday']['total'],2,",",'.') : 0,00}}</td>
        <th rowspan="3">R$ {{isset($total_semana[$i]['total'])? number_format($total_semana[$i]['total'],2,",",'.') : 0,00}}</th>
      </tr>
        </table>
        @endforeach
    <p><strong>Observações:</strong></p>
    <ul>
      <li>O valor de "Entrada" se refere a todos os registros com valor positivo realizados em todas as contas bancárias durante o período especificado.</li>
      <li>O valor de "Saída" se refere a todas as retirada dinheiro realizadas em todas as contas bancária durante o período especificado.</li>
      <li>Caso não tenha havido movimentação em algum dia, a respectiva célula na tabela repetirá o total anterior.</li>
    </ul>
    <p>Leia o qrcode abaixo para validar a autenticidade desse relatório</p>
    <p ><img src="https://api.invertexto.com/v1/qrcode?token=2288%7CztK12Qpbuc6zp7MnU408Sr16THtJ9KDN&text=http%3A%2F%2Ferp.neroquimica.com.br%2Freport%2Fvalidator%3Ftoken%3D{{$code['verify_token']}}&scale=4"> </p>
    <p style="font-size: 0.8em;">Relatório impresso em {{date('d/m/Y H:i:s', strtotime($code['created_at']))}} por {{$code['user_name']}}</p>

    <!-- Modal -->
    <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            ...
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <script>
        $(document).ready(function() {
            $('[data-toggle="popover"]').click(function() {
                var content = $(this).attr('data-content');
                var colIndex = $(this).index();
                var colTitle = $('th').eq(colIndex).text();
                var content = $(this).attr('data-content');
                $('#exampleModalLong .modal-body').html(content);
                $('#exampleModalLong .modal-title').html(colTitle);
                $('#exampleModalLong').modal('show');
            });
        });
    </script>
  </body>
</html>
