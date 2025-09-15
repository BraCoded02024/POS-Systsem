<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Profit & Loss Report</h1>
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
                    <label for="period" class="form-label">Period</label>
                    <select class="form-select" id="period" name="period">
                        <option value="daily" <?php echo (isset($period) && $period == 'daily') ? 'selected' : ''; ?>>
                            Daily</option>
                        <option value="weekly" <?php echo (isset($period) && $period == 'weekly') ? 'selected' : ''; ?>>
                            Weekly</option>
                        <option value="monthly" <?php echo (isset($period) && $period == 'monthly') ? 'selected' : ''; ?>>
                            Monthly</option>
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
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <h3 class="mb-0">
                        <?php echo isset($total_revenue) ? '$' . number_format($total_revenue, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Expenses</h5>
                    <h3 class="mb-0">
                        <?php echo isset($total_expenses) ? '$' . number_format($total_expenses, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Net Profit</h5>
                    <h3 class="mb-0"><?php echo isset($net_profit) ? '$' . number_format($net_profit, 2) : '$0.00'; ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Profit Margin</h5>
                    <h3 class="mb-0">
                        <?php echo isset($profit_margin) ? number_format($profit_margin, 1) . '%' : '0%'; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Profit & Loss Statement -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Profit & Loss Statement</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th class="w-50">Description</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-primary">
                            <td><strong>Revenue</strong></td>
                            <td class="text-end"><strong><?php echo '$' . number_format($total_revenue, 2); ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;&nbsp;Sales Revenue</td>
                            <td class="text-end"><?php echo '$' . number_format($total_revenue, 2); ?></td>
                        </tr>

                        <tr class="table-danger">
                            <td><strong>Expenses</strong></td>
                            <td class="text-end"><strong><?php echo '$' . number_format($total_expenses, 2); ?></strong>
                            </td>
                        </tr>

                        <?php if (isset($expense_breakdown) && !empty($expense_breakdown)): ?>
                            <?php foreach ($expense_breakdown as $expense): ?>
                                <tr>
                                    <td>&nbsp;&nbsp;&nbsp;&nbsp;<?php echo htmlspecialchars($expense['category_name']); ?></td>
                                    <td class="text-end"><?php echo '$' . number_format($expense['total_amount'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <tr class="table-primary">
                            <td><strong>Net Profit/Loss</strong></td>
                            <td class="text-end">
                                <strong class="<?php echo $net_profit >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo ($net_profit >= 0 ? '+' : '') . '$' . number_format($net_profit, 2); ?>
                                </strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Monthly Trend Chart Placeholder -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Monthly Trend</h5>
        </div>
        <div class="card-body">
            <div class="text-center py-5">
                <i class="bi bi-bar-chart" style="font-size: 3rem; color: #6c757d;"></i>
                <h5 class="mt-3">Chart Visualization</h5>
                <p class="text-muted">Monthly profit/loss trend chart would be displayed here.</p>
                <small class="text-muted">Integration with Chart.js or similar library required</small>
            </div>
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