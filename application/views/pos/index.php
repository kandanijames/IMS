             <script
                    src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
             </script>

             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Sale Products</h1>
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
                            <script>
                                Swal.fire(
                                     { icon: 'success',
                                       title: 'Success',
                                       text:  "<?= $this->session->flashdata('success');?> ",
                                   }
                                    );
                                
                            </script>
                            
                        <?php endif; ?> 

                        <?php if($this->session->flashdata('error')):?>
                            <script>
                                Swal.fire(
                                     { icon: 'error',
                                       title: 'Ooops...',
                                       text:  "<?= $this->session->flashdata('error') ?>",
                                   }
                                    );
                                
                            </script>
                            
                        <?php endif; ?> 




                    </div>
                </div>
                    
                
                <div class="mt-5">    

                    <form method="post" action="<?= site_url('cart/add') ?>">
                        <input type="text" name="product_code" placeholder="Scan or enter product code">
                        <button>Add</button>
                    </form>

                    <hr>
                    <h2>Products</h2>
                    <?php foreach ($cart as $p): ?>
                    <form method="post" action="<?= site_url('cart/add') ?>">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <?= $p['name'] ?> - $<?= number_format($p['price'],2) ?>
                        <button type="submit">Add</button>
                    </form>
                    <?php endforeach ?>

                    <hr>
                    <h2>Cart</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-primary">
                                <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
                            </thead>
                                <?php foreach ($cart as $row): ?>
                                <tr>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['qty'] ?></td>
                                    <td>$<?= $row['price'] ?></td>
                                    <td>$<?= $row['subtotal'] ?></td>
                                </tr>
                                <?php endforeach ?>
                                <tr><td colspan="3">Subtotal</td><td>$<?= number_format($subtotal ?? 0,2) ?></td></tr>
                        </table>
                    </div>

                    <form method="post" action="<?= site_url('checkout/process') ?>">
                        <label>Amount Received <input type="number" step="0.01" name="amount_received" required></label>
                        <button type="submit">Checkout</button>
                    </form>
                </div>
