<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Supplier</h1>
        <div>
            <a href="/CODEDTECH_POS/suppliers/view/<?php echo $supplier['id']; ?>" class="btn btn-info me-2">
                <i class="bi bi-eye"></i> View Supplier
            </a>
            <a href="/CODEDTECH_POS/suppliers" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Suppliers
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Supplier Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Company Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="<?php echo safeHtml($form_data['name'] ?? $supplier['name']); ?>"
                                        required>
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['name']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        value="<?php echo safeHtml($form_data['email'] ?? $supplier['email']); ?>">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['email']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" name="phone" id="phone" class="form-control"
                                        value="<?php echo safeHtml($form_data['phone'] ?? $supplier['phone']); ?>">
                                    <?php if (isset($errors['phone'])): ?>
                                        <div class="text-danger small"><?php echo safeHtml($errors['phone']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span
                                            class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="active" <?php echo ((isset($form_data['status']) && $form_data['status'] === 'active') || $supplier['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ((isset($form_data['status']) && $form_data['status'] === 'inactive') || $supplier['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea name="address" id="address" class="form-control"
                                        rows="4"><?php echo safeHtml($form_data['address'] ?? $supplier['address']); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Supplier Stats (Read-only) -->
                        <div class="mt-4">
                            <h6>Supplier Statistics</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <?php
                                            global $conn;
                                            $sql = "SELECT COUNT(*) as total_purchases FROM purchases WHERE supplier_id = ?";
                                            $stmt = $conn->prepare($sql);
                                            $stmt->bind_param("i", $supplier['id']);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            $stats = $result->fetch_assoc();
                                            ?>
                                            <h4 class="text-primary"><?php echo $stats['total_purchases'] ?? 0; ?></h4>
                                            <small class="text-muted">Total Purchases</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <?php
                                            $sql = "SELECT SUM(total_amount) as total_amount FROM purchases WHERE supplier_id = ?";
                                            $stmt = $conn->prepare($sql);
                                            $stmt->bind_param("i", $supplier['id']);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            $stats = $result->fetch_assoc();
                                            ?>
                                            <h4 class="text-success">
                                                <?php echo safeFormatCurrency($stats['total_amount'] ?? 0); ?></h4>
                                            <small class="text-muted">Total Amount</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h4 class="text-info">
                                                <?php echo formatDate($supplier['created_at'], 'M Y'); ?></h4>
                                            <small class="text-muted">Member Since</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Update Supplier
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>