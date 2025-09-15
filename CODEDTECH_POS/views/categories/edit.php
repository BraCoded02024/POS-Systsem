<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Category</h1>
        <div>
            <a href="/CODEDTECH_POS/categories/view/<?php echo $category['id']; ?>" class="btn btn-info me-2">
                <i class="bi bi-eye"></i> View Category
            </a>
            <a href="/CODEDTECH_POS/categories" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Category Information</h5>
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

                    <form method="post" action="/CODEDTECH_POS/categories/edit/<?php echo $category['id']; ?>">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           value="<?php echo isset($form_data['name']) ? htmlspecialchars($form_data['name']) : htmlspecialchars($category['name']); ?>"
                                           required maxlength="100">
                                    <div class="form-text">Enter a unique name for the category</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?php echo ((isset($form_data['status']) ? $form_data['status'] : $category['status']) == 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ((isset($form_data['status']) ? $form_data['status'] : $category['status']) == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                      maxlength="255"><?php echo isset($form_data['description']) ? htmlspecialchars($form_data['description']) : htmlspecialchars($category['description'] ?? ''); ?></textarea>
                            <div class="form-text">Optional description for the category</div>
                        </div>

                        <div class="mb-3">
                            <label for="parent_id" class="form-label">Parent Category</label>
                            <select class="form-select" id="parent_id" name="parent_id">
                                <option value="">No Parent Category</option>
                                <?php if (isset($categories) && !empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <?php if ($cat['id'] != $category['id']): // Prevent selecting self as parent ?>
                                            <option value="<?php echo $cat['id']; ?>" <?php echo ((isset($form_data['parent_id']) ? $form_data['parent_id'] : $category['parent_id']) == $cat['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div class="form-text">Select a parent category if this is a subcategory</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" id="sort_order" name="sort_order" min="0"
                                           value="<?php echo isset($form_data['sort_order']) ? htmlspecialchars($form_data['sort_order']) : htmlspecialchars($category['sort_order'] ?? '0'); ?>">
                                    <div class="form-text">Order for displaying categories (lower numbers appear first)</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color" class="form-label">Color</label>
                                    <input type="color" class="form-control form-control-color" id="color" name="color"
                                           value="<?php echo isset($form_data['color']) ? htmlspecialchars($form_data['color']) : htmlspecialchars($category['color'] ?? '#007bff'); ?>">
                                    <div class="form-text">Choose a color for this category</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/CODEDTECH_POS/categories" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Statistics -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Category Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-primary mb-1"><?php echo isset($stats['total_products']) ? $stats['total_products'] : '0'; ?></h4>
                                <small class="text-muted">Total Products</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-success mb-1"><?php echo isset($stats['active_products']) ? $stats['active_products'] : '0'; ?></h4>
                                <small class="text-muted">Active Products</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-info mb-1"><?php echo isset($stats['total_sales']) ? '$' . number_format($stats['total_sales'], 2) : '$0.00'; ?></h4>
                                <small class="text-muted">Total Sales</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-warning mb-1"><?php echo isset($stats['avg_price']) ? '$' . number_format($stats['avg_price'], 2) : '$0.00'; ?></h4>
                                <small class="text-muted">Avg Price</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php if (isset($recent_activity) && !empty($recent_activity)): ?>
                            <?php foreach ($recent_activity as $activity): ?>
                                <div class="timeline-item mb-3">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="timeline-content">
                                        <small class="text-muted"><?php echo formatDate($activity['created_at']); ?></small>
                                        <p class="mb-0"><?php echo htmlspecialchars($activity['description']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No recent activity found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-left: -30px;
    padding-left: 40px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content {
    margin-left: 10px;
}
</style>
