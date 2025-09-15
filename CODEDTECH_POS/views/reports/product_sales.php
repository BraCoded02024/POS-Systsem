<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Product Sales Report</h1>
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
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date"
                        value="<?php echo isset($start_date) ? htmlspecialchars($start_date) : date('Y-m-01'); ?>">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date"
                        value="<?php echo isset($end_date) ? htmlspecialchars($end_date) : date('Y-m-t'); ?>">
                </div>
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
                    <label for="sort_by" class="form-label">Sort By</label>
                    <select class="form-select" id="sort_by" name="sort_by">
                        <option value="quantity" <?php echo (isset($sort_by) && $sort_by == 'quantity') ? 'selected' : ''; ?>>Quantity Sold</option>
                        <option value="revenue" <?php echo (isset($sort_by) && $sort_by == 'revenue') ? 'selected' : ''; ?>>Revenue</option>
                        <option value="profit" <?php echo (isset($sort_by) && $sort_by == 'profit') ? 'selected' : ''; ?>>
                            Profit</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Generate Report
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Items Sold</h5>
                    <h3 class="mb-0"><?php echo isset($total_items_sold) ? number_format($total_items_sold) : '0'; ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <h3 class="mb-0">
                        <?php echo isset($total_revenue) ? '$' . number_format($total_revenue, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Profit</h5>
                    <h3 class="mb-0">
                        <?php echo isset($total_profit) ? '$' . number_format($total_profit, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Best Seller</h5>
                    <h6 class="mb-0"><?php echo isset($best_seller) ? htmlspecialchars($best_seller) : 'N/A'; ?></h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Sales Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Product Sales Details</h5>
        </div>
        <div class="card-body">
            <?php if (empty($product_sales)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-graph-up" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt-3">No product sales found</h4>
                    <p class="text-muted">No product sales match the selected criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Quantity Sold</th>
                                <th>Unit Price</th>
                                <th>Total Revenue</th>
                                <th>Total Cost</th>
                                <th>Profit</th>
                                <th>Profit Margin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($product_sales as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                    <td><?php echo number_format($product['quantity_sold']); ?></td>
                                    <td><?php echo '$' . number_format($product['selling_price'], 2); ?></td>
                                    <td><?php echo '$' . number_format($product['total_revenue'], 2); ?></td>
                                    <td><?php echo '$' . number_format($product['total_cost'], 2); ?></td>
                                    <td><?php echo '$' . number_format($product['profit'], 2); ?></td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo $product['profit_margin'] >= 20 ? 'success' : ($product['profit_margin'] >= 10 ? 'warning' : 'danger'); ?>">
                                            <?php echo number_format($product['profit_margin'], 1); ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="2" class="text-end">Totals:</th>
                                <th><?php echo number_format($total_items_sold); ?></th>
                                <th></th>
                                <th><?php echo '$' . number_format($total_revenue, 2); ?></th>
                                <th><?php echo '$' . number_format($total_cost, 2); ?></th>
                                <th><?php echo '$' . number_format($total_profit, 2); ?></th>
                                <th><?php echo isset($average_margin) ? number_format($average_margin, 1) . '%' : '0%'; ?>
                                </th>
                            </tr>
                        </tfoot>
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