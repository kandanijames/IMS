<div class="container py-4">
    <h3>Invoice <?= htmlspecialchars($invoice['invoice_no'] ?? '') ?></h3>
    <p>Customer: <?= htmlspecialchars($invoice['customer_name'] ?? '') ?></p>
    <p>Status: 
        <span class="badge bg-<?= ($invoice['status'] ?? '')=='paid'?'success':'warning' ?>">
            <?= ucfirst($invoice['status'] ?? 'Unpaid') ?>
        </span>
    </p>
    <p>Total: <?= number_format($invoice['total'] ?? 0,2) ?> | 
       Paid: <?= number_format($invoice['paid'] ?? 0,2) ?> | 
       Change: <?= number_format($invoice['change'] ?? 0,2) ?>
    </p>

    <h5>Items</h5>
    <table class="table table-bordered">
        <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
        <tbody>
            <?php foreach($invoice['items'] ?? [] as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it['product_name'] ?? '') ?></td>
                <td><?= $it['qty'] ?? 0 ?></td>
                <td><?= number_format($it['price'] ?? 0,2) ?></td>
                <td><?= number_format($it['line_total'] ?? 0,2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h5>Payments</h5>
    <table class="table table-bordered">
        <thead><tr><th>Amount</th><th>Method</th><th>Date</th></tr></thead>
        <tbody>
            <?php if(!empty($invoice['payments'])): ?>
                <?php foreach($invoice['payments'] as $p): ?>
                    <tr>
                        <td><?= number_format($p['amount'] ?? 0,2) ?></td>
                        <td><?= htmlspecialchars($p['method'] ?? '') ?></td>
                        <td><?= $p['paid_at'] ?? '' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" class="text-center">No payments yet</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="<?= site_url('invoice/clear/'.($invoice['id'] ?? 0)) ?>" class="btn btn-success">Record Payment</a>
    <a href="<?= site_url('invoice/print/'.($invoice['id'] ?? 0)) ?>" target="_blank" class="btn btn-secondary">Print</a>
    <a href="<?= site_url('invoice/send_email/'.($invoice['id'] ?? 0)) ?>" class="btn btn-primary">Send Email</a>
    <a href="<?= site_url('invoice') ?>" class="btn btn-dark">Back</a>
</div>
