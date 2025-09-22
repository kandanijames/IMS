<div class="container py-4">
    <h3>Create Invoice</h3>

    <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
    <?php if(!empty($success)) echo '<div class="alert alert-success">'.$success.'</div>'; ?>

    <form method="post" action="<?= site_url('invoice/store') ?>">
        <div class="mb-3">
            <label>Customer</label>
            <div class="input-group">
                <select name="customer_id" class="form-control" id="customerSelect" required>
                    <option value="">Select customer</option>
                    <?php foreach($customers as $c): ?>
                        <option value="<?= htmlspecialchars($c['id']) ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                    Add New
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control">
        </div>

        <h5>Items</h5>
        <table class="table table-bordered" id="itemsTable">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th><button type="button" class="btn btn-sm btn-success" onclick="addRow()">Add</button></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <div class="mb-3">
            <label>Initial Payment</label>
            <input type="number" name="initial_payment" class="form-control" value="0" step="0.01">
        </div>

        <button class="btn btn-primary">Create Invoice</button>
        <a href="<?= site_url('invoice') ?>" class="btn btn-secondary">Back</a>
    </form>
</div>

<!-- Modal for adding new customer -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="addCustomerForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control">
          </div>
          <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Add Customer</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function addRow(){
    var index = $('#itemsTable tbody tr').length; // dynamic index
    var products = <?= json_encode($products) ?>;
    var options = products.map(p=>`<option value="${p.id}" data-price="${p.price}">${p.name} (${p.price})</option>`).join('');
    var row = `<tr>
        <td><select name="items[${index}][product_id]" class="form-control product-select">${options}</select></td>
        <td><input type="number" name="items[${index}][qty]" class="form-control qty" value="1" min="1"></td>
        <td class="price">0</td>
        <td class="total">0</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button></td>
    </tr>`;
    $('#itemsTable tbody').append(row);
    updatePrices();
}

function removeRow(btn){ 
    $(btn).closest('tr').remove(); 
    updatePrices(); 
}

function updatePrices(){
    $('#itemsTable tbody tr').each(function(){
        var price = parseFloat($(this).find('.product-select option:selected').data('price') || 0);
        $(this).find('.price').text(price.toFixed(2));
        var qty = parseInt($(this).find('.qty').val() || 1);
        $(this).find('.total').text((price*qty).toFixed(2));
    });
}

$(document).on('change','.product-select, .qty',updatePrices);

// AJAX for adding new customer
$('#addCustomerForm').submit(function(e){
    e.preventDefault();
    var formData = $(this).serialize();

    $.post('<?= site_url("customer/ajax_create") ?>', formData, function(res){
        if(res.status){
            // Add new customer to select and select it
            $('#customerSelect').append(`<option value="${res.id}" selected>${res.name}</option>`);

            // --- Bootstrap 5 modal hide fix ---
            var modalEl = document.getElementById('addCustomerModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if(modal) modal.hide();
            // -----------------------------------

            // Reset form
            $('#addCustomerForm')[0].reset();
        } else {
            alert(res.message || 'Error adding customer');
        }
    }, 'json');
});
</script>
