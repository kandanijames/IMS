             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Reports</h1>
                    
                </div>

                <div class="mt-5">

<div class="container my-5">

  <!-- Filters -->
  <div class="row mb-4">
    <div class="col-md-3">
      <label>Time Range:</label>
      <select id="timeFilter" class="form-select">
        <option value="today">Today</option>
        <option value="7days" selected>Last 7 Days</option>
        <option value="month">This Month</option>
        <option value="year">This Year</option>
      </select>
    </div>
    <div class="col-md-3">
      <label>Product:</label>
      <select id="productFilter" class="form-select">
        <option value="">All Products</option>
        <?php
          $products = $this->db->get('products')->result();
          foreach($products as $p){
              echo "<option value='{$p->id}'>{$p->name}</option>";
          }
        ?>
      </select>
    </div>
    <div class="col-md-2 d-flex align-items-end">
      <button id="applyFilter" class="btn btn-primary">Apply Filter</button>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="row g-4" id="summary-cards"></div>

  <!-- Sales Table -->
  <div class="mt-5">
    <h3 class="mb-3">Sales Per Product</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody id="sales-table"></tbody>
      </table>
    </div>
  </div>

  <!-- Charts -->
  <div class="mt-5">
    <h3 class="mb-3">Sales Per Product (Bar Chart)</h3>
    <canvas id="salesChart" height="100"></canvas>
  </div>

  <div class="mt-5">
    <h3 class="mb-3">Daily Sales Trend</h3>
    <canvas id="salesTrendChart" height="100"></canvas>
  </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function loadReport(){
    const filter = $('#timeFilter').val();
    const product = $('#productFilter').val();

    $.ajax({
        url: "<?= site_url('reports/get_report_data') ?>",
        method: "GET",
        data: {filter: filter, product_id: product},
        dataType: "json",
        success: function(data){
          console.log(data);
            // ---------- Cards ----------
            let cards = `
              <div class="col-md-3">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Total Sales</h5>
                    <p class="card-text fs-4 fw-bold">MWK${data.total_sales}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Transactions</h5>
                    <p class="card-text fs-4 fw-bold">${data.transaction_count}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Stock On Hand</h5>
                    <p class="card-text fs-4 fw-bold">${data.stock}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Low Stock Products</h5>
                    <p class="card-text fs-4 fw-bold">${data.low_stock}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-3">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Top Product</h5>
                    <p class="card-text fs-4 fw-bold">${data.top_product}</p>
                  </div>
                </div>
              </div>
            `;
            $("#summary-cards").html(cards);

            // ---------- Sales Table ----------
            let rows = "";
            $.each(data.sales, function(i, item){
                rows += `
                  <tr>
                    <td>${i+1}</td>
                    <td>${item.product}</td>
                    <td>${item.quantity}</td>
                    <td>MWK${item.price}</td>
                    <td>MWK${item.total}</td>
                  </tr>
                `;
            });
            $("#sales-table").html(rows);

            // ---------- Sales per Product Bar Chart ----------
            const productLabels = data.sales.map(s => s.product);
            const productTotals = data.sales.map(s => s.total);

            new Chart(document.getElementById("salesChart"), {
                type: 'bar',
                data: {
                    labels: productLabels,
                    datasets: [{
                        label: 'Sales (MWK)',
                        data: productTotals,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'blue',
                        borderWidth: 1
                    }]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true } } }
            });

            // ---------- Daily Sales Trend ----------
            if(data.sales_trend && data.sales_trend.length > 0){
                const dates = data.sales_trend.map(s => s.sale_date);
                const dailyTotals = data.sales_trend.map(s => s.daily_total);

                new Chart(document.getElementById("salesTrendChart"), {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Daily Sales (MWK)',
                            data: dailyTotals,
                            borderColor: 'blue',
                            backgroundColor: 'rgba(0,123,255,0.2)',
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: { responsive: true, scales: { y: { beginAtZero: true } } }
                });
            }
        }
    });
}

// Load default
loadReport();

// Apply filter
$('#applyFilter').on('click', function(){
    loadReport();
});
</script>


