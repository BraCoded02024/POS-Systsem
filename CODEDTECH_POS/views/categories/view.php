<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Category Details</h1>
        <div>
            <a href="/CODEDTECH_POS/categories/edit/<?php echo $category['id']; ?>" class="btn btn-primary me-2">
                <i class="bi bi-pencil"></i> Edit Category
            </a>
            <a href="/CODEDTECH_POS/categories" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Category Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Category Name</label>
                                <p class="form-control-plaintext"><?php echo htmlspecialchars($category['name']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <p class="form-control-plaintext">
                                    <?php echo htmlspecialchars($category['description'] ?? 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Created Date</label>
                                <p class="form-control-plaintext"><?php echo formatDate($category['created_at']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Last Updated</label>
                                <p class="form-control-plaintext"><?php echo formatDate($category['updated_at']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-primary mb-1">
                                    <?php echo isset($stats['total_products']) ? $stats['total_products'] : '0'; ?></h4>
                                <small class="text-muted">Total Products</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-success mb-1">
                                    <?php echo isset($stats['active_products']) ? $stats['active_products'] : '0'; ?>
                                </h4>
                                <small class="text-muted">Active Products</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-info mb-1">
                                    <?php echo isset($stats['total_sales']) ? '$' . number_format($stats['total_sales'], 2) : '$0.00'; ?>
                                </h4>
                                <small class="text-muted">Total Sales</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-warning mb-1">
                                    <?php echo isset($stats['avg_price']) ? '$' . number_format($stats['avg_price'], 2) : '$0.00'; ?>
                                </h4>
                                <small class="text-muted">Avg Price</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products in this Category -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Products in this Category</h5>
        </div>
        <div class="card-body">
            <?php if (isset($products) && !empty($products)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Product Name</th>
                                <th>Barcode</th>
                                <th>Stock Quantity</th>
                                <th>Selling Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><code><?php echo htmlspecialchars($product['barcode']); ?></code></td>
                                    <td><?php echo number_format($product['stock_quantity']); ?></td>
                                    <td><?php echo '$' . number_format($product['selling_price'], 2); ?></td>
                                    <td>
                                        <?php
                                        $stock_status = '';
                                        $badge_class = '';
                                        if ($product['stock_quantity'] <= 0) {
                                            $stock_status = 'Out of Stock';
                                            $badge_class = 'bg-danger';
                                        } elseif ($product['stock_quantity'] <= $product['min_stock_level']) {
                                            $stock_status = 'Low Stock';
                                            $badge_class = 'bg-warning';
                                        } else {
                                            $stock_status = 'In Stock';
                                            $badge_class = 'bg-success';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>"><?php echo $stock_status; ?></span>
                                    </td>
                                    <td>
                                        <a href="/CODEDTECH_POS/products/view/<?php echo $product['id']; ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-box-seam" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt-3">No products found</h4>
                    <p class="text-muted">This category doesn't have any products yet.</p>
                    <a href="/CODEDTECH_POS/products/create" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Product
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">