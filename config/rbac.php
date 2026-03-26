<?php

return [
    'permission_naming_convention' => '<module>.<action>',
    'examples' => [
        'sales.create',
        'sales.void',
        'products.edit',
        'inventory.adjust',
        'analytics.view',
        'customers.export',
        'users.manage',
    ],
    'protected_actions' => [
        'create_sale' => 'sales.create',
        'void_sale' => 'sales.void',
        'edit_product' => 'products.edit',
        'stock_adjustment' => 'inventory.adjust',
        'view_analytics' => 'analytics.view',
        'export_customer_data' => 'customers.export',
        'manage_users' => 'users.manage',
    ],
    'default_roles' => [
        'super_admin',
        'admin',
        'manager',
        'cashier',
        'inventory_officer',
        'marketing_user',
    ],
];
