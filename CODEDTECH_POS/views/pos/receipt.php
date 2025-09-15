<?php
// Receipt view
$title = 'Receipt - CODEDTECH POS';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header bg-light text-center">
                    <h4 class="mb-0"><?php echo htmlspecialchars($settings['company_name'] ?? 'CODEDTECH POS'); ?></h4>
                    <small class="text-muted">Sales Receipt</small>
                </div>
                <div class="card-body">
                    <!-- Receipt Header -->
                    <div class="text-center mb-4">
                        <h5>INVOICE: <?php echo htmlspecialchars($sale['invoice_number']); ?></h5>
                        <p class="text-muted">Date: <?php echo date('M j, Y g:i A', strtotime($sale['created_at'])); ?>
                        </p>
                    </div>

                    <!-- Customer Information -->
                    <?php if (!empty($sale['customer_name'])): ?>
                        <div class="mb-3">
                            <h6>Customer:</h6>
                            <p class="mb-1"><?php echo htmlspecialchars($sale['customer_name']); ?></p>
                            <?php if (!empty($sale['customer_phone'])): ?>
                                <p class="mb-1">Phone: <?php echo htmlspecialchars($sale['customer_phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($sale['customer_email'])): ?>
                                <p class="mb-1">Email: <?php echo htmlspecialchars($sale['customer_email']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Sale Items -->
                    <div class="table-responsive mb-3">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saleItems as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td><?php echo formatCurrency($item['price']); ?></td>
                                        <td><?php echo formatCurrency($item['subtotal']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals -->
                    <div class="border-top pt-3">
                        <div class="row mb-1">
                            <div class="col-6">Subtotal:</div>
                            <div class="col-6 text-end"><?php echo formatCurrency($sale['subtotal']); ?></div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-6">Tax:</div>
                            <div class="col-6 text-end"><?php echo formatCurrency($sale['tax']); ?></div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-6">Discount:</div>
                            <div class="col-6 text-end"><?php echo formatCurrency($sale['discount']); ?></div>
                        </div>
                        <div class="row mb-3 fw-bold">
                            <div class="col-6">Total:</div>
                            <div class="col-6 text-end"><?php echo formatCurrency($sale['total_amount']); ?></div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="border-top pt-3">
                        <div class="row mb-1">
                            <div class="col-6">Payment Method:</div>
                            <div class="col-6 text-end text-capitalize">
                                <?php echo htmlspecialchars($sale['payment_method']); ?>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-6">Amount Paid:</div>
                            <div class="col-6 text-end"><?php echo formatCurrency($sale['amount_paid']); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">Change:</div>
                            <div class="col-6 text-end"><?php echo formatCurrency($sale['change_amount']); ?></div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <?php if (!empty($sale['note'])): ?>
                        <div class="border-top pt-3">
                            <h6>Notes:</h6>
                            <p class="text-muted"><?php echo htmlspecialchars($sale['note']); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Footer -->
                    <div class="border-top pt-3 text-center">
                        <p class="text-muted small mb-1">Thank you for your business!</p>
                        <p class="text-muted small">Processed by: <?php echo htmlspecialchars($sale['user_name']); ?>
                        </p>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <div class="btn-group">
                        <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
                        <a href="/CODEDTECH_POS/pos" class="btn btn-success">New Sale</a>
                        <a href="/CODEDTECH_POS/sales" class="btn btn-secondary">View All Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {

        .card-footer,
        .navbar,
        .breadcrumb {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>