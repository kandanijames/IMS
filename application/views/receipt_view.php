<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Receipt <?=htmlspecialchars($sale['invoice_no'])?></title>
  <style>
    @media print {
      body {
        margin: 0;
        padding: 0;
      }
    }
    body {
      font-family: Arial, sans-serif;
      font-size: 11px;
      width: 58mm; /* or 80mm depending on printer */
      margin: 0 auto;
    }
    .center { text-align: center; }
    .line { border-top: 1px dashed #000; margin: 6px 0; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 2px 0; }
    th { border-bottom: 1px dashed #000; }
    td { vertical-align: top; }
    .right { text-align: right; }
    .totals td { padding-top: 4px; }
  </style>
</head>
<body onload="window.print();">

  <div class="center">
    <h3 style="margin:0;">My Shop</h3>
    <div>Address line</div>
    <div>Phone: 0000-000</div>
  </div>

  <div class="line"></div>

  <div>
    Invoice: <?=htmlspecialchars($sale['invoice_no'])?><br>
    Date: <?=htmlspecialchars($sale['created_at'])?>
  </div>

  <div class="line"></div>

  <table>
    <thead>
      <tr>
        <th style="text-align:left;">Item</th>
        <th>Qty</th>
        <th class="right">Price</th>
        <th class="right">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($sale['items'] as $it): ?>
      <tr>
        <td><?=htmlspecialchars($it['name'])?></td>
        <td><?=intval($it['qty'])?></td>
        <td class="right"><?=number_format($it['price'],2)?></td>
        <td class="right"><?=number_format($it['line_total'],2)?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="line"></div>

  <table>
    <tr class="totals">
      <td><strong>Total</strong></td>
      <td class="right" colspan="3"><strong><?=number_format($sale['total'],2)?></strong></td>
    </tr>
    <tr>
      <td>Paid</td>
      <td class="right" colspan="3"><?=number_format($sale['paid'],2)?></td>
    </tr>
    <tr>
      <td>Change</td>
      <td class="right" colspan="3"><?=number_format($sale['change'],2)?></td>
    </tr>
  </table>

  <div class="line"></div>

  <div class="center" style="margin-top:8px;">
    Thank you for your purchase!<br>
    Visit Again
  </div>

  <script>
    // optional: auto-close after printing
    window.onafterprint = function(){
      try{ window.close(); }catch(e){}
    };
  </script>
</body>
</html>
