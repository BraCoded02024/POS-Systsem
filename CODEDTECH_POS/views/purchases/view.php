<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Purchase Details</h1>
        <a href="/CODEDTECH_POS/purchases" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Purchases
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Purchase Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Reference Number:</strong> <?php echo safeHtml($purchase['reference_number']); ?></p>
                    <p><strong>Supplier:</strong> <?php echo safeHtml($purchase['supplier_name'] ?? 'N/A'); ?></p>
                    <p><strong>User:</strong> <?php echo safeHtml($purchase['user_name']); ?></p>
                    <p><strong>Date:</strong> <?php echo formatDate($purchase['created_at']); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Payment Status:</strong>
                        <span
                            class="badge bg-<?php echo $purchase['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst(safeHtml($purchase['payment_status'])); ?>
                        </span>
                    </p>
                    <p><strong>Total Amount:</strong> <?php echo safeFormatCurrency($purchase['total_amount']); ?></p>
                </div>
            </div>

            <?php if (!empty($purchase['notes'])): ?>
                <div class="mt-3">
                    <strong>Notes:</strong>
                    <p><?php echo nl2br(safeHtml($purchase['notes'])); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Purchase Items -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Purchase Items</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($purchaseItems as $item): ?>
                            <tr>
                                <td><?php echo safeHtml($item['product_name']); ?></td>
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