<!doctype html>
<h6>Quick report</h6>
<select id="productSelect" class="form-control mb-2">
<option value="0">All products</option>
<?php foreach($products as $p): ?>
<option value="<?php echo $p->id; ?>"><?php echo $p->name; ?></option>
<?php endforeach; ?>
</select>
<select id="rangeSelect" class="form-control mb-2">
<option value="daily">Daily</option>
<option value="weekly">Weekly</option>
<option value="monthly">Monthly</option>
</select>
<button id="loadBtn" class="btn btn-primary">Load Chart</button>
</div>
</div>


<canvas id="mainChart" height="100"></canvas>
</div>


<script>
document.getElementById('loadBtn').addEventListener('click', function(){
var pid = document.getElementById('productSelect').value;
var range = document.getElementById('rangeSelect').value;
fetch('/reports/data/' + range + '?product_id=' + pid)
.then(r=>r.json()).then(json=>{
renderChart(json);
});
});


var chartInstance = null;
function renderChart(json){
var ctx = document.getElementById('mainChart').getContext('2d');
if(chartInstance) chartInstance.destroy();
chartInstance = new Chart(ctx, {
type: 'bar',
data: {
labels: json.labels,
datasets: [
{ label: 'Qty', data: json.qty, yAxisID: 'A' },
{ label: 'Sales', data: json.sales, yAxisID: 'B', type: 'line' }
]
},
options: {
scales: {
yAxes: [{ id:'A', position:'left' }, { id:'B', position:'right' }]
}
}
});
}
</script>

<div class="mb-3">
<button onclick="exportCSV()" class="btn btn-success">Export CSV</button>
<button onclick="exportPDF()" class="btn btn-danger">Export PDF</button>
</div>
<script>
function exportCSV(){
var pid = document.getElementById('productSelect').value;
var range = document.getElementById('rangeSelect').value;
window.location = '/reports/export/csv/' + range + '?product_id=' + pid;
}
function exportPDF(){
var pid = document.getElementById('productSelect').value;
var range = document.getElementById('rangeSelect').value;
window.location = '/reports/export/pdf/' + range + '?product_id=' + pid;
}
</script>
</body>
</html>