             <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Pending Invoices</h1>
                    
                    <?php if($this->session->flashdata('success')):?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success');?>
                            </div>
                    <?php endif; ?>
                    <?php if(validation_errors()): ?>
                        <div class="alert alert-danger"><?= validation_errors() ?></div>
                    <?php endif; ?>
                </div>
<section class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">


    <form method="get" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search invoice/customer" value="<?= htmlspecialchars($search ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Search</button>
            <a href="<?= site_url('invoice') ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <a href="<?= site_url('invoice/create') ?>" class="btn btn-success mb-2">Create New Invoice</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Change</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($invoices)): ?>
                    <?php foreach($invoices as $inv): ?>
                        <tr>
                            <td><?= htmlspecialchars($inv['invoice_no']) ?></td>
                            <td><?= htmlspecialchars($inv['customer_name'] ?? 'N/A') ?></td>
                            <td><?= number_format($inv['total'],2) ?></td>
                            <td><?= number_format($inv['paid'],2) ?></td>
                            <td><?= number_format($inv['change'],2) ?></td>
                            <td>
                                <span class="badge bg-<?= $inv['status']=='paid'?'success':'warning' ?>"><?= ucfirst($inv['status']) ?></span>
                            </td>
                            <td><?= $inv['due_date'] ?? 'N/A' ?></td>
                            <td>
                                <a href="<?= site_url('invoice/view/'.$inv['id']) ?>" class="btn btn-sm btn-primary">View</a>
                                <a href="<?= site_url('invoice/clear/'.$inv['id']) ?>" class="btn btn-sm btn-success">Record Payment</a>
                                <a href="<?= site_url('invoice/print/'.$inv['id']) ?>" target="_blank" class="btn btn-sm btn-secondary">Print</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No pending invoices found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?= $pagination ?? '' ?>
</div>
</div>
</section>