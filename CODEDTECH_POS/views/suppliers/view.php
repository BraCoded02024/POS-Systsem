<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Supplier Details</h1>
        <div>
            <a href="/CODEDTECH_POS/suppliers/edit/<?php echo $supplier['id']; ?>" class="btn btn-warning me-2">
                <i class="bi bi-pencil"></i> Edit Supplier
            </a>
            <a href="/CODEDTECH_POS/suppliers" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Suppliers
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Supplier Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4><?php echo safeHtml($supplier['name']); ?></h4>
                            <p><strong>Status:</strong>
                                <span
                                    class="badge bg-<?php echo ($supplier['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($supplier['status'] ?? 'inactive'); ?>
                                </span>
                            </p>
                            <p><strong>Created:</strong> <?php echo formatDate($supplier['created_at']); ?></p>
                            <p><strong>Last Updated:</strong> <?php echo formatDate($supplier['updated_at']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($supplier['email'])): ?>
                                <p><strong>Email:</strong> <a
                                        href="mailto:<?php echo safeHtml($supplier['email']); ?>"><?php echo safeHtml($supplier['email']); ?></a>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($supplier['phone'])): ?>
                                <p><strong>Phone:</strong> <a
                                        href="tel:<?php echo safeHtml($supplier['phone']); ?>"><?php echo safeHtml($supplier['phone']); ?></a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($supplier['address'])): ?>
                        <div class="mt-3">
                            <strong>Address:</strong>
                            <p><?php echo nl2br(safeHtml($supplier['address'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Purchases from this Supplier -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Purchases</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Get recent purchases from this supplier
                    global $conn;
                    $sql = "SELECT p.*, u.full_name as user_name
                            FROM purchases p
                            LEFT JOIN users u ON p.user_id = u.id
                            WHERE p.supplier_id = ?
                            ORDER BY p.created_at DESC
                            LIMIT 5";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $supplier['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $purchases = [];
                    while ($row = $result->fetch_assoc()) {
                        $purchases[] = $row;
                    }
                    ?>

                    <?php if (empty($purchases)): ?>
                        <p class="text-muted">No purchases found for this supplier.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Reference</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($purchases as $purchase): ?>
                                        <tr>
                                            <td><?php echo safeHtml($purchase['reference_number']); ?></td>
                                            <td><?php echo formatDate($purchase['created_at']); ?></td>
                                            <td><?php echo safeFormatCurrency($purchase['total_amount']); ?></td>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo $purchase['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                                    <?php echo ucfirst(safeHtml($purchase['payment_status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo safeHtml($purchase['user_name']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Quick Stats -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Stats</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Get total purchases from this supplier
                    $sql = "SELECT COUNT(*) as total_purchases, SUM(total_amount) as total_amount
                            FROM purchases
                            WHERE supplier_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $supplier['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $stats = $result->fetch_assoc();
                    ?>

                    <div class="text-center">
                        <h3 class="text-primary"><?php echo $stats['total_purchases'] ?? 0; ?></h3>
                        <p class="mb-0">Total Purchases</p>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h4 class="text-success"><?php echo safeFormatCurrency($stats['total_amount'] ?? 0); ?></h4>
                        <p class="mb-0">Total Amount</p>
                    </div>
                </div>
            </div>

            <!-- Contact Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Contact Actions</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($supplier['email'])): ?>
                        <a href="mailto:<?php echo safeHtml($supplier['email']); ?>"
                            class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-envelope"></i> Send Email
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($supplier['phone'])): ?>
                        <a href="tel:<?php echo safeHtml($supplier['phone']); ?>"
                            class="btn btn-outline-success w-100 mb-2">
                            <i class="bi bi-telephone"></i> Call Phone
                        </a>
                    <?php endif; ?>

                    <a href="/CODEDTECH_POS/purchases/create?supplier_id=<?php echo $supplier['id']; ?>"
                        class="btn btn-outline-info w-100">
                        <i class="bi bi-plus-circle"></i> Create Purchase
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>