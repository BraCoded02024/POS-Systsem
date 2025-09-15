<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Import Customers</h1>
        <a href="/CODEDTECH_POS/customers" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Customers
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Upload CSV File</h5>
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

                    <form method="post" action="/CODEDTECH_POS/customers/import" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Select CSV File</label>
                            <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv"
                                required>
                            <div class="form-text">Upload a CSV file containing customer data</div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="skip_duplicates"
                                    name="skip_duplicates" checked>
                                <label class="form-check-label" for="skip_duplicates">
                                    Skip duplicate customers (based on email)
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="update_existing"
                                    name="update_existing">
                                <label class="form-check-label" for="update_existing">
                                    Update existing customers with same email
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/CODEDTECH_POS/customers" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Import Customers
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">CSV Format</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Your CSV file should contain the following columns:</p>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Column</th>
                                    <th>Required</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>name</code></td>
                                    <td><span class="badge bg-danger">Yes</span></td>
                                    <td>Customer name</td>
                                </tr>
                                <tr>
                                    <td><code>email</code></td>
                                    <td><span class="badge bg-warning">Recommended</span></td>
                                    <td>Customer email address</td>
                                </tr>
                                <tr>
                                    <td><code>phone</code></td>
                                    <td><span class="badge bg-secondary">Optional</span></td>
                                    <td>Customer phone number</td>
                                </tr>
                                <tr>
                                    <td><code>address</code></td>
                                    <td><span class="badge bg-secondary">Optional</span></td>
                                    <td>Customer address</td>
                                </tr>
                                <tr>
                                    <td><code>city</code></td>
                                    <td><span class="badge bg-secondary">Optional</span></td>
                                    <td>Customer city</td>
                                </tr>
                                <tr>
                                    <td><code>state</code></td>
                                    <td><span class="badge bg-secondary">Optional</span></td>
                                    <td>Customer state/province</td>
                                </tr>
                                <tr>
                                    <td><code>postal_code</code></td>
                                    <td><span class="badge bg-secondary">Optional</span></td>
                                    <td>Customer postal code</td>
                                </tr>
                                <tr>
                                    <td><code>country</code></td>
                                    <td><span class="badge bg-secondary">Optional</span></td>
                                    <td>Customer country</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info mt-3">
                        <h6><i class="bi bi-info-circle"></i> Sample CSV:</h6>
                        <pre class="mb-0 small"><code>name,email,phone,address,city,state,postal_code,country
John Doe,john@example.com,+1234567890,123 Main St,Springfield,IL,62701,USA
Jane Smith,jane@example.com,+1234567891,456 Oak Ave,Chicago,IL,60601,USA</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Import History -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Recent Imports</h5>
        </div>
        <div class="card-body">
            <?php if (isset($import_history) && !empty($import_history)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Filename</th>
                                <th>Customers Imported</th>
                                <th>Status</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($import_history as $import): ?>
                                <tr>
                                    <td><?php echo formatDate($import['created_at']); ?></td>
                                    <td><?php echo htmlspecialchars($import['filename']); ?></td>
                                    <td><?php echo $import['customers_count']; ?></td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo $import['status'] == 'success' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($import['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($import['errors'])): ?>
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="showErrors('<?php echo htmlspecialchars(json_encode($import['errors'])); ?>')">
                                                <i class="bi bi-exclamation-triangle"></i> View Errors
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted">No errors</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center py-3">No import history found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<!-- Modal for showing errors -->
<div class="modal fade" id="errorsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Errors</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="errorsContent" class="text-danger small"></pre>
            </div>
        </div>
    </div>
</div>

<script>
    function showErrors(errorsJson) {
        const errors = JSON.parse(errorsJson);
        let content = '';

        if (Array.isArray(errors)) {
            content = errors.join('\n');
        } else {
            content = errors;
        }

        document.getElementById('errorsContent').textContent = content;
        new bootstrap.Modal(document.getElementById('errorsModal')).show();
    }
</script>