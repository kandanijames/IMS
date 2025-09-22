             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Customer List</h1>
                    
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
<a href="<?= site_url('customer/create') ?>" class="btn btn-primary mb-3">+ Add Customer</a>

<table class="table table-bordered table-striped">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if(!empty($customers)): ?>
<?php foreach($customers as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td><?= $c['name'] ?></td>
<td><?= $c['phone'] ?></td>
<td><?= $c['email'] ?></td>
<td><?= $c['address'] ?></td>
<td>
<a href="<?= site_url('customer/edit/'.$c['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="<?= site_url('customer/delete/'.$c['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="6" class="text-center">No customers found</td></tr>
<?php endif; ?>
</tbody>
</table>

</div>
</div>
</section>
