<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Import Suppliers</h1>
        <a href="/CODEDTECH_POS/suppliers" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Suppliers
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">CSV Import</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Select CSV File</label>
                            <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv"
                                required>
                            <div class="form-text">
                                Upload a CSV file with supplier data. The file should contain columns: name, email,
                                phone, address, status
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="skip_duplicates" id="skip_duplicates"
                                    class="form-check-input" checked>
                                <label for="skip_duplicates" class="form-check-label">
                                    Skip duplicate suppliers (based on name)
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="update_existing" id="update_existing"
                                    class="form-check-input">
                                <label for="update_existing" class="form-check-label">
                                    Update existing suppliers with same name
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-upload"></i> Import Suppliers
                        </button>
                    </form>
                </div>
            </div>

            <!-- CSV Format Example -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">CSV Format Example</h5>
                </div>
                <div class="card-body">
                    <p>Your CSV file should have the following columns:</p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>name</th>
                                    <th>email</th>
                                    <th>phone</th>
                                    <th>address</th>
                                    <th>status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>ABC Supplies Inc.</td>
                                    <td>contact@abc.com</td>
                                    <td>+1234567890</td>
                                    <td>123 Main St, City, State 12345</td>
                                    <td>active</td>
                                </tr>
                                <tr>
                                    <td>XYZ Distributors</td>
                                    <td>sales@xyz.com</td>
                                    <td>+0987654321</td>
                                    <td>456 Oak Ave, Town, State 67890</td>
                                    <td>active</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info">
                        <strong>Notes:</strong>
                        <ul class="mb-0">
                            <li>The first row should contain column headers</li>
                            <li>Status should be either "active" or "inactive"</li>
                            <li>Email and phone are optional fields</li>
                            <li>Address can span multiple lines if enclosed in quotes</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Import Guidelines -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Import Guidelines</h5>
                </div>
                <div class="card-body">
                    <h6>Before Importing:</h6>
                    <ul>
                        <li>Ensure your CSV file is properly formatted</li>
                        <li>Check that all required fields are present</li>
                        <li>Verify email addresses are valid</li>
                        <li>Make sure phone numbers are in correct format</li>
                    </ul>

                    <h6>Import Options:</h6>
                    <ul>
                        <li><strong>Skip Duplicates:</strong> Prevents importing suppliers with names that already exist
                        </li>
                        <li><strong>Update Existing:</strong> Updates existing suppliers instead of skipping them</li>
                    </ul>

                    <div class="alert alert-warning">
                        <small><strong>Warning:</strong> This action cannot be undone. Make sure to backup your data
                            before importing.</small>
                    </div>
                </div>
            </div>

            <!-- Recent Imports -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Import History</h5>
                </div>
                <div class="card-body">
                    <?php
                    // This would typically show recent import history
                    // For now, just show a placeholder
                    ?>
                    <p class="text-muted">No recent imports found.</p>
                    <small class="text-muted">Import history will be shown here after successful imports.</small>
                </div>
            </div>
        </div>
    </div>
</div>