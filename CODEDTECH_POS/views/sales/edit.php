<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Sale</h1>
        <div>
            <a href="/CODEDTECH_POS/sales/view/<?php echo $sale['id']; ?>" class="btn btn-info me-2">
                <i class="bi bi-eye"></i> View Sale
            </a>
            <a href="/CODEDTECH_POS/sales" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Sales
            </a>
        </div>
    </div>

    <form method="POST">
        <div class="row">
            <!-- Sale Information -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sale Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Invoice Number</label>
                            <input type="text" class="form-control" value="<?php echo safeHtml($sale['invoice_number']); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer</label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="">Walk-in Customer</option>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?php echo $customer['id']; ?>"
                                        <?php echo (isset($form_data['customer_id']) && $form_data['customer_id'] == $customer['id']) || ($sale['customer_id'] == $customer['id']) ? 'selected' : ''; ?>>
                                        <?php echo safeHtml($customer['name']); ?> (<?php echo safeHtml($customer['phone']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cashier</label>
                            <input type="text" class="form-control" value="<?php echo safeHtml($sale['user_name']); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="text" class="form-control" value="<?php echo formatDate($sale['created_at']); ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="cash" <?php echo ((isset($form_data['payment_method']) && $form_data['payment_method'] === 'cash') || $sale['payment_method'] === 'cash') ? 'selected' : ''; ?>>Cash</option>
                                <option value="card" <?php echo ((isset($form_data['payment_method']) && $form_data['payment_method'] === 'card') || $sale['payment_method'] === 'card') ? 'selected' : ''; ?>>Card</option>
                                <option value="bank_transfer" <?php echo ((isset($form_data['payment_method']) && $form_data['payment_method'] === 'bank_transfer') || $sale['payment_method'] === 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                                <option value="other" <?php echo ((isset($form_data['payment_method']) && $form_data['payment_method'] === 'other') || $sale['payment_method'] === 'other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Payment Status</label>
                            <select name="payment_status" id="payment_status" class="form-select" required>
                                <option value="paid" <?php echo ((isset($form_data['payment_status']) && $form_data['payment_status'] === 'paid') || $sale['payment_status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="partial" <?php echo ((isset($form_data['payment_status']) && $form_data['payment_status'] === 'partial') || $sale['payment_status'] === 'partial') ? 'selected' : ''; ?>>Partial</option>
                                <option value="pending" <?php echo ((isset($form_data['payment_status']) && $form_data['payment_status'] === 'pending') || $sale['payment_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Notes</label>
                            <textarea name="note" id="note" class="form-control" rows="3"><?php echo safeHtml((isset($form_data['note']) ? $form_data['note'] : $sale['notes']) ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sale Items (Read-only) -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Sale Items</h5>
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
                            <?php foreach ($saleItems as $item): ?>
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

                <!-- Order Summary -->
                <div class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Subtotal:</strong> <?php echo safeFormatCurrency($sale['subtotal']); ?></p>
                            <?php if ($sale['discount_amount'] > 0): ?>
                                <p><strong>Discount (<?php echo $sale['discount_percentage']; ?>%):</strong> -<?php echo safeFormatCurrency($sale['discount_amount']); ?></p>
                            <?php endif; ?>
                            <?php if ($sale['tax_amount'] > 0): ?>
                                <p><strong>Tax (<?php echo $sale['tax_percentage']; ?>%):</strong> <?php echo safeFormatCurrency($sale['tax_amount']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 text-end">
                            <h4><strong>Total: <?php echo safeFormatCurrency($sale['total_amount']); ?></strong></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Update Sale
            </button>
        </div>
    </form>
</div>
