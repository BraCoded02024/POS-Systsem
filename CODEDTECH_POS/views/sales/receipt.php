<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo safeHtml($sale['invoice_number']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Courier New', monospace;
            background-color: #f8f9fa;
            font-size: 12px;
        }

        .receipt-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .receipt-header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .receipt-total {
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
        }

        .receipt-footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 15px;
            font-size: 10px;
        }

        @media print {
            body {
                background: white;
            }

            .receipt-container {
                box-shadow: none;
                max-width: none;
                margin: 0;
                padding: 10px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid py-4">
        <div class="receipt-container">
            <!-- Print Button -->
            <div class="text-center mb-3 no-print">
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="bi bi-printer"></i> Print Receipt
                </button>
            </div>

            <!-- Receipt Header -->
            <div class="receipt-header">
                <h4><?php echo safeHtml($settings['company_name'] ?? 'CODEDTECH POS'); ?></h4>
                <?php if (!empty($settings['company_address'])): ?>
                    <div><?php echo nl2br(safeHtml($settings['company_address'])); ?></div>
                <?php endif; ?>
                <?php if (!empty($settings['company_phone'])): ?>
                    <div>Phone: <?php echo safeHtml($settings['company_phone']); ?></div>
                <?php endif; ?>
                <div>Receipt #<?php echo safeHtml($sale['invoice_number']); ?></div>
                <div><?php echo formatDate($sale['created_at'], 'M d, Y H:i'); ?></div>
            </div>

            <!-- Customer Info -->
            <?php if (!empty($sale['customer_name'])): ?>
                <div class="mb-3">
                    <div><strong>Customer:</strong> <?php echo safeHtml($sale['customer_name']); ?></div>
                    <?php if (!empty($sale['customer_phone'])): ?>
                        <div><strong>Phone:</strong> <?php echo safeHtml($sale['customer_phone']); ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Items -->
            <div class="mb-3">
                <?php foreach ($saleItems as $item): ?>
                    <div class="receipt-item">
                        <span><?php echo safeHtml($item['product_name']); ?>
                            x<?php echo safeHtml($item['quantity']); ?></span>
                        <span><?php echo safeFormatCurrency($item['subtotal']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Totals -->
            <div class="receipt-total">
                <div class="receipt-item">
                    <span>Subtotal:</span>
                    <span><?php echo safeFormatCurrency($sale['subtotal']); ?></span>
                </div>

                <?php if ($sale['discount_amount'] > 0): ?>
                    <div class="receipt-item">
                        <span>Discount (<?php echo $sale['discount_percentage']; ?>%):</span>
                        <span>-<?php echo safeFormatCurrency($sale['discount_amount']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($sale['tax_amount'] > 0): ?>
                    <div class="receipt-item">
                        <span>Tax (<?php echo $sale['tax_percentage']; ?>%):</span>
                        <span><?php echo safeFormatCurrency($sale['tax_amount']); ?></span>
                    </div>
                <?php endif; ?>

                <div class="receipt-item">
                    <span>TOTAL:</span>
                    <span><?php echo safeFormatCurrency($sale['total_amount']); ?></span>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="mt-3">
                <div><strong>Payment:</strong> <?php echo ucfirst(safeHtml($sale['payment_method'])); ?></div>
                <div><strong>Status:</strong>
                    <span
                        class="badge bg-<?php echo $sale['payment_status'] === 'paid' ? 'success' : 'warning'; ?> badge-sm">
                        <?php echo ucfirst(safeHtml($sale['payment_status'])); ?>
                    </span>
                </div>
                <div><strong>Cashier:</strong> <?php echo safeHtml($sale['user_name']); ?></div>
            </div>

            <!-- Notes -->
            <?php if (!empty($sale['notes'])): ?>
                <div class="mt-3">
                    <div><strong>Notes:</strong></div>
                    <div><?php echo nl2br(safeHtml($sale['notes'])); ?></div>
                </div>
            <?php endif; ?>

            <!-- Footer -->
            <div class="receipt-footer">
                <div><?php echo safeHtml($settings['receipt_footer'] ?? 'Thank you for your purchase!'); ?></div>
                <div>Generated: <?php echo date('Y-m-d H:i:s'); ?></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>