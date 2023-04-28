<!DOCTYPE html>
<html>
  <head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <title>
          Relatório de Estoque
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
                <h1>Relatório de estoque</h1>
            </div>
    </div>
    @php  
        $venda_d = 0;
        $venda_r = 0;
        $venda_l = 0;
    @endphp
    <table>
        <tr>
            <th style="background-color: #0074b8;">Vendas</th>
        </tr>
    </table>
    @foreach($vendas as $v => $s)
        <table>
            <tr>
                <th style="" colspan="2">{{$s[0]['client_name']}}</th>
                <th style="background-color: #ffffff; color:black" colspan="6">{{$s[0]['client_corporate_name']}}</th>
            </tr> 
            <tr>
                <th style="background-color: #0074b8;">Produto</th>
                <th style="background-color: #0074b8;">QTD</th>
                <th style="background-color: #0074b8;">Custo</th>
                <th style="background-color: #0074b8;">Valor Venda</th>
                <th style="background-color: #0074b8;">Valor Total</th>
                <th style="background-color: #0074b8;">Lucro</th>
                <th style="background-color: #0074b8;">Lucro (%)</th>
                <th style="background-color: #0074b8;">Data</th>
            </tr>
            @php
                $cliente_d = 0;
                $cliente_r = 0;
                $cliente_l = 0;
            @endphp
            @foreach($s as $u => $l)
                @php 
                    $cliente_d += $l['sale_product_total_price']*$l['sale_product_quantity'];
                    $cliente_r += $l['sale_product_sale_price']*$l['sale_product_quantity']; 
                    $cliente_l += $l['sale_product_profit']*$l['sale_product_quantity'];
                    
                    $venda_d += $l['sale_product_total_price']*$l['sale_product_quantity'];
                    $venda_r += $l['sale_product_sale_price']*$l['sale_product_quantity']; 
                    $venda_l += $l['sale_product_profit']*$l['sale_product_quantity'];
                    
                @endphp

                <tr>
                    <td>{{$l['product_name']}}-{{$l['product_sku']}}</td>
                    <td>{{$l['sale_product_quantity']}}</td>
                    <td>R$ {{number_format($l['sale_product_total_price'],2,',','.')}}</td>
                    <td>R$ {{number_format($l['sale_product_sale_price'],2,',','.')}}</td>
                    <td>R$ {{number_format($l['sale_product_sale_price']*$l['sale_product_quantity'],2,',','.')}}</td>
                    <td>R$ {{number_format($l['sale_product_profit'],2,',','.')}}</td>
                    <td>{{$l['sale_product_profit_percentage']}}%</td>
                    <td>{{date('d/m/Y', strtotime($l['sale_date']))}}</td>
                </tr>
            @endforeach
        <!-- <tr> -->
            <td style="background-color: #f8f9fa; font-weight: bold;" colspan="2">Totais</td>
            <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($cliente_d,2,'.',',')}}</td>
            <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($cliente_r,2,'.',',')}}</td>
            <td style="background-color: #f8f9fa; font-weight: bold;">-</td>
            <td style="background-color: #f8f9fa; font-weight: bold;">R$ {{number_format($cliente_l,2,',','.')}}</td>
            <td style="background-color: #f8f9fa; font-weight: bold;">{{number_format(($cliente_l/$cliente_r)*100,2,',','.')}}%</td>
            <!-- </tr> -->
        </table>
    @endforeach

    <table>
        <tr>
            <th style="background-color: #0074b8;">Serviços</th>
        </tr>
    </table>

    <table>
        <tr>
            <th colspan="12" style="background-color: #0074b8;">Balanço</th>
        </tr>
        <tr>
            <th style="background-color: #0074b8;">TIPO</th>
            <th style="background-color: #0074b8;">DESPESAS</th>
            <th style="background-color: #0074b8;">RECEITAS</th>
            <th style="background-color: #0074b8;">LUCRO</th>
            <th style="background-color: #0074b8;">LUCRO(%)</th>
        </tr>
        <tr>
            <td>Vendas</td>
            <td>R$ {{number_format($venda_d,2,',','.')}}</td>
            <td>R$ {{number_format($venda_r,2,',','.')}}</td>
            <td>R$ {{number_format($venda_l,2,',','.')}}</td>
            <td>{{number_format(($venda_l/$venda_r)*100,2,',','.')}}%</td>
        </tr>
        <tr>
            <td>Serviços</td>
            <td>R$ {{number_format(0,2,',','.')}}</td>
            <td>R$ {{number_format(0,2,',','.')}}</td>
            <td>R$ {{number_format(0,2,',','.')}}</td>
            <td>-%</td>
        </tr>
        <tr>
            <td>Total Geral</td>
            <td>R$ {{number_format($venda_d,2,',','.')}}</td>
            <td>R$ {{number_format($venda_r,2,',','.')}}</td>
            <td>R$ {{number_format($venda_l,2,',','.')}}</td>
            <td>{{number_format(($venda_l/$venda_r)*100,2,',','.')}}%</td>
        </tr>
    </table>
    <p><strong>Observações:</strong></p>
    <ul>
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
