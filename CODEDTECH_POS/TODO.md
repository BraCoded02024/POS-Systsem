# TODO List

## Completed Tasks
- [x] Fix PHP warning "Undefined array key 'contact_person'" in suppliers/index.php
  - Removed Contact Person column from suppliers table view
  - Updated both table header and body to remove contact_person references
  - Issue resolved: contact_person field doesn't exist in database schema

## Pending Tasks
- [ ] Test suppliers page to confirm no more warnings
- [ ] If contact_person feature is needed, add to database schema and forms

## Missing View Files (Critical for Application Functionality)
### Auth Views
- [x] views/auth/register.php
- [x] views/auth/forgot_password.php
- [x] views/auth/reset_password.php
- [x] views/auth/profile.php

### Purchases Views
- [x] views/purchases/create.php
- [x] views/purchases/edit.php

### Users Views
- [x] views/users/view.php
- [x] views/users/create.php
- [x] views/users/edit.php
- [x] views/users/profile.php

### Settings Views
- [x] views/settings/company.php
- [x] views/settings/system.php

### Expenses Views
- [x] views/expenses/create.php
- [x] views/expenses/edit.php
- [x] views/expenses/report.php

### Products Views
- [x] views/products/barcode.php
- [x] views/products/import.php

### Reports Views
- [x] views/reports/sales.php
- [x] views/reports/product_sales.php
- [x] views/reports/expenses.php
- [x] views/reports/profit.php
- [x] views/reports/inventory.php
- [x] views/reports/customers.php
- [x] views/reports/suppliers.php

### Customers Views
- [x] views/customers/import.php

### Categories Views
- [x] views/categories/view.php
- [x] views/categories/create.php
- [x] views/categories/edit.php

## Debug and Testing
- [ ] Test debug logging in render method
- [ ] Verify all view files are accessible
- [ ] Test all controller actions that render views
