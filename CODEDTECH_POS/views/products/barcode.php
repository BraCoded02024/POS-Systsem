<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Product Barcode Generator</h1>
        <a href="/CODEDTECH_POS/products" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Products
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Generate Barcode</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="/CODEDTECH_POS/products/barcode" target="_blank">
                        <div class="mb-3">
                            <label for="product_id" class="form-label">Select Product</label>
                            <select class="form-select" id="product_id" name="product_id" required>
                                <option value="">Choose a product...</option>
                                <?php if (isset($products) && !empty($products)): ?>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?php echo $product['id']; ?>"
                                            data-barcode="<?php echo htmlspecialchars($product['barcode']); ?>">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                            (<?php echo htmlspecialchars($product['barcode']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="50"
                                value="1">
                            <div class="form-text">Number of barcode labels to generate</div>
                        </div>

                        <div class="mb-3">
                            <label for="barcode_type" class="form-label">Barcode Type</label>
                            <select class="form-select" id="barcode_type" name="barcode_type">
                                <option value="code128">Code 128</option>
                                <option value="code39">Code 39</option>
                                <option value="ean13">EAN-13</option>
                                <option value="upc">UPC</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="size" class="form-label">Label Size</label>
                            <select class="form-select" id="size" name="size">
                                <option value="small">Small (2x1 inch)</option>
                                <option value="medium" selected>Medium (3x1.5 inch)</option>
                                <option value="large">Large (4x2 inch)</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upc"></i> Generate Barcode
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Preview</h5>
                </div>
                <div class="card-body">
                    <div id="barcode-preview" class="text-center">
                        <div class="border p-3 mb-3" style="min-height: 150px;">
                            <p class="text-muted">Select a product to see barcode preview</p>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle"></i> How to use:</h6>
                        <ul class="mb-0">
                            <li>Select a product from the dropdown</li>
                            <li>Choose the quantity of labels needed</li>
                            <li>Select barcode type and label size</li>
                            <li>Click "Generate Barcode" to create printable labels</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Barcodes -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Recent Barcode Generations</h5>
        </div>
        <div class="card-body">
            <?php if (isset($recent_barcodes) && !empty($recent_barcodes)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Barcode</th>
                                <th>Generated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_barcodes as $barcode): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($barcode['product_name']); ?></td>
                                    <td><code><?php echo htmlspecialchars($barcode['barcode']); ?></code></td>
                                    <td><?php echo formatDate($barcode['created_at']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"
                                            onclick="regenerateBarcode('<?php echo $barcode['product_id']; ?>')">
                                            <i class="bi bi-arrow-repeat"></i> Regenerate
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center py-3">No recent barcode generations found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<script>
    function regenerateBarcode(productId) {
        document.getElementById('product_id').value = productId;
        document.querySelector('form').submit();
    }

    // Update preview when product is selected
    document.getElementById('product_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const barcode = selectedOption.getAttribute('data-barcode');

        if (barcode) {
            document.getElementById('barcode-preview').innerHTML = `
            <div class="border p-3 mb-3">
                <div class="mb-2">
                    <strong>${selectedOption.text.split(' (')[0]}</strong>
                </div>
                <div class="bg-light p-2 rounded">
                    <code class="fs-5">${barcode}</code>
                </div>
                <small class="text-muted">Barcode Preview</small>
            </div>
        `;
        } else {
            document.getElementById('barcode-preview').innerHTML = `
            <div class="border p-3 mb-3" style="min-height: 150px;">
                <p class="text-muted">Select a product to see barcode preview</p>
            </div>
        `;
        }
    });
</script>