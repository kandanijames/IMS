<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice <?= isset($invoice['invoice_no']) ? htmlspecialchars($invoice['invoice_no']) : '' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }

        .invoice-header {
            border: 2px solid #000;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .invoice-header img {
            max-height: 80px;
        }

        .invoice-header h2 {
            margin: 0;
        }

        .company-contact {
            font-size: 0.9rem;
        }

        .customer-details, .invoice-details {
            margin-bottom: 20px;
        }

        .customer-details p, .invoice-details p {
            margin: 0;
        }

        .table thead th {
            background-color: #f2f2f2;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .totals {
            font-weight: bold;
            background-color: #e9ecef;
        }

        .thank-you {
            margin-top: 20px;
            font-style: italic;
        }

        .footer {
            margin-top: 40px;
            font-size: 0.85rem;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        .no-print { display: block; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="container py-4">

    <!-- Print Button -->
    <div class="no-print mb-3">
        <button class="btn btn-primary" onclick="window.print()">Print Invoice</button>
    </div>

    <!-- Invoice Header -->
    <div class="invoice-header">
        <div>
            <h2><?= isset($company_name) ? htmlspecialchars($company_name) : 'Your Company Name' ?></h2>
            <div class="company-contact">
                <?= isset($company_address) ? htmlspecialchars($company_address) : 'Company Address' ?><br>
                <?= isset($company_email) ? htmlspecialchars($company_email) : 'email@example.com' ?> | 
                <?= isset($company_phone) ? htmlspecialchars($company_phone) : '+000000000' ?>
            </div>
        </div>
        <?php if(isset($company_logo) && !empty($company_logo)): ?>
            <img src="<?= htmlspecialchars($company_logo) ?>" alt="Logo">
        <?php endif; ?>
    </div>

    <!-- Invoice Info -->
    <div class="invoice-details">
        <p><strong>Invoice #: </strong><?= isset($invoice['invoice_no']) ? htmlspecialchars($invoice['invoice_no']) : '' ?></p>
        <p><strong>Status: </strong><?= isset($invoice['status']) ? ucfirst($invoice['status']) : '' ?></p>
        <p><strong>Due Date: </strong><?= isset($invoice['due_date']) ? htmlspecialchars($invoice['due_date']) : 'N/A' ?> (Invoice valid for one month)</p>
    </div>

    <!-- Customer Details -->
    <div class="customer-details">
        <p><strong>Customer:</strong> <?= isset($invoice['customer_name']) ? htmlspecialchars($invoice['customer_name']) : '' ?></p>
        <?php if(isset($invoice['customer_phone'])): ?><p><strong>Phone:</strong> <?= htmlspecialchars($invoice['customer_phone']) ?></p><?php endif; ?>
        <?php if(isset($invoice['customer_email'])): ?><p><strong>Email:</strong> <?= htmlspecialchars($invoice['customer_email']) ?></p><?php endif; ?>
        <?php if(isset($invoice['customer_address'])): ?><p><strong>Address:</strong> <?= htmlspecialchars($invoice['customer_address']) ?></p><?php endif; ?>
    </div>

    <!-- Items Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            if(!empty($invoice['items']) && is_array($invoice['items'])): 
                foreach($invoice['items'] as $it):
                    $line_total = isset($it['line_total']) ? floatval($it['line_total']) : 0;
                    $grand_total += $line_total;
            ?>
            <tr>
                <td><?= isset($it['product_name']) ? htmlspecialchars($it['product_name']) : '' ?></td>
                <td class="text-end"><?= isset($it['qty']) ? intval($it['qty']) : 0 ?></td>
                <td class="text-end"><?= isset($it['price']) ? number_format($it['price'],2) : '0.00' ?></td>
                <td class="text-end"><?= number_format($line_total,2) ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="4" class="text-center">No items found</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="totals">
                <td colspan="3" class="text-end">Grand Total</td>
                <td class="text-end"><?= number_format($grand_total,2) ?></td>
            </tr>
            <tr class="totals">
                <td colspan="3" class="text-end">Paid</td>
                <td class="text-end"><?= isset($invoice['paid']) ? number_format($invoice['paid'],2) : '0.00' ?></td>
            </tr>
            <tr class="totals">
                <td colspan="3" class="text-end">Change</td>
                <td class="text-end"><?= isset($invoice['change']) ? number_format($invoice['change'],2) : '0.00' ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Thank You Message -->
    <p class="thank-you">Thank you for doing business with us!</p>

    <!-- Footer / Terms -->
    <div class="footer">
        <p><strong>Terms & Conditions:</strong> Payment is due within one month from the invoice date. Please contact us for any queries regarding this invoice.</p>
        <p>Contact us: <?= isset($company_email) ? htmlspecialchars($company_email) : 'email@example.com' ?> | <?= isset($company_phone) ? htmlspecialchars($company_phone) : '+000000000' ?></p>
    </div>

</body>
</html>
