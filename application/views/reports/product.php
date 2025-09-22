<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Product Report</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="p-4">
<div class="container">
<h3><?php echo $product ? $product->name : 'All products'; ?> — <?php echo ucfirst($range); ?> report</h3>


<div class="row mb-3">
<div class="col-md-3"><div class="card p-3">Total sales (range)</div></div>
<div class="col-md-3"><div class="card p-3">Units sold (range)</div></div>
<div class="col-md-3"><div class="card p-3">Avg price</div></div>
</div>


<canvas id="productChart"></canvas>
</div>


<script>
var product_id = <?php echo json_encode($product_id); ?>;
var range = <?php echo json_encode($range); ?>;
fetch('/reports/data/' + range + '?product_id=' + product_id)
.then(r=>r.json()).then(json=>{
var ctx = document.getElementById('productChart').getContext('2d');
new Chart(ctx, { type: 'line', data: { labels: json.labels, datasets:[{label:'Sales',data:json.sales},{label:'Qty',data:json.qty}] } });
});
</script>
<div class="mb-3">
<a href="/reports/export/csv/<?php echo $range; ?>?product_id=<?php echo $product_id; ?>" class="btn btn-success">CSV</a>
<a href="/reports/export/pdf/<?php echo $range; ?>?product_id=<?php echo $product_id; ?>" class="btn btn-danger">PDF</a>
</div>


<table class="table table-bordered">
<tr><th>ID</th><th>Qty</th><th>Total</th><th>Date</th></tr>
<?php foreach($paginated['rows'] as $r): ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['qty']; ?></td>
<td><?php echo $r['total_price']; ?></td>
<td><?php echo $r['sale_date']; ?></td>
</tr>
<?php endforeach; ?>
</table>


<?php echo $pagination_links; ?>
</body>
</html>