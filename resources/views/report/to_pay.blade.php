<!DOCTYPE html>
<html>
  <head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <title>
          Relatório de Lançamentos a Receber
    </title>
    <style>
      body {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* background-color: #f8f9fa; */
        font-family: Arial, sans-serif;
        font-size: 0.7rem;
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
        max-width: 1310px;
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
        /* text-align: left; */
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
                <h1>Relatório de Lançamentos a Pagar</h1>
                <h3 style="margin-left: 94px;">Período: {{date('d/m/Y', strtotime($data_inicial))}} a {{date('d/m/Y', strtotime($data_final))}}</h3>
            </div>
    </div>
    <table>
      <tr>
        <th style="background-color: #0074b8;">Titulo</th>
        <th style="background-color: #0074b8;">Data</th>
        <th style="background-color: #0074b8;">Recorrencia</th>
        <th style="background-color: #0074b8;">Metodo de pagamento<th>
        <th style="background-color: #0074b8;">Valor</th>
        <th style="background-color: #0074b8;">PIX</th>
        <th style="background-color: #0074b8;">Banco</th>
        <th style="background-color: #0074b8;">Agencia</th>
        <th style="background-color: #0074b8;">Conta</th>
      </tr>
      @php $total = 0; @endphp
      @foreach($cashbooks as $v => $s)
      @php $total = $total + $s['cashbook_value'] @endphp
      <tr>
        <td>{{$s['cashbook_title']}}</td>
        <td>{{date('d/m/Y', strtotime($s['cashbook_date']))}}</td>
        <td>{{$s['cashbook_recurrencetime']}}</td>
        <td>{{$s['pagamento']}}<td>
        <td>R$ {{number_format($s['cashbook_value'],2,',','.')}}</td>
        <td>{{$s['cashbook_pixkey']}}</td>
        <td>{{$s['cashbook_pibank']}}</td>
        <td>{{$s['cashbook_piagency']}}</td>
        <td>{{$s['cashbook_piaccount']}}</td>
      </tr>
      @endforeach
      <!-- <tr> -->
        <td style="background-color: #f8f9fa; font-weight: bold;" colspan="5">Total</td>
        <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($total,2,',','.')}}</td>
      <!-- </tr> -->
        </table>
    <p><strong>Observações:</strong></p>
    <ul>
      <li>Somente são exibidas as vendas com NF-e com status Autorizada, exceto quando selecionado para mostrar todas as notas.</li>
      <li>O valor foi obtido através da formula: Total = ∑(Valor_unitário_produto * qauntidade_produto).</li>
      <li>Ao clicar no numero da NF-e o DANFE serác baixado.</li>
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
       
    </script>
  </body>
</html>
