<?php
// 404 Error Page
$title = 'Page Not Found - CODEDTECH POS';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h1 class="display-1 text-danger">404</h1>
                    <h2 class="card-title">Page Not Found</h2>
                    <p class="card-text">The page you are looking for does not exist or has been moved.</p>
                    <a href="/CODEDTECH_POS/dashboard" class="btn btn-primary">Go to Dashboard</a>
                    <a href="javascript:history.back()" class="btn btn-secondary ms-2">Go Back</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>