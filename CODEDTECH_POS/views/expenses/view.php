<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Expense Details</h1>
        <a href="/CODEDTECH_POS/expenses" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Expenses
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Description:</strong> <?php echo safeHtml($expense['description']); ?></p>
                    <p><strong>Category:</strong> <?php echo safeHtml($expense['category_name']); ?></p>
                    <p><strong>Amount:</strong> <?php echo safeFormatCurrency($expense['amount']); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Date:</strong> <?php echo formatDate($expense['expense_date']); ?></p>
                    <p><strong>User:</strong> <?php echo safeHtml($expense['user_name']); ?></p>
                    <p><strong>Created:</strong> <?php echo formatDate($expense['created_at']); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>