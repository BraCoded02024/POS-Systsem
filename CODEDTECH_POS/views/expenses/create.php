<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create Expense</h1>
        <a href="/CODEDTECH_POS/expenses" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Expenses
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Expense Information</h5>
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

                    <form method="post" action="/CODEDTECH_POS/expenses/create">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expense_category_id" class="form-label">Expense Category <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="expense_category_id" name="expense_category_id"
                                        required>
                                        <option value="">Select Category</option>
                                        <?php if (isset($expense_categories) && !empty($expense_categories)): ?>
                                            <?php foreach ($expense_categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>" <?php echo (isset($form_data['expense_category_id']) && $form_data['expense_category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($category['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="amount" name="amount" step="0.01"
                                        min="0.01"
                                        value="<?php echo isset($form_data['amount']) ? htmlspecialchars($form_data['amount']) : ''; ?>"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expense_date" class="form-label">Expense Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="expense_date" name="expense_date"
                                        value="<?php echo isset($form_data['expense_date']) ? htmlspecialchars($form_data['expense_date']) : date('Y-m-d'); ?>"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Payment Method <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="cash" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] == 'cash') ? 'selected' : ''; ?>>Cash</option>
                                        <option value="bank_transfer" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] == 'bank_transfer') ? 'selected' : ''; ?>>Bank
                                            Transfer</option>
                                        <option value="credit_card" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] == 'credit_card') ? 'selected' : ''; ?>>Credit
                                            Card</option>
                                        <option value="debit_card" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] == 'debit_card') ? 'selected' : ''; ?>>Debit Card
                                        </option>
                                        <option value="check" <?php echo (isset($form_data['payment_method']) && $form_data['payment_method'] == 'check') ? 'selected' : ''; ?>>Check</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                required><?php echo isset($form_data['description']) ? htmlspecialchars($form_data['description']) : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="reference_number" class="form-label">Reference Number</label>
                            <input type="text" class="form-control" id="reference_number" name="reference_number"
                                value="<?php echo isset($form_data['reference_number']) ? htmlspecialchars($form_data['reference_number']) : ''; ?>">
                            <div class="form-text">Optional reference number for tracking</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/CODEDTECH_POS/expenses" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Create Expense
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">