<?php
// Data export view
$title = 'Data Export - CODEDTECH POS';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Data Export</h1>
        <a href="/CODEDTECH_POS/settings" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Settings
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Export Data</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($success)): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="/CODEDTECH_POS/export">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="export_type" class="form-label">Export Type</label>
                                    <select class="form-select" id="export_type" name="export_type" required>
                                        <option value="">Select export type...</option>
                                        <option value="customers">Customers</option>
                                        <option value="products">Products</option>
                                        <option value="sales">Sales</option>
                                        <option value="purchases">Purchases</option>
                                        <option value="expenses">Expenses</option>
                                        <option value="suppliers">Suppliers</option>
                                        <option value="all">All Data (ZIP)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date Range (Optional)</label>
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="date" class="form-control" id="date_from" name="date_from"
                                                value="<?php echo isset($_POST['date_from']) ? htmlspecialchars($_POST['date_from']) : ''; ?>">
                                            <small class="text-muted">From</small>
                                        </div>
                                        <div class="col-6">
                                            <input type="date" class="form-control" id="date_to" name="date_to"
                                                value="<?php echo isset($_POST['date_to']) ? htmlspecialchars($_POST['date_to']) : ''; ?>">
                                            <small class="text-muted">To</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle"></i> Export Information</h6>
                            <ul class="mb-0">
                                <li>Select the type of data you want to export</li>
                                <li>Use date range to filter data (optional)</li>
                                <li>Data will be exported as CSV files</li>
                                <li>"All Data" option creates a ZIP file with all data types</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-download"></i> Export Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Export Options</h5>
                </div>
                <div class="card-body">
                    <h6>Available Exports</h6>
                    <ul class="list-unstyled">
                        <li><strong>Customers:</strong> Customer information and contact details</li>
                        <li><strong>Products:</strong> Product catalog with pricing and inventory</li>
                        <li><strong>Sales:</strong> Sales transactions and customer data</li>
                        <li><strong>Purchases:</strong> Purchase orders and supplier information</li>
                        <li><strong>Expenses:</strong> Business expenses and categories</li>
                        <li><strong>Suppliers:</strong> Supplier information and contact details</li>
                        <li><strong>All Data:</strong> Complete system data in ZIP format</li>
                    </ul>

                    <hr>

                    <h6>Export Formats</h6>
                    <p class="text-muted small">
                        All exports are provided in CSV (Comma-Separated Values) format,
                        which can be opened in Excel, Google Sheets, or any spreadsheet application.
                    </p>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Exports</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">No recent exports found.</p>
                    <small class="text-muted">Export history will be shown here</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-fill today's date for "to" field if not set
    document.addEventListener('DOMContentLoaded', function () {
        const dateToInput = document.getElementById('date_to');
        if (!dateToInput.value) {
            const today = new Date().toISOString().split('T')[0];
            dateToInput.value = today;
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>