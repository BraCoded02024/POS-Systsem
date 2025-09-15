<?php
// Reports dashboard view
$title = 'Reports - CODEDTECH POS';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Reports Dashboard</h1>

            <div class="row">
                <!-- Sales Reports Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Sales Reports</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Generate detailed sales reports with various filters and date ranges.
                            </p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/reports/sales" class="text-decoration-none">• Sales
                                        Summary</a></li>
                                <li><a href="/CODEDTECH_POS/reports/product_sales" class="text-decoration-none">•
                                        Product Sales</a></li>
                                <li><a href="/CODEDTECH_POS/reports/exportSales" class="text-decoration-none">• Export
                                        Sales Data</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Financial Reports Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">Financial Reports</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">View financial performance and profitability reports.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/reports/profit" class="text-decoration-none">• Profit &
                                        Loss</a></li>
                                <li><a href="/CODEDTECH_POS/reports/expenses" class="text-decoration-none">• Expense
                                        Reports</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Inventory Reports Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">Inventory Reports</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Monitor inventory levels and stock movements.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/reports/inventory" class="text-decoration-none">• Inventory
                                        Status</a></li>
                                <li><a href="/CODEDTECH_POS/reports/exportInventory" class="text-decoration-none">•
                                        Export Inventory Data</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Customer Reports Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="card-title mb-0">Customer Reports</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Analyze customer purchasing patterns and loyalty.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/reports/customers" class="text-decoration-none">• Customer
                                        Analysis</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Supplier Reports Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="card-title mb-0">Supplier Reports</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Track supplier performance and purchase history.</p>
                            <ul class="list-unstyled">
                                <li><a href="/CODEDTECH_POS/reports/suppliers" class="text-decoration-none">• Supplier
                                        Analysis</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>