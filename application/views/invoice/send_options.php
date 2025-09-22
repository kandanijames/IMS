<div class="container py-4">
    <h3>Invoice Created Successfully</h3>
    <p>Invoice No: <strong><?= htmlspecialchars($invoice_no) ?></strong></p>

    <a href="<?= site_url('invoice/view/'.$invoice_no) ?>" class="btn btn-primary">View Invoice</a>
    <a href="<?= site_url('invoice/print/'.$invoice_no) ?>" target="_blank" class="btn btn-secondary">Print Invoice</a>
    <a href="<?= site_url('invoice/send_email/'.$invoice_no) ?>" class="btn btn-success">Send Email</a>
    <a href="<?= site_url('invoice') ?>" class="btn btn-dark">Back to List</a>
</div>
