             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Delete product</h1>
                    
                    <?php if($this->session->flashdata('success')):?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success');?>
                            </div>
                    <?php endif; ?>
                </div>
<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">

  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="table-primary">
        <tr>
          <td>No</td>
          <th>ID</th>
          <th>Name</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($products)): ?>
            <?php $count = 1; ?>
            <?php foreach ($products as $product): ?>
              <tr>
                <td><?= $count; ?></td>
                <td><?= $product->code; ?></td>
                <td><?= $product->name; ?></td>
                <td><?= $product->stock; ?></td>
                <td>MWK <?= $product->price; ?></td>
                <td>
                  <!-- Delete Button triggers modal -->
                  <button class="btn btn-danger btn-sm" 
                          data-bs-toggle="modal" 
                          data-bs-target="#deleteModal" 
                          data-id="<?= $product->code; ?>" 
                          data-name="<?= $product->name; ?>">
                    <i data-feather="trash-2"></i>
                  </button>
                </td>
              </tr>
              <?php $count++; ?>
            <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6">No products found</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete <strong id="productName"></strong>?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Yes, Delete</a>
      </div>
    </div>
  </div>
</div>

<!-- Script to pass product data into modal -->
<script>
  const deleteModal = document.getElementById('deleteModal');
  deleteModal.addEventListener('show.bs.modal', function (event) {
    let button = event.relatedTarget;
    let productId = button.getAttribute('data-id');
    let productName = button.getAttribute('data-name');

    // Update modal content
    document.getElementById('productName').textContent = productName;

    // Set delete link dynamically
    document.getElementById('confirmDeleteBtn').href = "<?= site_url('delete_product/delete/'); ?>" + productId;
  });
</script>


        </div>
        </div> 
      </div> 
    </div> 
  </div>
</section>

       