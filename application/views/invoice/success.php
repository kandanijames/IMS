<!DOCTYPE html>
<html>
<head>
    <title>Invoice Created</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
</head>
<body class="container mt-5">

    <div class="alert alert-success">
        ✅ Invoice created successfully!
    </div>

    <a href="<?= site_url('invoice') ?>" class="btn btn-primary">Back to Invoices</a>
    <a href="<?= site_url('invoice/view/'.$sale_id) ?>" class="btn btn-success">View Invoice</a>

</body>
</html>
