             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Edit product</h1>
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

                <div class="mt-5">
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-primary">
            <tr>
              <td>No</td>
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
                <?php foreach ($products as $product):?>
                  <tr>
                      <td><?php echo  $count; ?></td>
                      <td><?php echo $product->code;?></td>
                      <td><?php echo $product->name;?></td>
                      <td><?php echo $product->stock;?></td>
                      <td>MWK <?php echo $product->price;?></td>
                      <td><a href="<?php echo site_url('modify_product/edit/'.$product->code) ?> " class=" btn"><i data-feather="edit"></i></a></td>
                  </tr>
                <?php $count++; ?>
              <?php endforeach; ?>
            <?php else: ?>
                  <tr>
                    <td colspan="7">No Product Found</td>
                  </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
            <hr class="my-4">

      <!--  </div>
        </div> -->
      </div> 
    </div> 
  </div>
</section>

       