<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Supplier Report</h1>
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
                            Supplier Name</option>
                        <option value="total_purchases" <?php echo (isset($sort_by) && $sort_by == 'total_purchases') ? 'selected' : ''; ?>>Total Purchases</option>
                        <option value="total_amount" <?php echo (isset($sort_by) && $sort_by == 'total_amount') ? 'selected' : ''; ?>>Total Amount</option>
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
                    <h5 class="card-title">Total Suppliers</h5>
                    <h3 class="mb-0"><?php echo isset($total_suppliers) ? number_format($total_suppliers) : '0'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Active Suppliers</h5>
                    <h3 class="mb-0"><?php echo isset($active_suppliers) ? number_format($active_suppliers) : '0'; ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Purchases</h5>
                    <h3 class="mb-0">
                        <?php echo isset($total_purchases) ? '$' . number_format($total_purchases, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Avg Purchase Value</h5>
                    <h3 class="mb-0">
                        <?php echo isset($avg_purchase_value) ? '$' . number_format($avg_purchase_value, 2) : '$0.00'; ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Supplier Details</h5>
        </div>
        <div class="card-body">
            <?php if (empty($suppliers)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-truck" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt-3">No suppliers found</h4>
                    <p class="text-muted">No suppliers match the selected criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Supplier</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Total Orders</th>
                                <th>Total Amount</th>
                                <th>Last Purchase</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suppliers as $supplier): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($supplier['name']); ?></td>
                                    <td><?php echo htmlspecialchars($supplier['email']); ?></td>
                                    <td><?php echo htmlspecialchars($supplier['phone']); ?></td>
                                    <td><?php echo number_format($supplier['total_orders']); ?></td>
                                    <td><?php echo '$' . number_format($supplier['total_amount'], 2); ?></td>
                                    <td><?php echo $supplier['last_purchase_date'] ? formatDate($supplier['last_purchase_date']) : 'Never'; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo ($supplier['status'] ?? 'active') === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($supplier['status'] ?? 'active'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="3" class="text-end">Totals:</th>
                                <th><?php echo number_format($total_orders); ?></th>
                                <th><?php echo '$' . number_format($total_purchases, 2); ?></th>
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