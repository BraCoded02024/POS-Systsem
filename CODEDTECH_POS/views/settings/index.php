<?php
// Settings dashboard view
$title = 'Settings - CODEDTECH POS';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">System Settings</h1>

            <div class="row">
                <!-- General Settings Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">General Settings</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Configure basic system settings and preferences.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/settings/company" class="text-decoration-none">• Company
                                        Information</a></li>
                                <li><a href="/CODEDTECH_POS/settings/system" class="text-decoration-none">• System
                                        Configuration</a></li>
                                <li><a href="/CODEDTECH_POS/settings" class="text-decoration-none">• Application
                                        Settings</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Data Management Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">Data Management</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Manage your data and perform system maintenance.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/settings/backup" class="text-decoration-none">• Database
                                        Backu/p</a></li>
                                <li><a href="/CODEDTECH_POS/export" class="text-decoration-none">• Data Export</a></li>
                                <li><a href="#" class="text-decoration-none">• System Logs</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- User Management Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">User Management</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Manage user accounts and permissions.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/users" class="text-decoration-none">• User Accounts</a></li>
                                <li><a href="/CODEDTECH_POS/users/profile" class="text-decoration-none">• My Profile</a>
                                </li>
                                <li><a href="#" class="text-decoration-none">• Role Management</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Appearance Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="card-title mb-0">Appearance</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Customize the look and feel of your POS system.</p>
                            <ul class="list-unstyled">
                                <li><a href="#" class="text-decoration-none">• Theme Settings</a></li>
                                <li><a href="#" class="text-decoration-none">• Receipt Templates</a></li>
                                <li><a href="#" class="text-decoration-none">• UI Preferences</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Integration Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="card-title mb-0">Integrations</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Connect with external services and APIs.</p>
                            <ul class="list-unstyled">
                                <li><a href="#" class="text-decoration-none">• Payment Gateways</a></li>
                                <li><a href="#" class="text-decoration-none">• Accounting Software</a></li>
                                <li><a href="#" class="text-decoration-none">• E-commerce Platforms</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- System Info Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white">
                            <h5 class="card-title mb-0">System Information</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">View system status and technical information.</p>
                            <ul class="list-unstyled">
                                <li><a href="#" class="text-decoration-none">• System Status</a></li>
                                <li><a href="#" class="text-decoration-none">• Version Information</a></li>
                                <li><a href="#" class="text-decoration-none">• Server Details</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Settings Form -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Quick Settings</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="/CODEDTECH_POS/settings">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="company_name" class="form-label">Company Name</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name"
                                        value="<?php echo safeHtml($settings['company_name'] ?? 'CODEDTECH POS'); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="currency" class="form-label">Currency</label>
                                    <select class="form-select" id="currency" name="currency">
                                        <option value="USD" <?php echo ($settings['currency'] ?? 'USD') === 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                                        <option value="EUR" <?php echo ($settings['currency'] ?? 'USD') === 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                                        <option value="GBP" <?php echo ($settings['currency'] ?? 'USD') === 'GBP' ? 'selected' : ''; ?>>GBP (£)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tax_rate" class="form-label">Default Tax Rate (%)</label>
                                    <input type="number" class="form-control" id="tax_rate" name="tax_rate"
                                        value="<?php echo htmlspecialchars($settings['tax_rate'] ?? '0'); ?>"
                                        step="0.01" min="0" max="100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pagination_limit" class="form-label">Items Per Page</label>
                                    <input type="number" class="form-control" id="pagination_limit"
                                        name="pagination_limit"
                                        value="<?php echo htmlspecialchars($settings['pagination_limit'] ?? '10'); ?>"
                                        min="5" max="100">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>