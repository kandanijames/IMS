             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Update stock</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        
                    </div>
                </div>
<section class="container mt-4">

  <div class="card shadow-sm">
    <div class="card-body">
      <!-- Added id="stockForm" -->
      <form id="stockForm" method="post" action="<?= site_url('updatestock/update'); ?>">
        <input type="hidden" name="id" value="<?= $product->id; ?>">

        <div class="mb-3">
          <label class="form-label">Product Code</label>
          <input type="text" class="form-control" value="<?= $product->code; ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Product Name</label>
          <input type="text" class="form-control" value="<?= $product->name; ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">New Stock Quantity</label>
          <input type="number" name="stock" class="form-control" value="<?= $product->stock; ?>" required>
        </div>

        <!-- Trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmStockModal">
          Update
        </button>
        <a href="<?= site_url('updatestock'); ?>" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</section>

<!-- Bootstrap Modal -->
<div class="modal fade" id="confirmStockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Stock Update</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to update the stock for this product?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" onclick="document.getElementById('stockForm').submit();">
          Yes, Update
        </button>
      </div>
    </div>
  </div>
</div>
