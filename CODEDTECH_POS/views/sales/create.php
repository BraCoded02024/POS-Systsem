<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create New Sale</h1>
        <a href="/CODEDTECH_POS/sales" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Sales
        </a>
    </div>

    <form method="POST" id="saleForm">
        <div class="row">
            <!-- Customer Information -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Customer Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer</label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="">Walk-in Customer</option>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?php echo $customer['id']; ?>"
                                        <?php echo (isset($form_data['customer_id']) && $form_data['customer_id'] == $customer['id']) ? 'selected' : ''; ?>>
                                        <?php echo safeHtml($customer['name']); ?> (<?php echo safeHtml($customer['phone']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="cash" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] === 'cash') ? 'selected' : ''; ?>>Cash</option>
                                <option value="card" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] === 'card') ? 'selected' : ''; ?>>Card</option>
                                <option value="bank_transfer" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] === 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                                <option value="other" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] === 'other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Payment Status</label>
                            <select name="payment_status" id="payment_status" class="form-select" required>
                                <option value="paid" <?php echo (isset($form_data['payment_status']) && $form_data['payment_status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="partial" <?php echo (isset($form_data['payment_status']) && $form_data['payment_status'] === 'partial') ? 'selected' : ''; ?>>Partial</option>
                                <option value="pending" <?php echo (isset($form_data['payment_status']) && $form_data['payment_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="discount" class="form-label">Discount (%)</label>
                            <input type="number" name="discount" id="discount" class="form-control" step="0.01" min="0" max="100"
                                value="<?php echo safeHtml($form_data['discount'] ?? 0); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="tax" class="form-label">Tax (%)</label>
                            <input type="number" name="tax" id="tax" class="form-control" step="0.01" min="0" max="100"
                                value="<?php echo safeHtml($form_data['tax'] ?? 0); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Notes</label>
                            <textarea name="note" id="note" class="form-control" rows="3"><?php echo safeHtml($form_data['note'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Section -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Products</h5>
                        <button type="button" class="btn btn-primary btn-sm" id="addProductBtn">
                            <i class="bi bi-plus-circle"></i> Add Product
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="productsContainer">
                            <!-- Product rows will be added here -->
                        </div>

                        <!-- Order Summary -->
                        <div class="mt-4">
                            <h6>Order Summary</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Subtotal:</strong> <span id="subtotal">$0.00</span></p>
                                    <p><strong>Discount:</strong> <span id="discountAmount">$0.00</span></p>
                                    <p><strong>Tax:</strong> <span id="taxAmount">$0.00</span></p>
                                </div>
                                <div class="col-md-6">
                                    <h4><strong>Total: <span id="total">$0.00</span></strong></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Create Sale
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Product Row Template -->
<template id="productRowTemplate">
    <div class="product-row border rounded p-3 mb-3">
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Product</label>
                <select name="product_id[]" class="form-select product-select" required>
                    <option value="">Select Product</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?php echo $product['id']; ?>" data-price="<?php echo $product['selling_price']; ?>" data-stock="<?php echo $product['quantity']; ?>">
                            <?php echo safeHtml($product['name']); ?> (Stock: <?php echo $product['quantity']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity[]" class="form-control quantity-input" min="1" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Unit Price</label>
                <input type="number" name="price[]" class="form-control price-input" step="0.01" min="0" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Total</label>
                <input type="number" name="total[]" class="form-control total-input" readonly>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-product-btn">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productsContainer = document.getElementById('productsContainer');
    const addProductBtn = document.getElementById('addProductBtn');
    const template = document.getElementById('productRowTemplate');
    const discountInput = document.getElementById('discount');
    const taxInput = document.getElementById('tax');

    // Add product row
    addProductBtn.addEventListener('click', function() {
        addProductRow();
    });

    // Add first product row
    addProductRow();

    function addProductRow() {
        const clone = template.content.cloneNode(true);
        const productRow = clone.querySelector('.product-row');
        productsContainer.appendChild(productRow);

        // Add event listeners
        const productSelect = productRow.querySelector('.product-select');
        const quantityInput = productRow.querySelector('.quantity-input');
        const priceInput = productRow.querySelector('.price-input');
        const totalInput = productRow.querySelector('.total-input');
        const removeBtn = productRow.querySelector('.remove-product-btn');

        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            const stock = selectedOption.getAttribute('data-stock');

            if (price) {
                priceInput.value = price;
                quantityInput.max = stock;
                calculateTotal(quantityInput, priceInput, totalInput);
            }
        });

        quantityInput.addEventListener('input', function() {
            calculateTotal(this, priceInput, totalInput);
        });

        priceInput.addEventListener('input', function() {
            calculateTotal(quantityInput, this, totalInput);
        });

        removeBtn.addEventListener('click', function() {
            productRow.remove();
            updateTotals();
        });
    }

    function calculateTotal(quantityInput, priceInput, totalInput) {
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = quantity * price;
        totalInput.value = total.toFixed(2);
        updateTotals();
    }

    function updateTotals() {
        let subtotal = 0;
        const totalInputs = document.querySelectorAll('.total-input');

        totalInputs.forEach(input => {
            subtotal += parseFloat(input.value) || 0;
        });

        const discountPercent = parseFloat(discountInput.value) || 0;
        const taxPercent = parseFloat(taxInput.value) || 0;

        const discountAmount = (subtotal * discountPercent) / 100;
        const taxableAmount = subtotal - discountAmount;
        const taxAmount = (taxableAmount * taxPercent) / 100;
        const total = taxableAmount + taxAmount;

        document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('discountAmount').textContent = '$' + discountAmount.toFixed(2);
        document.getElementById('taxAmount').textContent = '$' + taxAmount.toFixed(2);
        document.getElementById('total').textContent = '$' + total.toFixed(2);
    }

    // Update totals when discount or tax changes
    discountInput.addEventListener('input', updateTotals);
    taxInput.addEventListener('input', updateTotals);
});
</script>
