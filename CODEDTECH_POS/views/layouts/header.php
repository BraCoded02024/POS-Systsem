<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CODEDTECH POS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/CODEDTECH_POS/assets/css/style.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container-fluid">
        <header>
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
                <div class="container-fluid">
                    <a class="navbar-brand" href="/CODEDTECH_POS/">CODEDTECH POS</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/dashboard">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/pos">Point of Sale</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/products">Products</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/categories">Categories</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/sales">Sales</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/customers">Customers</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/suppliers">Suppliers</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/expenses">Expenses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/reports">Reports</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/users">Users</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/CODEDTECH_POS/settings">Settings</a>
                            </li>
                        </ul>
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Account'; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="/CODEDTECH_POS/users/profile">Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="/CODEDTECH_POS/auth/logout">Logout</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <main>