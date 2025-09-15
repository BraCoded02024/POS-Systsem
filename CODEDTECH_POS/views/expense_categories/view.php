<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Expense Category Details</h1>
        <a href="/CODEDTECH_POS/expense_categories" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Categories
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h4><?php echo safeHtml($category['name']); ?></h4>
                    <p><strong>Status:</strong>
                        <span
                            class="badge bg-<?php echo ($category['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                            <?php echo ucfirst($category['status'] ?? 'inactive'); ?>
                        </span>
                    </p>
                    <p><strong>Created:</strong> <?php echo formatDate($category['created_at']); ?></p>
                </div>
                <div class="col-md-6">
                    <?php if (!empty($category['description'])): ?>
                        <p><strong>Description:</strong> <?php echo safeHtml($category['description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>