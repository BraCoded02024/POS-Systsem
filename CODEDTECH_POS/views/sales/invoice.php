<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?php echo safeHtml($sale['invoice_number']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            background: #007bff;
            color: white;
            padding: 20px;
        }

        .company-info {
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .invoice-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .table th {
            background: #007bff;
            color: white;
            border: none;
        }

        .total-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }

        @media print {
            body {
                background: white;
            }

            .invoice-container {
                box-shadow: none;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid py-4">
        <div class="invoice-container">
            <!-- Print Button -->
            <div class="text-end mb-3 no-print">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print Invoice
                </button>
            </div>

            <!-- Invoice Header -->
            <div class="invoice-header text-center">
                <h1>INVOICE</h1>
                <h4><?php echo safeHtml($sale['invoice_number']); ?></h4>
            </div>

            <!-- Company and Customer Info -->
            <div class="row p-4">
                <div class="col-md-6">
                    <div class="company-info">
                        <h5><?php echo safeHtml($settings['company_name'] ?? 'CODEDTECH POS'); ?></h5>
                        <?php if (!empty($settings['company_address'])): ?>
                            <p><?php echo nl2br(safeHtml($settings['company_address'])); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['company_phone'])): ?>
                            <p><strong>Phone:</strong> <?php echo safeHtml($settings['company_phone']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['company_email'])): ?>
                            <p><strong>Email:</strong> <?php echo safeHtml($settings['company_email']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="invoice-details">
                        <h6>Invoice Details</h6>
                        <p><strong>Invoice Number:</strong> <?php echo safeHtml($sale['invoice_number']); ?></p>
                        <p><strong>Date:</strong> <?php echo formatDate($sale['created_at']); ?></p>
                        <p><strong>Payment Method:</strong> <?php echo ucfirst(safeHtml($sale['payment_method'])); ?>
                        </p>
                        <p><strong>Payment Status:</strong>
                            <span
                                class="badge bg-<?php echo $sale['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst(safeHtml($sale['payment_status'])); ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <?php if (!empty($sale['customer_name'])): ?>
                <div class="row px-4 mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Bill To:</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong><?php echo safeHtml($sale['customer_name']); ?></strong></p>
                                        <?php if (!empty($sale['customer_address'])): ?>
                                            <p><?php echo nl2br(safeHtml($sale['customer_address'])); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php if (!empty($sale['customer_phone'])): ?>
                                            <p><strong>Phone:</strong> <?php echo safeHtml($sale['customer_phone']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($sale['customer_email'])): ?>
                                            <p><strong>Email:</strong> <?php echo safeHtml($sale['customer_email']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Items Table -->
            <div class="px-4 mb-4">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Barcode</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1; ?>
                            <?php foreach ($saleItems as $item): ?>
                                <tr>
                                    <td><?php echo $counter++; ?></td>
                                    <td><?php echo safeHtml($item['product_name']); ?></td>
                                    <td><?php echo safeHtml($item['barcode'] ?? 'N/A'); ?></td>
                                    <td class="text-center"><?php echo safeHtml($item['quantity']); ?></td>
                                    <td class="text-end"><?php echo safeFormatCurrency($item['unit_price']); ?></td>
                                    <td class="text-end"><?php echo safeFormatCurrency($item['subtotal']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Totals -->
            <div class="px-4 mb-4">
                <div class="total-section">
                    <div class="row">
                        <div class="col-md-8">
                            <p><strong>Cashier:</strong> <?php echo safeHtml($sale['user_name']); ?></p>
                            <?php if (!empty($sale['notes'])): ?>
                                <p><strong>Notes:</strong> <?php echo nl2br(safeHtml($sale['notes'])); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <div class="text-end">
                                <p><strong>Subtotal:</strong> <?php echo safeFormatCurrency($sale['subtotal']); ?></p>

                                <?php if ($sale['discount_amount'] > 0): ?>
                                    <p><strong>Discount (<?php echo $sale['discount_percentage']; ?>%):</strong>
                                        -<?php echo safeFormatCurrency($sale['discount_amount']); ?></p>
                                <?php endif; ?>

                                <?php if ($sale['tax_amount'] > 0): ?>
                                    <p><strong>Tax (<?php echo $sale['tax_percentage']; ?>%):</strong>
                                        <?php echo safeFormatCurrency($sale['tax_amount']); ?></p>
                                <?php endif; ?>

                                <hr>
                                <h4><strong>Total: <?php echo safeFormatCurrency($sale['total_amount']); ?></strong>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center p-4 border-top">
                <p class="mb-0"><?php echo safeHtml($settings['invoice_footer'] ?? 'Thank you for your business!'); ?>
                </p>
                <small class="text-muted">Generated on <?php echo date('Y-m-d H:i:s'); ?></small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>