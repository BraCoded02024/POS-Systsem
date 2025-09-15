<div class="container-fluid dashboard-container">
    <h1 class="mb-4">Dashboard</h1>

    <!-- Stats Overview -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Today's Sales</h5>
                    <h2 class="card-text"><?php echo safeFormatCurrency($todaySales); ?></h2>
                    <p>Yesterday: <?php echo safeFormatCurrency($yesterdaySales); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Monthly Sales</h5>
                    <h2 class="card-text"><?php echo safeFormatCurrency($monthSales); ?></h2>
                    <p>Growth: <?php echo number_format($salesGrowth ?? 0, 2); ?>%</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Monthly Expenses</h5>
                    <h2 class="card-text"><?php echo safeFormatCurrency($monthExpenses); ?></h2>
                    <p>Today: <?php echo safeFormatCurrency($todayExpenses); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Monthly Profit</h5>
                    <h2 class="card-text"><?php echo safeFormatCurrency($monthProfit); ?></h2>
                    <p>Growth: <?php echo number_format($profitGrowth ?? 0, 2); ?>%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Overview -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <h2 class="card-text"><?php echo $totalProducts ?? 0; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Categories</h5>
                    <h2 class="card-text"><?php echo $totalCategories ?? 0; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Customers</h5>
                    <h2 class="card-text"><?php echo $totalCustomers ?? 0; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Suppliers</h5>
                    <h2 class="card-text"><?php echo $totalSuppliers ?? 0; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Tables -->
    <div class="row">
        <!-- Monthly Sales Chart -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Monthly Sales</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Top Selling Products</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Quantity Sold</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($topProducts)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No products sold yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($topProducts as $product): ?>
                                        <tr>
                                            <td><?php echo safeHtml($product['name']); ?></td>
                                            <td><?php echo safeHtml($product['category'], 'Uncategorized'); ?></td>
                                            <td><?php echo $product['quantity'] ?? 0; ?></td>
                                            <td>
                                                <?php echo safeFormatCurrency($product['revenue']); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Sales -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Recent Sales</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody> <?php if (empty($recentSales)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No sales recorded yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentSales as $sale): ?>
                                        <tr>
                                            <td><a href="/CODEDTECH_POS/sales/view/<?php echo $sale['id']; ?>">
                                                    <?php echo safeHtml($sale['invoice_number']); ?></a>
                                            </td>
                                            <td><?php echo safeHtml($sale['customer_name'], 'Walk-in Customer'); ?>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($sale['created_at'] ?? 'now')); ?></td>
                                            <td>
                                                <?php echo safeFormatCurrency($sale['total_amount']); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products to Restock -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Products to Restock</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Current Stock</th>
                                    <th>Reorder Level</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody> <?php if (empty($productsToRestock)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No products need restocking</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($productsToRestock as $product): ?>
                                        <tr>
                                            <td><?php echo safeHtml($product['name']); ?></td>
                                            <td><?php echo $product['quantity'] ?? 0; ?></td>
                                            <td>
                                                <?php echo $product['reorder_level'] ?? 0; ?>
                                            </td>
                                            <td>
                                                <a href="/CODEDTECH_POS/purchases/create?product_id=<?php echo $product['id']; ?>"
                                                    class="btn btn-sm btn-primary">Purchase</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Monthly Sales Chart
    document.addEventListener('DOMContentLoaded', function () {
        var ctx = document.getElementById('monthlySalesChart').getContext('2d');
        var monthlySalesData = <?php echo json_encode($monthlySalesData); ?>;

        var labels = monthlySalesData.map(function (item) {
            return item.month;
        });

        var data = monthlySalesData.map(function (item) {
            return item.sales;
        });

        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Sales',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>