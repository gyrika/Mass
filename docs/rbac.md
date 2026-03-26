# RBAC System

## Permission Naming Convention

- Format: `<module>.<action>`
- Examples:
  - `sales.create`
  - `sales.void`
  - `products.edit`
  - `inventory.adjust`
  - `analytics.view`
  - `customers.export`
  - `users.manage`

## Default Roles

- `super_admin`
- `admin`
- `manager`
- `cashier`
- `inventory_officer`
- `marketing_user`

## Core Tables

- `users`
- `roles`
- `permissions`
- `role_permissions`
- `user_permissions`

## Override Rules

- Role permissions are the default baseline.
- `user_permissions` with `allow` adds a permission.
- `user_permissions` with `deny` removes a permission even if the role has it.

## Helper Functions

- `hasRole('admin')`
- `hasRole(['admin', 'manager'])`
- `can('sales.create')`
- `requirePermission('users.manage')`

## Example Protected Routes

- `/dashboard` requires `dashboard.view`
- `/pos` requires `sales.create`
- `/analytics` requires `analytics.view`
- `/admin/users` requires `users.manage`
- `/customers/export` requires `customers.export`

## Sensitive Action Checks

- Create sale: `sales.create`
- Void sale: `sales.void`
- Edit product: `products.edit`
- Stock adjustment: `inventory.adjust`
- View analytics: `analytics.view`
- Export customer data: `customers.export`
- Manage users: `users.manage`

## Audit Logging

- Permission-denied access is logged as `permission.denied`
- Sensitive approved actions are logged using their action code
