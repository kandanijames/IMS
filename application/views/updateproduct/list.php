             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Modify product details</h1>
                    
                    <?php if($this->session->flashdata('success')):?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success');?>
                            </div>
                    <?php endif; ?>
                </div>
<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      
      <div class="table-responsive mt-3">
        <table class="table table-bordered table-hover">
          <thead class="table-primary">
            <tr>
              <th>No</th>
              <th>Code</th>
              <th>Name</th>
              <th>Stock</th>
              <th>Price</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($products)): ?>
              <?php $count=1; foreach($products as $product): ?>
                <tr>
                  <td><?= $count++; ?></td>
                  <td><?= $product->code; ?></td>
                  <td><?= $product->name; ?></td>
                  <td><?= $product->stock; ?></td>
                  <td>MWK <?= $product->price; ?></td>
                  <td>
                    <a href="<?= site_url('updateproduct/edit/'.$product->id); ?>" class="btn btn-sm btn-warning">
                      Edit
                    </a>
                  </td>
                </tr>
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
  </div>
</section>
