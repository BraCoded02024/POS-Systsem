<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Product</h1>
        <div>
            <a href="/CODEDTECH_POS/products/view/<?php echo $product['id']; ?>" class="btn btn-info me-2">
                <i class="bi bi-eye"></i> View Product
            </a>
            <a href="/CODEDTECH_POS/products" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Product Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="<?php echo safeHtml($form_data['name'] ?? $product['name']); ?>" required>
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['name']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="barcode" class="form-label">Barcode</label>
                                    <input type="text" name="barcode" id="barcode" class="form-control"
                                        value="<?php echo safeHtml($form_data['barcode'] ?? $product['barcode']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <?php
                                        global $conn;
                                        $sql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
                                        $result = $conn->query($sql);
                                        while ($category = $result->fetch_assoc()):
                                        ?>
                                            <option value="<?php echo $category['id']; ?>"
                                                <?php echo ((isset($form_data['category_id']) && $form_data['category_id'] == $category['id']) || $product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                <?php echo safeHtml($category['name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <?php if (isset($errors['category_id'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['category_id']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3"><?php echo safeHtml($form_data['description'] ?? $product['description']); ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="buying_price" class="form-label">Buying Price <span class="text-danger">*</span></label>
                                    <input type="number" name="buying_price" id="buying_price" class="form-control" step="0.01" min="0"
                                        value="<?php echo safeHtml($form_data['buying_price'] ?? $product['buying_price']); ?>" required>
                                    <?php if (isset($errors['buying_price'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['buying_price']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="selling_price" class="form-label">Selling Price <span class="text-danger">*</span></label>
                                    <input type="number" name="selling_price" id="selling_price" class="form-control" step="0.01" min="0"
                                        value="<?php echo safeHtml($form_data['selling_price'] ?? $product['selling_price']); ?>" required>
                                    <?php if (isset($errors['selling_price'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['selling_price']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Current Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" min="0"
                                        value="<?php echo safeHtml($form_data['quantity'] ?? $product['quantity']); ?>" readonly>
                                    <div class="form-text">Quantity is updated through purchases and sales</div>
                                </div>

                                <div class="mb-3">
                                    <label for="min_stock_level" class="form-label">Minimum Stock Level</label>
                                    <input type="number" name="min_stock_level" id="min_stock_level" class="form-control" min="0"
                                        value="<?php echo safeHtml($form_data['min_stock_level'] ?? $product['min_stock_level']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="active" <?php echo ((isset($form_data['status']) && $form_data['status'] === 'active') || $product['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ((isset($form_data['status']) && $form_data['status'] === 'inactive') || $product['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
