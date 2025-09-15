<?php
// Dashboard controller

require_once __DIR__ . '/base_controller.php';

class DashboardController extends BaseController
{
    /**
     * Index action
     */
    public function index()
    {
        // Get current user
        $user = getCurrentUser();

        // Get today's date
        $today = date('Y-m-d');

        // Get yesterday's date
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        // Get current month start and end dates
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        // Get previous month start and end dates
        $prevMonthStart = date('Y-m-01', strtotime('-1 month'));
        $prevMonthEnd = date('Y-m-t', strtotime('-1 month'));

        // Get sales statistics
        $todaySales = calculateTotalSales($today, $today);
        $yesterdaySales = calculateTotalSales($yesterday, $yesterday);
        $monthSales = calculateTotalSales($monthStart, $monthEnd);
        $prevMonthSales = calculateTotalSales($prevMonthStart, $prevMonthEnd);

        // Calculate sales growth
        $salesGrowth = 0;
        if ($prevMonthSales > 0) {
            $salesGrowth = (($monthSales - $prevMonthSales) / $prevMonthSales) * 100;
        }

        // Get expenses statistics
        $todayExpenses = calculateTotalExpenses($today, $today);
        $yesterdayExpenses = calculateTotalExpenses($yesterday, $yesterday);
        $monthExpenses = calculateTotalExpenses($monthStart, $monthEnd);
        $prevMonthExpenses = calculateTotalExpenses($prevMonthStart, $prevMonthEnd);

        // Calculate profit
        $todayProfit = $todaySales - $todayExpenses;
        $yesterdayProfit = $yesterdaySales - $yesterdayExpenses;
        $monthProfit = $monthSales - $monthExpenses;
        $prevMonthProfit = $prevMonthSales - $prevMonthExpenses;

        // Calculate profit growth
        $profitGrowth = 0;
        if ($prevMonthProfit > 0) {
            $profitGrowth = (($monthProfit - $prevMonthProfit) / $prevMonthProfit) * 100;
        }

        // Get top selling products
        $topProducts = getTopSellingProducts(5);

        // Get recent sales
        $recentSales = getRecentSales(5);

        // Get products that need to be restocked
        $productsToRestock = getProductsToRestock();

        // Get total number of products
        $sql = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
        $result = $this->conn->query($sql);
        $totalProducts = 0;
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $totalProducts = $row['total'];
        }

        // Get total number of categories
        $sql = "SELECT COUNT(*) as total FROM categories WHERE status = 'active'";
        $result = $this->conn->query($sql);
        $totalCategories = 0;
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $totalCategories = $row['total'];
        }

        // Get total number of customers
        $sql = "SELECT COUNT(*) as total FROM customers WHERE status = 'active'";
        $result = $this->conn->query($sql);
        $totalCustomers = 0;
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $totalCustomers = $row['total'];
        }

        // Get total number of suppliers
        $sql = "SELECT COUNT(*) as total FROM suppliers WHERE status = 'active'";
        $result = $this->conn->query($sql);
        $totalSuppliers = 0;
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $totalSuppliers = $row['total'];
        }

        // Get total number of users
        $sql = "SELECT COUNT(*) as total FROM users WHERE status = 'active'";
        $result = $this->conn->query($sql);
        $totalUsers = 0;
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $totalUsers = $row['total'];
        }

        // Get monthly sales data for chart
        $monthlySalesData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $monthStart = date('Y-m-01', strtotime("-$i months"));
            $monthEnd = date('Y-m-t', strtotime("-$i months"));
            $monthName = date('M', strtotime("-$i months"));

            $monthlySales = calculateTotalSales($monthStart, $monthEnd);
            $monthlySalesData[] = [
                'month' => $monthName,
                'sales' => $monthlySales
            ];
        }

        // Set view data
        $this->set('user', $user);
        $this->set('todaySales', $todaySales);
        $this->set('yesterdaySales', $yesterdaySales);
        $this->set('monthSales', $monthSales);
        $this->set('prevMonthSales', $prevMonthSales);
        $this->set('salesGrowth', $salesGrowth);
        $this->set('todayExpenses', $todayExpenses);
        $this->set('yesterdayExpenses', $yesterdayExpenses);
        $this->set('monthExpenses', $monthExpenses);
        $this->set('prevMonthExpenses', $prevMonthExpenses);
        $this->set('todayProfit', $todayProfit);
        $this->set('yesterdayProfit', $yesterdayProfit);
        $this->set('monthProfit', $monthProfit);
        $this->set('prevMonthProfit', $prevMonthProfit);
        $this->set('profitGrowth', $profitGrowth);
        $this->set('topProducts', $topProducts);
        $this->set('recentSales', $recentSales);
        $this->set('productsToRestock', $productsToRestock);
        $this->set('totalProducts', $totalProducts);
        $this->set('totalCategories', $totalCategories);
        $this->set('totalCustomers', $totalCustomers);
        $this->set('totalSuppliers', $totalSuppliers);
        $this->set('totalUsers', $totalUsers);
        $this->set('monthlySalesData', $monthlySalesData);

        // Render dashboard view
        $this->render('dashboard/index');
    }
}
?>