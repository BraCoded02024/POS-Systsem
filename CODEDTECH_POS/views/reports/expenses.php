<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Expenses Report</h1>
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
                        <?php if (isset($expense_categories) && !empty($expense_categories)): ?>
                            <?php foreach ($expense_categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo (isset($category_id) && $category_id == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="payment_method" class="form-label">Payment Method</label>
                    <select class="form-select" id="payment_method" name="payment_method">
                        <option value="">All Methods</option>
                        <option value="cash" <?php echo (isset($payment_method) && $payment_method == 'cash') ? 'selected' : ''; ?>>Cash</option>
                        <option value="bank_transfer" <?php echo (isset($payment_method) && $payment_method == 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="credit_card" <?php echo (isset($payment_method) && $payment_method == 'credit_card') ? 'selected' : ''; ?>>Credit Card</option>
                        <option value="debit_card" <?php echo (isset($payment_method) && $payment_method == 'debit_card') ? 'selected' : ''; ?>>Debit Card</option>
                        <option value="check" <?php echo (isset($payment_method) && $payment_method == 'check') ? 'selected' : ''; ?>>Check</option>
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
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Expenses</h5>
                    <h3 class="mb-0">
                        <?php echo isset($total_expenses) ? '$' . number_format($total_expenses, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Transactions</h5>
                    <h3 class="mb-0"><?php echo isset($total_transactions) ? $total_transactions : '0'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Average Expense</h5>
                    <h3 class="mb-0">
                        <?php echo isset($average_expense) ? '$' . number_format($average_expense, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title">Largest Expense</h5>
                    <h3 class="mb-0">
                        <?php echo isset($largest_expense) ? '$' . number_format($largest_expense, 2) : '$0.00'; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Expenses Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Expense Details</h5>
        </div>
        <div class="card-body">
            <?php if (empty($expenses)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-cash" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt-3">No expenses found</h4>
                    <p class="text-muted">No expenses match the selected criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expenses as $expense): ?>
                                <tr>
                                    <td><?php echo formatDate($expense['expense_date']); ?></td>
                                    <td><?php echo htmlspecialchars($expense['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($expense['description']); ?></td>
                                    <td><?php echo '$' . number_format($expense['amount'], 2); ?></td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $expense['payment_method'])); ?></td>
                                    <td><?php echo htmlspecialchars($expense['reference_number'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th><?php echo '$' . number_format($total_expenses, 2); ?></th>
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