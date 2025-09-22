             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Product Stock List</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                          <?php if($this->session->flashdata('success')): ?>
                              <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                          <?php elseif($this->session->flashdata('error')): ?>
                              <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                          <?php endif; ?>
                    </div>
                </div>
<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">


  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="table-primary">
        <tr>
          <th>No</th>
          <th>Code</th>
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
                <td>MWK <?= number_format($product->price, 2); ?></td>
                <td>
                  <a href="<?= site_url('updatestock/edit/'.$product->id); ?>" 
                     class="btn btn-sm btn-warning">
                     Update Stock
                  </a>
                </td>
              </tr>
              <?php $count++; ?>
            <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center">No Product Found</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</div>
</section>
