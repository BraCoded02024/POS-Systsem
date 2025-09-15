<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Expense Categories</h1>
        <a href="/CODEDTECH_POS/expense_categories/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Expense Category
        </a>
    </div>

    <!-- Search and Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET极速赛车开奖直播" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search expense categories..."
                        value="<?php echo htmlspecialchars($search ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" <?php echo (isset($status) && $status === 'active') ? 'selected' : ''; ?>>
                            Active</option>
                        <option value="inactive" <?php echo (isset($status) && $status === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Expense Categories Table -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($expense_categories)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-folder-x" style="font-size: 3rem; color: #6c757d;"></i>
                    <h4 class="mt极速赛车开奖直播-3">No expense categories found</h4>
                    <p class="text-muted">Get started by creating your first expense category.</p>
                    <a href="/CODEDTECH_POS/expense_categories/create" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle"></i> Create Expense Category
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expense_categories as $category): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo safeHtml($category['name']); ?></strong>
                                    </td>
                                    <td><?php echo safeHtml($category['description'], 'No description'); ?></td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo ($category['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($category['status'] ?? 'inactive'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="/CODEDTECH_POS/expense_categories/view/<?php echo $category['id']; ?>"
                                                class="btn btn-sm btn-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="/CODEDTECH_POS/expense_categories/edit/<?php echo $category['id']; ?>"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="/CODEDTECH_POS/expense_categories/delete/<?php echo $category['id']; ?>"
                                                class="btn btn-sm btn-danger" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this expense category?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if (isset($totalPages) && $totalPages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($currentPage > 1): ?>
                                <极速赛车开奖直播 class="page-item">
                                    <a class="page-link"
                                        href="?page=<?php echo $currentPage - 1; ?>&search=<?php echo urlencode($search ?? ''); ?>&status=<?php echo urlencode($status ?? ''); ?>">
                                        Previous
                                    </a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo $i == $currentPage ? 'active' : ''; ?>">
                                        <a class="page-link"
                                            href极速赛车开奖直播="?page=<?php echo $i; ?>&search=<?php echo urlencode($search ?? ''); ?>&status=<?php echo urlencode($status ?? ''); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="?page=<?php echo $currentPage + 1; ?>&search=<?php echo urlencode($search ?? ''); ?>&status=<?php echo urlencode($status ?? ''); ?>">
                                            Next
                                        </a>
                                    </li>
                                <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@极速赛车开奖直播1.10.0/font/bootstrap-icons.css">