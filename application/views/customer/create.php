<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Create Invoice</h1>
    </div>

    <!-- Alerts -->
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" id="invoiceForm">

                <!-- Customer Selection -->
                <div class="mb-3 row">
                    <label for="customer_id" class="col-sm-2 col-form-label">Customer</label>
                    <div class="col-sm-8">
                        <select class="form-select" id="customer_id" name="customer_id" required>
                            <option value="">-- Select Customer --</option>
                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?> (<?= htmlspecialchars($c['phone']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                            + Add
                        </button>
                    </div>
                </div>

                <!-- Initial Payment -->
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Initial Payment</label>
                    <div class="col-sm-10">
                        <input type="number" name="initial_payment" step="0.01" class="form-control" placeholder="Optional">
                    </div>
                </div>

                <hr>
                <h5>Invoice Items</h5>

                <div id="items">
                    <div class="row mb-2 item">
                        <div class="col-7 col-md-8 mb-2 mb-md-0">
                            <select name="items[0][product_id]" class="form-select" required>
                                <option value="">-- Select Product --</option>
                                <?php foreach($products as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= number_format($p['price'],2) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-5 col-md-4">
                            <input type="number" name="items[0][qty]" class="form-control" placeholder="Qty" min="1" required>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addItem()">+ Add Item</button>

                <div class="mt-3 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary">Save Invoice</button>
                    <a href="<?= site_url('invoice') ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Name</label>
                    <input type="text" id="new_customer_name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Phone</label>
                    <input type="text" id="new_customer_phone" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">Email</label>
                    <input type="email" id="new_customer_email" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">Address</label>
                    <textarea id="new_customer_address" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" id="saveCustomerBtn" class="btn btn-primary">Save Customer</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let itemIndex = 1;

// Add new item row dynamically
function addItem(){
    let html = `
    <div class="row mb-2 item">
        <div class="col-7 col-md-8 mb-2 mb-md-0">
            <select name="items[${itemIndex}][product_id]" class="form-select" required>
                <option value="">-- Select Product --</option>
                <?php foreach($products as $p): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= number_format($p['price'],2) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-5 col-md-4">
            <input type="number" name="items[${itemIndex}][qty]" class="form-control" placeholder="Qty" min="1" required>
        </div>
    </div>`;
    document.getElementById('items').insertAdjacentHTML('beforeend', html);
    itemIndex++;
}

// AJAX Add Customer
document.getElementById('saveCustomerBtn').addEventListener('click', function(){
    let name = document.getElementById('new_customer_name').value.trim();
    if(!name){ alert("Name is required"); return; }

    let formData = new FormData();
    formData.append('name', name);
    formData.append('phone', document.getElementById('new_customer_phone').value.trim());
    formData.append('email', document.getElementById('new_customer_email').value.trim());
    formData.append('address', document.getElementById('new_customer_address').value.trim());

    fetch("<?= site_url('customer/ajax_create') ?>", { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if(data.status){
            let select = document.getElementById('customer_id');
            let option = document.createElement('option');
            option.value = data.id;
            option.text = data.name + " (" + data.phone + ")";
            option.selected = true;
            select.add(option);

            // Close modal
            let modalEl = document.getElementById('addCustomerModal');
            let modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();

            // Clear inputs
            document.getElementById('new_customer_name').value = '';
            document.getElementById('new_customer_phone').value = '';
            document.getElementById('new_customer_email').value = '';
            document.getElementById('new_customer_address').value = '';

        } else {
            alert(data.message);
        }
    })
    .catch(err => { console.error(err); alert("Error saving customer"); });
});
</script>
