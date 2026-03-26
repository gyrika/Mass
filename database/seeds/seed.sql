USE cheesy_bees;

INSERT INTO roles (id, name, code, description, sort_order) VALUES
(1, 'Super Admin', 'super_admin', 'Full platform access.', 1),
(2, 'Admin', 'admin', 'Business administration access.', 2),
(3, 'Manager', 'manager', 'Reporting and operational oversight.', 3),
(4, 'Cashier', 'cashier', 'Billing and customer enrollment access.', 4),
(5, 'Inventory Officer', 'inventory_officer', 'Product and stock handling access.', 5),
(6, 'Marketing User', 'marketing_user', 'Read-only customer marketing insights.', 6);

INSERT INTO permissions (module, code, action, description) VALUES
('dashboard', 'dashboard.view', 'view', 'Access admin dashboard'),
('sales', 'sales.view', 'view', 'View sales'),
('sales', 'sales.create', 'create', 'Create and process POS sales'),
('sales', 'sales.void', 'void', 'Void completed sales'),
('sales', 'sales.return', 'return', 'Process sale returns'),
('products', 'products.view', 'view', 'View product catalog'),
('products', 'products.edit', 'edit', 'Edit product details'),
('inventory', 'inventory.view', 'view', 'View inventory'),
('inventory', 'inventory.manage', 'manage', 'Manage inventory dashboard'),
('inventory', 'inventory.adjust', 'adjust', 'Perform stock adjustments'),
('inventory', 'inventory.stock_in', 'stock_in', 'Record stock-in entries'),
('inventory', 'inventory.reports', 'reports', 'View inventory reports'),
('analytics', 'analytics.view', 'view', 'View analytics'),
('customers', 'customers.view', 'view', 'View customer profiles'),
('customers', 'customers.create', 'create', 'Create customer profiles'),
('customers', 'customers.export', 'export', 'Export customer data'),
('users', 'users.view', 'view', 'View user records'),
('users', 'users.manage', 'manage', 'Manage users and role assignments'),
('categories', 'categories.manage', 'manage', 'Manage product categories'),
('suppliers', 'suppliers.manage', 'manage', 'Manage suppliers'),
('security', 'roles.view', 'view', 'View roles and permissions'),
('security', 'roles.manage', 'manage', 'Manage role permissions'),
('security', 'audit.view', 'view', 'View audit logs'),
('security', 'login_history.view', 'view', 'View login history');

INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions
WHERE code != 'sales.void';

INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE code IN (
    'dashboard.view',
    'sales.view',
    'sales.void',
    'customers.view',
    'inventory.view',
    'inventory.manage',
    'inventory.reports',
    'analytics.view',
    'audit.view',
    'login_history.view',
    'products.view'
);

INSERT INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE code IN (
    'dashboard.view',
    'sales.create',
    'sales.view',
    'customers.view',
    'customers.create',
    'products.view',
    'inventory.view'
);

INSERT INTO role_permissions (role_id, permission_id)
SELECT 5, id FROM permissions WHERE code IN (
    'dashboard.view',
    'inventory.view',
    'inventory.manage',
    'inventory.adjust',
    'inventory.stock_in',
    'inventory.reports',
    'products.view',
    'products.edit',
    'categories.manage',
    'suppliers.manage'
);

INSERT INTO role_permissions (role_id, permission_id)
SELECT 6, id FROM permissions WHERE code IN (
    'dashboard.view',
    'customers.view',
    'analytics.view',
    'customers.export'
);

INSERT INTO users (role_id, full_name, username, email, phone, password_hash, is_active) VALUES
(1, 'Cheesy Bees Super Admin', 'superadmin', 'superadmin@cheesybees.local', '0770000001', '$2b$12$o1d4bG8xPVuxatmXyRwDeeyp7Ytk3RM7L3z8gXGzstFsQuPCu2fg6', 1),
(2, 'Cheesy Bees Admin', 'admin', 'admin@cheesybees.local', '0770000002', '$2b$12$o1d4bG8xPVuxatmXyRwDeeyp7Ytk3RM7L3z8gXGzstFsQuPCu2fg6', 1),
(3, 'Cheesy Bees Manager', 'manager', 'manager@cheesybees.local', '0770000003', '$2b$12$o1d4bG8xPVuxatmXyRwDeeyp7Ytk3RM7L3z8gXGzstFsQuPCu2fg6', 1),
(4, 'Cheesy Bees Cashier', 'cashier', 'cashier@cheesybees.local', '0770000004', '$2b$12$o1d4bG8xPVuxatmXyRwDeeyp7Ytk3RM7L3z8gXGzstFsQuPCu2fg6', 1);

UPDATE users SET created_by = 1, updated_by = 1;

INSERT INTO user_permissions (user_id, permission_id, effect, reason, created_by, updated_by)
SELECT 3, id, 'allow', 'Manager may export customer segments.', 1, 1
FROM permissions WHERE code = 'customers.export';

INSERT INTO user_permissions (user_id, permission_id, effect, reason, created_by, updated_by)
SELECT 2, id, 'deny', 'Admin may not void sales without owner approval.', 1, 1
FROM permissions WHERE code = 'sales.void';

INSERT INTO customer_tags (name, description) VALUES
('VIP', 'High spending customer'),
('Birthday Club', 'Birthday promotion member'),
('Repeat Buyer', 'Returning customer');

INSERT INTO customers (full_name, phone, email, address, birthday, notes, gender, preferred_items, visit_frequency, lifetime_spending, last_purchase_date, marketing_consent, data_consent, consent_source, consent_recorded_at, created_by, updated_by) VALUES
('Nadeesha Fernando', '0711111111', 'nadeesha@example.com', 'Colombo', '1994-08-14', 'Birthday club member', 'female', JSON_ARRAY('Cheddar Block 200g', 'Cheese Bun'), 6, 12450.00, NOW(), 1, 1, 'loyalty_signup', NOW(), 1, 1),
('Kasun Silva', '0722222222', 'kasun@example.com', 'Kandy', '1990-12-05', 'Prefers evening visits', 'male', JSON_ARRAY('Iced Coffee'), 3, 4120.00, NOW(), 1, 1, 'whatsapp_form', NOW(), 1, 1);

INSERT INTO customer_family_members (customer_id, name, relationship, birthday, notes) VALUES
(1, 'Ayen Fernando', 'Child', '2018-05-20', 'Eligible for birthday treat'),
(2, 'Madhavi Silva', 'Spouse', '1992-09-10', 'Enjoys bakery items');

INSERT INTO suppliers (name, contact_person, phone, email, address, notes, is_active, created_by, updated_by) VALUES
('Golden Dairy Supplies', 'Nimal Perera', '0112233445', 'orders@goldendairy.test', 'Colombo', 'Primary supplier', 1, 1, 1);

INSERT INTO product_categories (name, description) VALUES
('Cheese', 'Retail cheese products'),
('Bakery', 'Fresh bakery line'),
('Beverages', 'Cold drinks and coffee');

INSERT INTO products (category_id, supplier_id, name, sku, unit, cost_price, selling_price, stock_quantity, reorder_level, allow_negative_stock, is_active, created_by, updated_by) VALUES
(1, 1, 'Cheddar Block 200g', 'CHB-200', 'pack', 650.00, 990.00, 32.000, 8.000, 0, 1, 1, 1),
(2, 1, 'Cheese Bun', 'CBN-001', 'piece', 90.00, 180.00, 85.000, 20.000, 0, 1, 1, 1),
(3, 1, 'Iced Coffee', 'ICF-330', 'bottle', 140.00, 290.00, 12.000, 10.000, 0, 1, 1, 1),
(1, 1, 'Mozzarella Shreds 500g', 'MZR-500', 'pack', 1200.00, 1650.00, 6.000, 10.000, 0, 1, 1, 1);

INSERT INTO payment_methods (name, code, is_active) VALUES
('Cash', 'cash', 1),
('Card', 'card', 1),
('Bank Transfer', 'bank_transfer', 1);

INSERT INTO sales (bill_number, customer_id, cashier_id, payment_method_id, sale_status, subtotal_amount, discount_amount, total_amount, notes, completed_at, created_by, updated_by) VALUES
('CB-20260326-001', 1, 4, 1, 'completed', 1170.00, 0.00, 1170.00, 'Morning sale', NOW(), 4, 4),
('CB-20260326-002', 2, 4, 2, 'completed', 290.00, 0.00, 290.00, 'Coffee sale', NOW(), 4, 4);

INSERT INTO sale_items (sale_id, product_id, item_name, sku, quantity, unit_price, discount_amount, subtotal_amount, total_amount) VALUES
(1, 2, 'Cheese Bun', 'CBN-001', 1.000, 180.00, 0.00, 180.00, 180.00),
(1, 1, 'Cheddar Block 200g', 'CHB-200', 1.000, 990.00, 0.00, 990.00, 990.00),
(2, 3, 'Iced Coffee', 'ICF-330', 1.000, 290.00, 0.00, 290.00, 290.00);

INSERT INTO login_history (user_id, login_identifier, status, ip_address, user_agent) VALUES
(1, 'superadmin', 'success', '127.0.0.1', 'Seeded local login'),
(4, 'cashier', 'success', '127.0.0.1', 'Seeded local login');

INSERT INTO audit_logs (user_id, action, entity_type, entity_id, description, ip_address, user_agent, old_values, new_values) VALUES
(1, 'seed.create', 'system', 1, 'Seed data initialized.', '127.0.0.1', 'Seed script', NULL, JSON_OBJECT('status', 'initialized')),
(4, 'sale.create', 'sale', 1, 'Seed sale created.', '127.0.0.1', 'Seed script', NULL, JSON_OBJECT('bill_number', 'CB-20260326-001'));

INSERT INTO stock_adjustments (product_id, adjustment_type, quantity, reason, approved_by, created_by, reference_note) VALUES
(1, 'stock_in', 12.000, 'Opening stock replenishment', 1, 1, 'PO-1001'),
(4, 'wastage', 1.000, 'Damaged during storage', 1, 1, 'Initial sample wastage');

INSERT INTO inventory_movements (product_id, reference_type, reference_id, movement_type, quantity, balance_after, notes, created_by) VALUES
(1, 'stock_adjustment', 1, 'in', 12.000, 32.000, 'Opening stock replenishment', 1),
(4, 'stock_adjustment', 2, 'out', 1.000, 6.000, 'Initial sample wastage', 1),
(2, 'sale', 1, 'out', 1.000, 84.000, 'Seed sale item', 4),
(1, 'sale', 1, 'out', 1.000, 31.000, 'Seed sale item', 4),
(3, 'sale', 2, 'out', 1.000, 11.000, 'Seed sale item', 4);
