<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Sale Details</h1>
        <div>
            <a href="/CODEDTECH_POS/sales" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Back to Sales
            </a>
            <a href="/CODEDTECH_POS/sales/invoice/<?php echo $sale['id']; ?>" class="btn btn-primary me-2"
                target="_blank">
                <i class="bi bi-file-earmark-text"></i> Invoice
            </a>
            <a href="/CODEDTECH_POS/sales/receipt/<?php echo $sale['id']; ?>" class="btn btn-success" target="_blank">
                <i class="bi bi-receipt"></i> Receipt
            </a>
        </div>
    </div>

    <!-- Sale Information -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sale Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Invoice Number:</strong> <?php echo safeHtml($sale['invoice_number']); ?></p>
                            <p><strong>Customer:</strong>
                                <?php echo safeHtml($sale['customer_name'] ?? 'Walk-in Customer'); ?></p>
                            <p><strong>Cashier:</strong> <?php echo safeHtml($sale['user_name']); ?></p>
                            <p><strong>Date:</strong> <?php echo formatDate($sale['created_at']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong>
                                <?php echo ucfirst(safeHtml($sale['payment_method'])); ?></p>
                            <p><strong>Payment Status:</strong>
                                <span
                                    class="badge bg-<?php echo $sale['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst(safeHtml($sale['payment_status'])); ?>
                                </span>
                            </p>
                            <p><strong>Status:</strong> <?php echo ucfirst(safeHtml($sale['status'] ?? 'completed')); ?>
                            </p>
                        </div>
                    </div>

                    <?php if (!empty($sale['notes'])): ?>
                        <div class="mt-3">
                            <strong>Notes:</strong>
                            <p><?php echo nl2br(safeHtml($sale['notes'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sale Items -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Barcode</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saleItems as $item): ?>
                                    <tr>
                                        <td><?php echo safeHtml($item['product_name']); ?></td>
                                        <td><?php echo safeHtml($item['barcode'] ?? 'N/A'); ?></td>
                                        <td><?php echo safeHtml($item['quantity']); ?></td>
                                        <td><?php echo safeFormatCurrency($item['unit_price']); ?></td>
                                        <td><?php echo safeFormatCurrency($item['subtotal']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Totals -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span><?php echo safeFormatCurrency($sale['subtotal']); ?></span>
                    </div>

                    <?php if ($sale['discount_amount'] > 0): ?>
                        <div class="d-flex justify-content-between text-success">
                            <span>Discount (<?php echo $sale['discount_percentage']; ?>%):</span>
                            <span>-<?php echo safeFormatCurrency($sale['discount_amount']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($sale['tax_amount'] > 0): ?>
                        <div class="d-flex justify-content-between">
                            <span>Tax (<?php echo $sale['tax_percentage']; ?>%):</span>
                            <span><?php echo safeFormatCurrency($sale['tax_amount']); ?></span>
                        </div>
                    <?php endif; ?>

                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total:</span>
                        <span><?php echo safeFormatCurrency($sale['total_amount']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <?php if (!empty($sale['customer_name'])): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Customer Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?php echo safeHtml($sale['customer_name']); ?></p>
                        <p><strong>Phone:</strong> <?php echo safeHtml($sale['customer_phone'] ?? 'N/A'); ?></p>
                        <p><strong>Email:</strong> <?php echo safeHtml($sale['customer_email'] ?? 'N/A'); ?></p>
                        <?php if (!empty($sale['customer_address'])): ?>
                            <p><strong>Address:</strong> <?php echo nl2br(safeHtml($sale['customer_address'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>