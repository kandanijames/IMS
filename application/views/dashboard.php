<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
      <div class="btn-group me-2">
        <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
      </div>
      <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
        <span data-feather="calendar"></span>
        This week
      </button>
    </div>
  </div>

  <div class="container my-5">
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
          <tbody id="sales-table"><!-- Filled by AJAX --></tbody>
        </table>
      </div>
    </div>

    <!-- Charts -->
    <div class="mt-5">
      <h3 class="mb-3">Sales Per Product (Bar Chart)</h3>
      <canvas id="salesChart" height="100"></canvas>
    </div>

    <div class="mt-5">
      <h3 class="mb-3">Sales Trend (Last 7 Days)</h3>
      <canvas id="salesTrendChart" height="100"></canvas>
    </div>
  </div>
</main>

<!-- jQuery + Chart.js -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function(){
    $.ajax({
        url: "<?= site_url('dashboard/get_dashboard_data') ?>",
        method: "GET",
        dataType: "json",
        success: function(data){
            // ✅ Format numbers with thousand separators
            const formatNumber = (num, decimals = 0) => {
                return Number(num).toLocaleString("en-US", {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            };

            // ✅ Summary Cards
            let cards = `
              <div class="col-md-4">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Total Sales</h5>
                    <p class="card-value">MWK ${formatNumber(data.total_sales, 2)}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Stock</h5>
                    <p class="card-value">${formatNumber(data.stock, 0)}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card text-center shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">Low Stock</h5>
                    <p class="card-value">${formatNumber(data.low_stock, 0)}</p>
                  </div>
                </div>
              </div>
            `;
            $("#summary-cards").html(cards);

            // ✅ Sales Table
            let rows = "";
            $.each(data.sales, function(i, item){
                rows += `
                  <tr>
                    <td>${i+1}</td>
                    <td>${item.product}</td>
                    <td>${formatNumber(item.quantity, 0)}</td>
                    <td>MWK ${formatNumber(item.price, 2)}</td>
                    <td>MWK ${formatNumber(item.total, 2)}</td>
                  </tr>
                `;
            });
            $("#sales-table").html(rows);

            // ✅ Sales Per Product Chart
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
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });

            // ✅ Sales Trend Chart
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
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }
        }
    });
});
</script>

<!-- ✅ CSS -->
<style>
.card-value {
    white-space: nowrap; 
    overflow: hidden; 
    text-overflow: ellipsis; 
    font-weight: bold;
    display: block;
    font-size: clamp(14px, 2vw, 28px); /* Auto shrink if too big */
}
</style>
