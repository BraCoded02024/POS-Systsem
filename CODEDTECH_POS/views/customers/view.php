<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Customer Details</h1>
        <div>
            <a href="/CODEDTECH_POS/customers/edit/<?php echo $customer['id']; ?>" class="btn btn-warning me-2">
                <i class="bi bi-pencil"></i> Edit Customer
            </a>
            <a href="/CODEDTECH_POS/customers" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Customers
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4><?php echo safeHtml($customer['name']); ?></h4>
                            <p><strong>Status:</strong>
                                <span
                                    class="badge bg-<?php echo ($customer['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($customer['status'] ?? 'inactive'); ?>
                                </span>
                            </p>
                            <p><strong>Created:</strong> <?php echo formatDate($customer['created_at']); ?></p>
                            <p><strong>Last Updated:</strong> <?php echo formatDate($customer['updated_at']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($customer['email'])): ?>
                                <p><strong>Email:</strong> <a
                                        href="mailto:<?php echo safeHtml($customer['email']); ?>"><?php echo safeHtml($customer['email']); ?></a>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($customer['phone'])): ?>
                                <p><strong>Phone:</strong> <a
                                        href="tel:<?php echo safeHtml($customer['phone']); ?>"><?php echo safeHtml($customer['phone']); ?></a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($customer['address'])): ?>
                        <div class="mt-3">
                            <strong>Address:</strong>
                            <p><?php echo nl2br(safeHtml($customer['address'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Sales to this Customer -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Sales</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Get recent sales to this customer
                    global $conn;
                    $sql = "SELECT s.*, u.full_name as user_name
                            FROM sales s
                            LEFT JOIN users u ON s.user_id = u.id
                            WHERE s.customer_id = ?
                            ORDER BY s.created_at DESC
                            LIMIT 5";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $customer['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $sales = [];
                    while ($row = $result->fetch_assoc()) {
                        $sales[] = $row;
                    }
                    ?>

                    <?php if (empty($sales)): ?>
                        <p class="text-muted">No sales found for this customer.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Cashier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sales as $sale): ?>
                                        <tr>
                                            <td><?php echo safeHtml($sale['invoice_number']); ?></td>
                                            <td><?php echo formatDate($sale['created_at']); ?></td>
                                            <td><?php echo safeFormatCurrency($sale['total_amount']); ?></td>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo $sale['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                                    <?php echo ucfirst(safeHtml($sale['payment_status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo safeHtml($sale['user_name']); ?></td>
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
                    // Get total sales to this customer
                    $sql = "SELECT COUNT(*) as total_sales, SUM(total_amount) as total_amount
                            FROM sales
                            WHERE customer_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $customer['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $stats = $result->fetch_assoc();
                    ?>

                    <div class="text-center">
                        <h3 class="text-primary"><?php echo $stats['total_sales'] ?? 0; ?></h3>
                        <p class="mb-0">Total Sales</p>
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
                    <?php if (!empty($customer['email'])): ?>
                        <a href="mailto:<?php echo safeHtml($customer['email']); ?>"
                            class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-envelope"></i> Send Email
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($customer['phone'])): ?>
                        <a href="tel:<?php echo safeHtml($customer['phone']); ?>"
                            class="btn btn-outline-success w-100 mb-2">
                            <i class="bi bi-telephone"></i> Call Phone
                        </a>
                    <?php endif; ?>

                    <a href="/CODEDTECH_POS/sales/create?customer_id=<?php echo $customer['id']; ?>"
                        class="btn btn-outline-info w-100">
                        <i class="bi bi-plus-circle"></i> Create Sale
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>