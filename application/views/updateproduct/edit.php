<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Edit product</h1>
                   
                </div>

<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">

      <form id="updateProductForm" method="post" action="<?= site_url('updateproduct/update'); ?>">
        <input type="hidden" name="id" value="<?= $product->id; ?>">

        <div class="mb-3">
          <label class="form-label">Product Code</label>
          <input type="text" name="code" class="form-control" value="<?= $product->code; ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Product Name</label>
          <input type="text" name="name" class="form-control" value="<?= $product->name; ?>" required>
        </div>

        <!-- Trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal">
          Update
        </button>
        <a href="<?= site_url('updateproduct'); ?>" class="btn btn-secondary">Back</a>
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
        Are you sure you want to update this product’s details?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" onclick="document.getElementById('updateProductForm').submit();">
          Yes, Update
        </button>
      </div>
    </div>
  </div>
</div>
