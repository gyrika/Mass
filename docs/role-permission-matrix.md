# Role Permission Matrix

| Permission | Super Admin | Admin | Manager | Cashier | Inventory Officer | Marketing User |
|---|---|---|---|---|---|---|
| `dashboard.view` | Yes | Yes | Yes | Yes | Yes | Yes |
| `users.view` | Yes | Yes | No | No | No | No |
| `users.create` | Yes | Yes | No | No | No | No |
| `users.update` | Yes | Yes | No | No | No | No |
| `users.disable` | Yes | Yes | No | No | No | No |
| `roles.view` | Yes | Yes | No | No | No | No |
| `roles.manage` | Yes | Yes | No | No | No | No |
| `settings.security` | Yes | No | No | No | No | No |
| `login.history.view` | Yes | Yes | Yes | No | No | No |
| `audit.view` | Yes | Yes | Yes | No | No | No |
| `sales.view` | Yes | Yes | Yes | Yes | No | No |
| `sales.create` | Yes | Yes | No | Yes | No | No |
| `sales.void` | Yes | Yes | Yes | No | No | No |
| `sales.return` | Yes | Yes | No | No | No | No |
| `customers.view` | Yes | Yes | Yes | Yes | No | Yes |
| `customers.create` | Yes | Yes | Yes | Yes | No | No |
| `customers.update` | Yes | Yes | Yes | No | No | No |
| `inventory.view` | Yes | Yes | Yes | No | Yes | No |
| `inventory.manage_products` | Yes | Yes | No | No | Yes | No |
| `inventory.stock_in` | Yes | Yes | No | No | Yes | No |
| `inventory.adjust` | Yes | Yes | No | No | Yes | No |
| `inventory.approve` | Yes | Yes | Yes | No | No | No |
| `reports.view` | Yes | Yes | Yes | No | Yes | No |
| `analytics.view` | Yes | Yes | Yes | No | No | Yes |
| `analytics.margin.view` | Yes | Yes | No | No | No | No |
| `staff.analytics.view` | Yes | Yes | Yes | No | No | No |
| `marketing.view` | Yes | Yes | No | No | No | Yes |
| `ai.assistant.view` | Yes | Yes | No | No | No | No |
