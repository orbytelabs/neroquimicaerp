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
                <h1>Relatório de Movimentação Bancária</h1>
                <h3 style="margin-left: 94px;">Período: {{date('d/m/Y', strtotime($data_inicial))}} a {{date('d/m/Y', strtotime($data_final))}}</h3>
            </div>
    </div>
    <table>
      <tr>
        <th style="background-color: #0074b8;"></th>
        <th style="background-color: #0074b8;">Segunda-feira</th>
        <th style="background-color: #0074b8;">Terça-feira</th>
        <th style="background-color: #0074b8;">Quarta-feira</th>
        <th style="background-color: #0074b8;">Quinta-feira</th>
        <th style="background-color: #0074b8;">Sexta-feira</th>
        <th style="background-color: #0074b8;">Sábado</th>
        <th style="background-color: #0074b8;">Domingo</th>
        <th style="background-color: #0074b8;">Previsão de Caixa</th>
      </tr>
      <tr>
        <td style="background-color: #f8f9fa; font-weight: bold;">Entradas</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['monday']['entradas']}}">R$ {{number_format($valor['monday']['entradas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['tuesday']['entradas']}}">R$ {{number_format($valor['tuesday']['entradas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['wednesday']['entradas']}}">R$ {{number_format($valor['wednesday']['entradas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['thursday']['entradas']}}">R$ {{number_format($valor['thursday']['entradas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['friday']['entradas']}}">R$ {{number_format($valor['friday']['entradas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['saturday']['entradas']}}">R$ {{number_format($valor['saturday']['entradas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['sunday']['entradas']}}">R$ {{number_format($valor['sunday']['entradas'],2,",",'.')}}</td>
        <td rowspan="4" style="background-color: #f8f9fa;font-weight: bold;">R$ {{number_format($saldo['sunday'],2,",",'.')}}</td>
      </tr>
      <tr>
      <tr>
        <td style="background-color: #f8f9fa; font-weight: bold;">Saidas</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['monday']['saidas']}}">R$ {{number_format($valor['monday']['saidas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['tuesday']['saidas']}}">R$ {{number_format($valor['tuesday']['saidas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['wednesday']['saidas']}}">R$ {{number_format($valor['wednesday']['saidas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['thursday']['saidas']}}">R$ {{number_format($valor['thursday']['saidas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['friday']['saidas']}}">R$ {{number_format($valor['friday']['saidas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['saturday']['saidas']}}">R$ {{number_format($valor['saturday']['saidas'],2,",",'.')}}</td>
        <td data-toggle="popover" data-html="true" data-content="{{$content['sunday']['saidas']}}">R$ {{number_format($valor['sunday']['saidas'],2,",",'.')}}</td>
      </tr>
      <tr>
          <td style="background-color: #f8f9fa; font-weight: bold;">Totais</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['monday'],2,",",'.')}}</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['tuesday'],2,",",'.')}}</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['wednesday'],2,",",'.')}}</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['thursday'],2,",",'.')}}</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['friday'],2,",",'.')}}</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['saturday'],2,",",'.')}}</td>
          <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($saldo['sunday'],2,",",'.')}}</td>

      </tr>
        </table>
    <p><strong>Observações:</strong></p>
    <ul>
      <li>O valor de "Entrada" se refere a todos os registros com valor positivo realizados em todas as contas bancárias durante o período especificado.</li>
      <li>O valor de "Saída" se refere a todas as retirada dinheiro realizadas em todas as contas bancária durante o período especificado.</li>
      <li>Caso não tenha havido movimentação em algum dia, a respectiva célula na tabela repetirá o total anterior.</li>
    </ul>
    <p>Leia o qrcode abaixo para validar a autenticidade desse relatório</p>
    <p ><img src="https://api.invertexto.com/v1/qrcode?token=2288%7CztK12Qpbuc6zp7MnU408Sr16THtJ9KDN&text=http%3A%2F%2Ferp.neroquimica.com.br%2Freport%2Fvalidator%3Ftoken%3D{{$code['verify_token']}}&scale=4"> </p>
    <p>Relatório impresso em : {{date('d/m/Y H:i:s', strtotime($code['created_at']))}}</p>

    <script>
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover({
            placement: 'top',
            trigger: 'hover'
            });
        });
    </script>
  </body>
</html>
