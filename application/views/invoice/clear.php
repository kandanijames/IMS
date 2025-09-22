<div class="container py-4">
    <h3>Record Payment for Invoice <?= htmlspecialchars($invoice['invoice_no']) ?></h3>

    <form method="post" action="<?= site_url('invoice/clear/'.$invoice['id']) ?>">
        <div class="mb-3">
            <label>Total Due</label>
            <input type="text" class="form-control" value="<?= number_format($invoice['total']-$invoice['paid'],2) ?>" readonly>
        </div>

        <div class="mb-3">
            <label>Amount Paid</label>
            <input type="number" name="amount" class="form-control" step="0.01" required>
        </div>

        <div class="mb-3">
            <label>Payment Method</label>
            <select name="method" class="form-control">
                <option value="cash">Cash</option>
                <option value="mpesa">MPESA</option>
                <option value="bank">Bank</option>
            </select>
        </div>

        <button class="btn btn-success">Submit Payment</button>
        <a href="<?= site_url('invoice/view/'.$invoice['id']) ?>" class="btn btn-secondary">Back</a>
    </form>
</div>
