<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt</title>
    <style>
        @media print{
            body{
                width: 80mm; /* or 58mm */
                margin: 0; 
            }
        }
    </style>
</head>
<body onload="window.print();">
    <h3>Shop Name</h3>
    <h1>Receipt #<?= $order['id'] ?></h1>
    <p>Date: <?= $order['created_at'] ?></p>
    <p>Customer: <?= $order['customer_name'] ?></p>

    <table border="1" width="100%">
    <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
    <?php foreach ($items as $row): ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['qty'] ?></td>
        <td><?= $row['price'] ?></td>
        <td><?= $row['line_total'] ?></td>
    </tr>
    <?php endforeach ?>
    <tr><td colspan="3">Subtotal</td><td><?= $order['subtotal'] ?></td></tr>
    <tr><td colspan="3">Tax</td><td><?= $order['tax'] ?></td></tr>
    <tr><td colspan="3">Total</td><td><?= $order['total'] ?></td></tr>
    </table>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

</body>
</html>
