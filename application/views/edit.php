             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add new product</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <!--<div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
                            <span data-feather="calendar"></span>
                            This week
                        </button> -->
                        <?php if($this->session->flashdata('success')):?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success');?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
 <section class="my-1 w-100" style="background-color: #dcdcdc;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">  
            <form action="<?= site_url('modify_products/update'.$products['productid'])?>" method="post">
                    <div data-mdb-input-init class="form-outline mb-4">
                          <label class="form-label" for="productCode">Product Code</label>
                          <input type="text" name="productcode" id="productCode" value="<?php echo $products['code']; ?>"class="form-control form-control-lg" placeholder="Scan or enter barcode" required/>
                    </div>

                    <div data-mdb-input-init class="form-outline mb-4">
                          <label class="form-label" for="productName">Product Name</label>
                          <input type="text" name="productname" id="productName" value="<?php echo $products['productname']; ?>"class="form-control form-control-lg" placeholder="Enter Product Name" required/>
                    </div>

                    <div data-mdb-input-init class="form-outline mb-4">
                          <label class="form-label" for="productPrice">Product Price (MWK)</label>
                          <input type="number" name="productprice" id="productPrice" value="<?php echo $product['productprice']; ?>"class="form-control form-control-lg" placeholder="Enter Product Price" required/>
                    </div>

                    <div data-mdb-input-init class="form-outline mb-4">
                          <label class="form-label" for="productQuantity">Product Quantity</label>
                          <input type="number" name="productquantity" id="productQuantity"  value="<?php echo $product['productquantity']; ?>"class="form-control form-control-lg" placeholder="Enter Product Quantity" required/>
                    </div>



                    <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg btn-block" type="submit">Update Product</button>
              </form>
            <hr class="my-4">

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

       