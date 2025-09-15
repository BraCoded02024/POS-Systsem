<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Product Details</h1>
        <div>
            <a href="/CODEDTECH_POS/products/edit/<?php echo $product['id']; ?>" class="btn btn-warning me-2">
                <i class="bi bi-pencil"></i> Edit Product
            </a>
            <a href="/CODEDTECH_POS/products" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Product Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4><?php echo safeHtml($product['name']); ?></h4>
                            <p><strong>Barcode:</strong> <?php echo safeHtml($product['barcode'] ?? 'N/A'); ?></p>
                            <p><strong>Category:</strong> <?php echo safeHtml($product['category_name']); ?></p>
                            <p><strong>Status:</strong>
                                <span
                                    class="badge bg-<?php echo ($product['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($product['status'] ?? 'inactive'); ?>
                                </span>
                            </p>
                            <p><strong>Created:</strong> <?php echo formatDate($product['created_at']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Buying Price:</strong>
                                <?php echo safeFormatCurrency($product['buying_price']); ?></p>
                            <p><strong>Selling Price:</strong>
                                <?php echo safeFormatCurrency($product['selling_price']); ?></p>
                            <p><strong>Current Stock:</strong>
                                <span
                                    class="badge bg-<?php echo ($product['quantity'] ?? 0) > 0 ? 'success' : 'danger'; ?>">
                                    <?php echo safeHtml($product['quantity'] ?? 0); ?> units
                                </span>
                            </p>
                            <p><strong>Min Stock Level:</strong>
                                <?php echo safeHtml($product['min_stock_level'] ?? 0); ?> units</p>
                        </div>
                    </div>

                    <?php if (!empty($product['description'])): ?>
                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p><?php echo nl2br(safeHtml($product['description'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Stock History -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Stock Movements</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Get recent stock movements for this product
                    global $conn;
                    $sql = "SELECT 'sale' as type, si.quantity, s.created_at, s.invoice_number as reference, u.full_name as user_name
                            FROM sale_items si
                            JOIN sales s ON si.sale_id = s.id
                            LEFT JOIN users u ON s.user_id = u.id
                            WHERE si.product_id = ?
                            UNION ALL
                            SELECT 'purchase' as type, pi.quantity, p.created_at, p.reference_number as reference, u.full_name as user_name
                            FROM purchase_items pi
                            JOIN purchases p ON pi.purchase_id = p.id
                            LEFT JOIN users u ON p.user_id = u.id
                            WHERE pi.product_id = ?
                            ORDER BY created_at DESC
                            LIMIT 10";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ii", $product['id'], $product['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $movements = [];
                    while ($row = $result->fetch_assoc()) {
                        $movements[] = $row;
                    }
                    ?>

                    <?php if (empty($movements)): ?>
                        <p class="text-muted">No stock movements found for this product.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>Reference</th>
                                        <th>Date</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($movements as $movement): ?>
                                        <tr>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo $movement['type'] === 'sale' ? 'danger' : 'success'; ?>">
                                                    <?php echo ucfirst(safeHtml($movement['type'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo safeHtml($movement['quantity']); ?></td>
                                            <td><?php echo safeHtml($movement['reference']); ?></td>
                                            <td><?php echo formatDate($movement['created_at']); ?></td>
                                            <td><?php echo safeHtml($movement['user_name']); ?></td>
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
                    // Get product statistics
                    $sql = "SELECT
                            SUM(CASE WHEN si.sale_id IS NOT NULL THEN si.quantity ELSE 0 END) as total_sold,
                            SUM(CASE WHEN pi.purchase_id IS NOT NULL THEN pi.quantity ELSE 0 END) as total_purchased
                            FROM products p
                            LEFT JOIN sale_items si ON p.id = si.product_id
                            LEFT JOIN purchase_items pi ON p.id = pi.product_id
                            WHERE p.id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $product['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $stats = $result->fetch_assoc();
                    ?>

                    <div class="text-center mb-3">
                        <h3 class="text-primary">
                            <?php echo ($stats['total_sold'] ?? 0) - ($stats['total_purchased'] ?? 0); ?></h3>
                        <p class="mb-0">Net Movement</p>
                    </div>

                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="text-success"><?php echo $stats['total_purchased'] ?? 0; ?></h5>
                            <small class="text-muted">Purchased</small>
                        </div>
                        <div class="col-6">
                            <h5 class="text-danger"><?php echo $stats['total_sold'] ?? 0; ?></h5>
                            <small class="text-muted">Sold</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Alert -->
            <?php if (($product['quantity'] ?? 0) <= ($product['min_stock_level'] ?? 0)): ?>
                <div class="card mt-4 border-warning">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-exclamation-triangle"></i> Low Stock Alert
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">This product is running low on stock. Consider reordering.</p>
                        <a href="/CODEDTECH_POS/purchases/create?product_id=<?php echo $product['id']; ?>"
                            class="btn btn-warning mt-2">
                            <i class="bi bi-plus-circle"></i> Create Purchase Order
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="/CODEDTECH_POS/sales/create?product_id=<?php echo $product['id']; ?>"
                        class="btn btn-outline-success w-100 mb-2">
                        <i class="bi bi-cart-plus"></i> Quick Sale
                    </a>
                    <a href="/CODEDTECH_POS/purchases/create?product_id=<?php echo $product['id']; ?>"
                        class="btn btn-outline-primary w-100">
                        <i class="bi bi-box-seam"></i> Restock Product
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>