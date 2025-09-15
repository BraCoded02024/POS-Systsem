<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Customer Report</h1>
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
                    <label for="sort_by" class="form-label">Sort By</label>
                    <select class="form-select" id="sort_by" name="sort_by">
                        <option value="name" <?php echo (isset($sort_by) && $sort_by == 'name') ? 'selected' : ''; ?>>
                            Customer Name</option>
                        <option value="total_sales" <?php echo (isset($sort_by) && $sort_by == 'total_sales') ? 'selected' : ''; ?>>Total Sales</option>
                        <option value="total_orders" <?php echo (isset($sort_by) && $sort_by == 'total_orders') ? 'selected' : ''; ?>>Total Orders</option>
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
                    <h5 class="card-title">Total Customers</h5>
                    <h3 class="mb-0"><?php echo isset($total_customers) ? number_format($total_customers) : '0'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Active Customers</h5>
                    <h3 class="mb-0"><?php echo isset($active_customers) ? number_format($active_customers) : '0'; ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Sales</h5>
                    <h3 class="mb-0"><?php echo isset($total_sales) ? '$' . number_format($total_sales, 2) : '$0.00'; ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Avg Order Value</h5>
                    <h3 class="mb-0">
                        <?php echo isset($avg_order_value) ? '$' . number_format($avg_order_value, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Customer Details</h5>
        </div>
        <div class="card-body">
            <?php if (empty($customers)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-people" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt-3">No customers found</h4>
                    <p class="text-muted">No customers match the selected criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Total Orders</th>
                                <th>Total Sales</th>
                                <th>Last Order</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                                    <td><?php echo number_format($customer['total_orders']); ?></td>
                                    <td><?php echo '$' . number_format($customer['total_sales'], 2); ?></td>
                                    <td><?php echo $customer['last_order_date'] ? formatDate($customer['last_order_date']) : 'Never'; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo ($customer['status'] ?? 'active') === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($customer['status'] ?? 'active'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="3" class="text-end">Totals:</th>
                                <th><?php echo number_format($total_orders); ?></th>
                                <th><?php echo '$' . number_format($total_sales, 2); ?></th>
                                <th colspan="2"></th>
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