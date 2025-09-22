             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Adjust Price</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        
                    </div>
                </div>

<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <!-- Added id="priceForm" -->
      <form id="priceForm" method="post" action="<?= site_url('updateprice/update'); ?>">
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
          <label class="form-label">New Price (MWK)</label>
          <input type="number" name="price" class="form-control" step="0.01" value="<?= $product->price; ?>" required>
        </div>

        <!-- Trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal">
          Update
        </button>
        <a href="<?= site_url('updateprice'); ?>" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</section>

<!-- Bootstrap Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Update</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to update this product price?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" onclick="document.getElementById('priceForm').submit();">
          Yes, Update
        </button>
      </div>
    </div>
  </div>
</div>
