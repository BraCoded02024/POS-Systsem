<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Inventory Report</h1>
        <div>
            <a href="/CODEDTECH_POS/reports" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Back to Reports
            </a>
            <button type="button" class="btn btn-success" onclick="window.print()">
                <i class="bi bi-printer"></i> Print Report
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Report Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">All Categories</option>
                        <?php if (isset($categories) && !empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo (isset($category_id) && $category_id == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="stock_status" class="form-label">Stock Status</label>
                    <select class="form-select" id="stock_status" name="stock_status">
                        <option value="">All Products</option>
                        <option value="in_stock" <?php echo (isset($stock_status) && $stock_status == 'in_stock') ? 'selected' : ''; ?>>In Stock</option>
                        <option value="low_stock" <?php echo (isset($stock_status) && $stock_status == 'low_stock') ? 'selected' : ''; ?>>Low Stock</option>
                        <option value="out_of_stock" <?php echo (isset($stock_status) && $stock_status == 'out_of_stock') ? 'selected' : ''; ?>>Out of Stock</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="sort_by" class="form-label">Sort By</label>
                    <select class="form-select" id="sort_by" name="sort_by">
                        <option value="name" <?php echo (isset($sort_by) && $sort_by == 'name') ? 'selected' : ''; ?>>
                            Product Name</option>
                        <option value="stock_quantity" <?php echo (isset($sort_by) && $sort_by == 'stock_quantity') ? 'selected' : ''; ?>>Stock Quantity</option>
                        <option value="selling_price" <?php echo (isset($sort_by) && $sort_by == 'selling_price') ? 'selected' : ''; ?>>Selling Price</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Generate Report
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <h3 class="mb-0"><?php echo isset($total_products) ? number_format($total_products) : '0'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">In Stock</h5>
                    <h3 class="mb-0"><?php echo isset($in_stock_count) ? number_format($in_stock_count) : '0'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Low Stock</h5>
                    <h3 class="mb-0"><?php echo isset($low_stock_count) ? number_format($low_stock_count) : '0'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Out of Stock</h5>
                    <h3 class="mb-0">
                        <?php echo isset($out_of_stock_count) ? number_format($out_of_stock_count) : '0'; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Inventory Details</h5>
        </div>
        <div class="card-body">
            <?php if (empty($products)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-box-seam" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt-3">No products found</h4>
                    <p class="text-muted">No products match the selected criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Barcode</th>
                                <th>Category</th>
                                <th>Stock Qty</th>
                                <th>Min Level</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><code><?php echo htmlspecialchars($product['barcode']); ?></code></td>
                                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                    <td><?php echo number_format($product['stock_quantity']); ?></td>
                                    <td><?php echo number_format($product['min_stock_level']); ?></td>
                                    <td><?php echo '$' . number_format($product['cost_price'], 2); ?></td>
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
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    @media print {

        .btn,
        .card-header,
        .d-flex {
            display: none !important;
        }

        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
        }
    }
</style>