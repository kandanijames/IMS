             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add Product</h1>
                    
                    <?php if($this->session->flashdata('success')):?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success');?>
                            </div>
                    <?php endif; ?>
                    <?php if(validation_errors()): ?>
                        <div class="alert alert-danger"><?= validation_errors() ?></div>
                    <?php endif; ?>
                </div>

                <div class="mt-5">
<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">

<form method="post" action="<?= site_url('add_product/add') ?>">
    <div class="form-group">
        <label>Barcode / Product Code</label>
        <input type="text" name="code" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" step="0.01" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Stock Quantity</label>
        <input type="number" name="stock" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Save Product</button>
</form>

</div>
</div>
</section>