-- CODEDTECH POS System - Sample Data
-- This file contains comprehensive sample data for testing all functionalities

-- Clear existing data (optional - use with caution)
-- DELETE FROM `expenses`;
-- DELETE FROM `purchase_items`;
-- DELETE FROM `purchases`;
-- DELETE FROM `sale_items`;
-- DELETE FROM `sales`;
-- DELETE FROM `products`;
-- DELETE FROM `categories`;
-- DELETE FROM `customers`;
-- DELETE FROM `suppliers`;
-- DELETE FROM `users` WHERE `username` != 'admin';

-- Sample Users
INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `status`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@codedtech.com', 'System Administrator', 'admin', 'active'),
('manager1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager@codedtech.com', 'Store Manager', 'manager', 'active'),
('cashier1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier1@codedtech.com', 'John Cashier', 'cashier', 'active'),
('cashier2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier2@codedtech.com', 'Sarah Sales', 'cashier', 'active');

-- Sample Categories
INSERT INTO `categories` (`name`, `description`, `status`) VALUES
('Electronics', 'Electronic devices and gadgets', 'active'),
('Clothing', 'Fashion and apparel', 'active'),
('Groceries', 'Food and household items', 'active'),
('Books', 'Educational and entertainment books', 'active'),
('Sports', 'Sports equipment and accessories', 'active'),
('Home & Garden', 'Home improvement and gardening supplies', 'active');

-- Sample Products
INSERT INTO `products` (`category_id`, `name`, `description`, `barcode`, `cost_price`, `selling_price`, `quantity`, `reorder_level`, `status`) VALUES
(1, 'Smartphone X', 'Latest smartphone with 6.5" display', '1234567890123', 450.00, 699.99, 25, 5, 'active'),
(1, 'Wireless Earbuds', 'Bluetooth wireless earbuds with noise cancellation', '1234567890124', 35.00, 79.99, 50, 10, 'active'),
(1, 'Laptop Pro', '15" business laptop with 16GB RAM', '1234567890125', 800.00, 1299.99, 15, 3, 'active'),
(2, 'Cotton T-Shirt', '100% cotton crew neck t-shirt', '1234567890126', 8.00, 19.99, 100, 20, 'active'),
(2, 'Denim Jeans', 'Classic blue denim jeans', '1234567890127', 25.00, 59.99, 75, 15, 'active'),
(2, 'Winter Jacket', 'Warm winter jacket with hood', '1234567890128', 45.00, 99.99, 30, 5, 'active'),
(3, 'Organic Milk', '1L organic fresh milk', '1234567890129', 1.50, 3.99, 200, 50, 'active'),
(3, 'Whole Wheat Bread', 'Fresh whole wheat bread loaf', '1234567890130', 0.80, 2.49, 150, 30, 'active'),
(3, 'Coffee Beans', 'Premium arabica coffee beans 500g', '1234567890131', 8.00, 15.99, 40, 10, 'active'),
(4, 'Programming Book', 'Complete guide to programming', '1234567890132', 12.00, 29.99, 20, 5, 'active'),
(4, 'Cookbook', 'Best recipes from around the world', '1234567890133', 10.00, 24.99, 25, 5, 'active'),
(5, 'Basketball', 'Official size basketball', '1234567890134', 15.00, 34.99, 35, 8, 'active'),
(5, 'Yoga Mat', 'Non-slip yoga mat', '1234567890135', 12.00, 29.99, 40, 10, 'active'),
(6, 'Gardening Tools Set', 'Complete gardening tools set', '1234567890136', 35.00, 69.99, 20, 5, 'active'),
(6, 'LED Light Bulb', 'Energy efficient LED bulb', '1234567890137', 2.50, 6.99, 100, 25, 'active');

-- Sample Customers
INSERT INTO `customers` (`name`, `email`, `phone`, `address`, `status`) VALUES
('John Smith', 'john.smith@email.com', '+1234567890', '123 Main St, Cityville', 'active'),
('Sarah Johnson', 'sarah.j@email.com', '+1234567891', '456 Oak Ave, Townsville', 'active'),
('Mike Wilson', 'mike.wilson@email.com', '+1234567892', '789 Pine Rd, Villageton', 'active'),
('Emily Davis', 'emily.davis@email.com', '+1234567893', '321 Elm St, Hamlet City', 'active'),
('David Brown', 'david.brown@email.com', '+1234567894', '654 Maple Dr, Borough Town', 'active'),
('Lisa Miller', 'lisa.miller@email.com', '+1234567895', '987 Cedar Ln, Municipality', 'active');

-- Sample Suppliers
INSERT INTO `suppliers` (`name`, `email`, `phone`, `address`, `status`) VALUES
('Tech Supplies Inc.', 'orders@techsupplies.com', '+1987654321', '100 Tech Park, Tech City', 'active'),
('Fashion Wholesale', 'sales@fashionwholesale.com', '+1987654322', '200 Fashion Ave, Style City', 'active'),
('Food Distributors Ltd.', 'orders@fooddist.com', '+1987654323', '300 Market St, Foodville', 'active'),
('Book Publishers Co.', 'orders@bookpub.com', '+1987654324', '400 Library Rd, Readville', 'active'),
('Sports Equipment Corp.', 'sales@sportseq.com', '+1987654325', '500 Stadium Blvd, Sportstown', 'active'),
('Home Improvement Depot', 'orders@homeimprove.com', '+1987654326', '600 Tool St, Fixit City', 'active');

-- Sample Purchases
INSERT INTO `purchases` (`reference_number`, `supplier_id`, `user_id`, `total_amount`, `payment_status`, `notes`) VALUES
('PUR-2024-001', 1, 1, 12500.00, 'paid', 'Electronics stock replenishment'),
('PUR-2024-002', 2, 1, 3500.00, 'paid', 'Clothing inventory update'),
('PUR-2024-003', 3, 1, 2000.00, 'paid', 'Grocery supplies'),
('PUR-2024-004', 4, 1, 1200.00, 'paid', 'New book titles'),
('PUR-2024-005', 5, 1, 1800.00, 'paid', 'Sports equipment'),
('PUR-2024-006', 6, 1, 2500.00, 'paid', 'Home & garden supplies');

-- Sample Purchase Items
INSERT INTO `purchase_items` (`purchase_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 20, 450.00, 9000.00),
(1, 2, 40, 35.00, 1400.00),
(1, 3, 10, 800.00, 8000.00),
(2, 4, 80, 8.00, 640.00),
(2, 5, 60, 25.00, 1500.00),
(2, 6, 25, 45.00, 1125.00),
(3, 7, 150, 1.50, 225.00),
(3, 8, 120, 0.80, 96.00),
(3, 9, 30, 8.00, 240.00),
(4, 10, 15, 12.00, 180.00),
(4, 11, 20, 10.00, 200.00),
(5, 12, 25, 15.00, 375.00),
(5, 13, 30, 12.00, 360.00),
(6, 14, 15, 35.00, 525.00),
(6, 15, 80, 2.50, 200.00);

-- Sample Sales
INSERT INTO `sales` (`invoice_number`, `customer_id`, `user_id`, `subtotal`, `tax_percentage`, `tax_amount`, `discount_percentage`, `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `notes`) VALUES
('INV-2024-001', 1, 3, 139.97, 7.50, 10.50, 0.00, 0.00, 150.47, 'cash', 'paid', 'Customer purchase'),
('INV-2024-002', 2, 4, 259.96, 7.50, 19.50, 5.00, 13.00, 266.46, 'card', 'paid', 'Regular customer'),
('INV-2024-003', 3, 3, 79.98, 7.50, 6.00, 0.00, 0.00, 85.98, 'cash', 'paid', 'Quick purchase'),
('INV-2024-004', 4, 4, 199.96, 7.50, 15.00, 10.00, 20.00, 194.96, 'bank_transfer', 'paid', 'Bulk order'),
('INV-2024-005', 5, 3, 119.97, 7.50, 9.00, 0.00, 0.00, 128.97, 'card', 'paid', ''),
('INV-2024-006', 6, 4, 89.98, 7.50, 6.75, 0.00, 0.00, 96.73, 'cash', 'paid', 'Weekend sale'),
('INV-2024-007', 1, 3, 69.98, 7.50, 5.25, 0.00, 0.00, 75.23, 'card', 'paid', 'Follow-up purchase'),
('INV-2024-008', 2, 4, 149.97, 7.50, 11.25, 0.00, 0.00, 161.22, 'cash', 'paid', '');

-- Sample Sale Items
INSERT INTO `sale_items` (`sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 1, 699.99, 699.99),
(1, 7, 2, 3.99, 7.98),
(1, 8, 1, 2.49, 2.49),
(2, 2, 2, 79.99, 159.98),
(2, 4, 3, 19.99, 59.97),
(2, 15, 4, 6.99, 27.96),
(3, 5, 1, 59.99, 59.99),
(3, 9, 1, 15.99, 15.99),
(4, 3, 1, 1299.99, 1299.99),
(4, 6, 1, 99.99, 99.99),
(5, 10, 2, 29.99, 59.98),
(5, 11, 1, 24.99, 24.99),
(5, 12, 1, 34.99, 34.99),
(6, 13, 2, 29.99, 59.98),
(6, 14, 1, 69.99, 69.99),
(7, 4, 2, 19.99, 39.98),
(7, 8, 3, 2.49, 7.47),
(7, 15, 2, 6.99, 13.98),
(8, 2, 1, 79.99, 79.99),
(8, 5, 1, 59.99, 59.99),
(8, 9, 1, 15.99, 15.99);

-- Sample Expenses
INSERT INTO `expenses` (`expense_category`, `amount`, `description`, `user_id`, `date`) VALUES
('Rent', 2000.00, 'Monthly store rent', 1, '2024-01-15'),
('Utilities', 350.00, 'Electricity and water bill', 1, '2024-01-10'),
('Salaries', 4500.00, 'Staff salaries for January', 1, '2024-01-31'),
('Marketing', 500.00, 'Online advertising campaign', 1, '2024-01-20'),
('Maintenance', 250.00, 'Store equipment maintenance', 1, '2024-01-25'),
('Office Supplies', 150.00, 'Paper, pens, and other supplies', 1, '2024-01-05');

-- Update product quantities based on purchases and sales
UPDATE `products` SET `quantity` = `quantity` - (
    SELECT COALESCE(SUM(si.quantity), 0) 
    FROM `sale_items` si 
    WHERE si.product_id = `products`.id
) WHERE id IN (SELECT DISTINCT product_id FROM `sale_items`);

-- Verify data insertion
SELECT 'Sample data inserted successfully!' as status;
