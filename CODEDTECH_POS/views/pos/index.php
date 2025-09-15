<?php
// POS interface view
$title = 'Point of Sale - CODEDTECH POS';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Products Panel -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Products</h5>
                </div>
                <div class="card-body">
                    <!-- Product Search and Filter -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Search products..." id="productSearch">
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" id="categoryFilter">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo safeHtml($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="row" id="productsGrid">
                        <?php foreach ($products as $product): ?>
                            <div class="col-md-3 col-sm-4 col-6 mb-3 product-item"
                                data-category="<?php echo $product['category_id']; ?>"
                                data-product-id="<?php echo $product['id']; ?>">
                                <div class="card product-card h-100">
                                    <div class="card-body text-center">
                                        <h6 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                                        <p class="card-text text-muted small">
                                            <?php echo htmlspecialchars($product['category_name']); ?>
                                        </p>
                                        <p class="card-text fw-bold">
                                            <?php echo formatCurrency($product['selling_price']); ?>
                                        </p>
                                        <p class="card-text small">
                                            Stock: <?php echo $product['quantity']; ?>
                                        </p>
                                        <button class="btn btn-sm btn-success add-to-cart"
                                            data-product-id="<?php echo $product['id']; ?>"
                                            data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                                            data-product-price="<?php echo $product['selling_price']; ?>">
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Panel -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">Shopping Cart</h5>
                </div>
                <div class="card-body">
                    <!-- Cart Items -->
                    <div id="cartItems" class="mb-3">
                        <p class="text-muted text-center">No items in cart</p>
                    </div>

                    <!-- Cart Summary -->
                    <div class="border-top pt-3">
                        <div class="row mb-2">
                            <div class="col-6">Subtotal:</div>
                            <div class="col-6 text-end" id="cartSubtotal">$0.00</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">Tax:</div>
                            <div class="col-6 text-end" id="cartTax">$0.00</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">Discount:</div>
                            <div class="col-6 text-end" id="cartDiscount">$0.00</div>
                        </div>
                        <div class="row mb-3 fw-bold">
                            <div class="col-6">Total:</div>
                            <div class="col-6 text-end" id="cartTotal">$0.00</div>
                        </div>
                    </div>

                    <!-- Customer Selection -->
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select class="form-select" id="customerSelect">
                            <option value="">Walk-in Customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo $customer['id']; ?>">
                                    <?php echo htmlspecialchars($customer['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Payment Section -->
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" id="paymentMethod">
                            <option value="cash">Cash</option>
                            <option value="card">Credit Card</option>
                            <option value="transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount Paid</label>
                        <input type="number" class="form-control" id="amountPaid" value="0.00" step="0.01">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Change</label>
                        <input type="text" class="form-control" id="changeAmount" value="$0.00" readonly>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" id="processSaleBtn" disabled>Process Sale</button>
                        <button class="btn btn-secondary" id="clearCartBtn">Clear Cart</button>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/CODEDTECH_POS/products" class="btn btn-outline-primary">Manage Products</a>
                        <a href="/CODEDTECH_POS/customers" class="btn btn-outline-secondary">Manage Customers</a>
                        <a href="/CODEDTECH_POS/sales" class="btn btn-outline-success">View Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for sale processing -->
<form id="saleForm" style="display: none;">
    <input type="hidden" name="customer_id" id="formCustomerId">
    <input type="hidden" name="items" id="formItems">
    <input type="hidden" name="subtotal" id="formSubtotal">
    <input type="hidden" name="discount" id="formDiscount">
    <input type="hidden" name="tax" id="formTax">
    <input type="hidden" name="total" id="formTotal">
    <input type="hidden" name="payment_method" id="formPaymentMethod">
    <input type="hidden" name="amount_paid" id="formAmountPaid">
    <input type="hidden" name="change_amount" id="formChangeAmount">
    <input type="hidden" name="note" id="formNote">
    <input type="hidden" name="invoice_number" id="formInvoiceNumber" value="<?php echo $nextInvoiceNumber; ?>">
</form>

<script>
    // POS JavaScript functionality
    document.addEventListener('DOMContentLoaded', function () {
        let cart = [];
        const taxRate = 0.08; // 8% tax rate

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                const productPrice = parseFloat(this.dataset.productPrice);

                // Check if product already in cart
                const existingItem = cart.find(item => item.id === productId);

                if (existingItem) {
                    existingItem.quantity += 1;
                    existingItem.total = existingItem.quantity * existingItem.price;
                } else {
                    cart.push({
                        id: productId,
                        name: productName,
                        price: productPrice,
                        quantity: 1,
                        total: productPrice
                    });
                }

                updateCartDisplay();
            });
        });

        // Update cart display
        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const subtotal = cart.reduce((sum, item) => sum + item.total, 0);
            const tax = subtotal * taxRate;
            const discount = 0; // Can be implemented later
            const total = subtotal + tax - discount;

            // Update cart items
            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="text-muted text-center">No items in cart</p>';
            } else {
                cartItems.innerHTML = cart.map(item => `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>${item.name}</strong><br>
                        <small>${formatCurrency(item.price)} × ${item.quantity}</small>
                    </div>
                    <div class="text-end">
                        <strong>${formatCurrency(item.total)}</strong><br>
                        <button class="btn btn-sm btn-outline-danger remove-item" data-product-id="${item.id}">Remove</button>
                    </div>
                </div>
            `).join('');

                // Add remove item event listeners
                document.querySelectorAll('.remove-item').forEach(button => {
                    button.addEventListener('click', function () {
                        const productId = this.dataset.productId;
                        cart = cart.filter(item => item.id !== productId);
                        updateCartDisplay();
                    });
                });
            }

            // Update totals
            document.getElementById('cartSubtotal').textContent = formatCurrency(subtotal);
            document.getElementById('cartTax').textContent = formatCurrency(tax);
            document.getElementById('cartDiscount').textContent = formatCurrency(discount);
            document.getElementById('cartTotal').textContent = formatCurrency(total);

            // Update form fields
            document.getElementById('formSubtotal').value = subtotal;
            document.getElementById('formTax').value = tax;
            document.getElementById('formDiscount').value = discount;
            document.getElementById('formTotal').value = total;
            document.getElementById('formItems').value = JSON.stringify(cart);

            // Enable/disable process sale button
            document.getElementById('processSaleBtn').disabled = cart.length === 0;
        }

        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD'
            }).format(amount);
        }

        // Clear cart
        document.getElementById('clearCartBtn').addEventListener('click', function () {
            cart = [];
            updateCartDisplay();
        });

        // Update change amount when amount paid changes
        document.getElementById('amountPaid').addEventListener('input', function () {
            const amountPaid = parseFloat(this.value) || 0;
            const total = parseFloat(document.getElementById('formTotal').value) || 0;
            const change = amountPaid - total;

            document.getElementById('changeAmount').value = formatCurrency(change > 0 ? change : 0);
            document.getElementById('formAmountPaid').value = amountPaid;
            document.getElementById('formChangeAmount').value = change > 0 ? change : 0;
        });

        // Process sale
        document.getElementById('processSaleBtn').addEventListener('click', function () {
            const customerSelect = document.getElementById('customerSelect');
            const paymentMethod = document.getElementById('paymentMethod');
            const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
            const total = parseFloat(document.getElementById('formTotal').value) || 0;

            if (amountPaid < total) {
                alert('Amount paid is less than total amount. Please collect the full payment.');
                return;
            }

            // Set form values
            document.getElementById('formCustomerId').value = customerSelect.value;
            document.getElementById('formPaymentMethod').value = paymentMethod.value;

            // Submit form via AJAX - send as JSON to avoid encoding issues
            const formData = {
                customer_id: document.getElementById('formCustomerId').value,
                items: document.getElementById('formItems').value, // Keep as JSON string
                subtotal: document.getElementById('formSubtotal').value,
                discount: document.getElementById('formDiscount').value,
                tax: document.getElementById('formTax').value,
                total: document.getElementById('formTotal').value,
                payment_method: document.getElementById('formPaymentMethod').value,
                amount_paid: document.getElementById('formAmountPaid').value,
                change_amount: document.getElementById('formChangeAmount').value,
                note: document.getElementById('formNote').value,
                invoice_number: document.getElementById('formInvoiceNumber').value
            };

            fetch('/CODEDTECH_POS/pos/processSale', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Sale completed successfully! Invoice: ' + data.invoice_number);
                        cart = [];
                        updateCartDisplay();
                        document.getElementById('amountPaid').value = '0.00';
                        document.getElementById('changeAmount').value = '$0.00';
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    alert('Error processing sale: ' + error.message);
                });
        });

        // Product search and filter
        document.getElementById('productSearch').addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;

            document.querySelectorAll('.product-item').forEach(item => {
                const productName = item.querySelector('.card-title').textContent.toLowerCase();
                const productCategory = item.dataset.category;

                const matchesSearch = productName.includes(searchTerm);
                const matchesCategory = !categoryFilter || productCategory === categoryFilter;

                item.style.display = matchesSearch && matchesCategory ? 'block' : 'none';
            });
        });

        document.getElementById('categoryFilter').addEventListener('change', function () {
            document.getElementById('productSearch').dispatchEvent(new Event('input'));
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>