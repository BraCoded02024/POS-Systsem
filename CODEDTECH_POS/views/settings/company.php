<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Company Settings</h1>
        <a href="/CODEDTECH_POS/settings" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Settings
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Company Information</h5>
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

                    <form method="post" action="/CODEDTECH_POS/settings/company">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="company_name" class="form-label">Company Name</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name"
                                        value="<?php echo isset($settings['company_name']) ? htmlspecialchars($settings['company_name']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="company_email" class="form-label">Company Email</label>
                                    <input type="email" class="form-control" id="company_email" name="company_email"
                                        value="<?php echo isset($settings['company_email']) ? htmlspecialchars($settings['company_email']) : ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="company_phone" class="form-label">Company Phone</label>
                                    <input type="text" class="form-control" id="company_phone" name="company_phone"
                                        value="<?php echo isset($settings['company_phone']) ? htmlspecialchars($settings['company_phone']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="company_website" class="form-label">Company Website</label>
                                    <input type="url" class="form-control" id="company_website" name="company_website"
                                        value="<?php echo isset($settings['company_website']) ? htmlspecialchars($settings['company_website']) : ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="company_address" class="form-label">Company Address</label>
                            <textarea class="form-control" id="company_address" name="company_address"
                                rows="3"><?php echo isset($settings['company_address']) ? htmlspecialchars($settings['company_address']) : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="invoice_footer" class="form-label">Invoice Footer</label>
                            <textarea class="form-control" id="invoice_footer" name="invoice_footer"
                                rows="2"><?php echo isset($settings['invoice_footer']) ? htmlspecialchars($settings['invoice_footer']) : ''; ?></textarea>
                            <div class="form-text">This text will appear at the bottom of invoices</div>
                        </div>

                        <div class="mb-3">
                            <label for="receipt_footer" class="form-label">Receipt Footer</label>
                            <textarea class="form-control" id="receipt_footer" name="receipt_footer"
                                rows="2"><?php echo isset($settings['receipt_footer']) ? htmlspecialchars($settings['receipt_footer']) : ''; ?></textarea>
                            <div class="form-text">This text will appear at the bottom of receipts</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Save Company Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Help</h5>
                </div>
                <div class="card-body">
                    <h6>Company Information</h6>
                    <p class="text-muted small">Configure your company details that will appear on invoices, receipts,
                        and reports.</p>

                    <h6>Footer Text</h6>
                    <p class="text-muted small">The footer text will be displayed at the bottom of all generated
                        documents.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">