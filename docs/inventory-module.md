# Inventory Module

## Included

- Products CRUD foundation
- Categories
- Suppliers
- Stock-in entries
- Stock adjustments
- Wastage and damage entry
- Inventory movement ledger
- Low-stock alerts
- Reorder levels
- Stock summary dashboard
- Auto stock reduction when sale is completed
- Negative stock prevention unless enabled per product
- Inventory audit trail

## Validation Rules

- Product name is required
- SKU is required and must be unique
- Cost price, selling price, reorder level, and quantities cannot be negative
- Selling price should not be lower than cost price
- Stock-out operations cannot reduce below zero unless `allow_negative_stock = 1`
- Stock-in and adjustments require product, quantity, and reason

## Main Routes

- `/inventory`
- `POST /inventory/products`
- `POST /inventory/categories`
- `POST /inventory/suppliers`
- `POST /inventory/stock-in`
- `POST /inventory/adjust`
- `POST /pos/complete`

## Core Tables

- `products`
- `product_categories`
- `suppliers`
- `stock_adjustments`
- `inventory_movements`
- `sales`
- `sale_items`

## Reports Included

- Low stock report
- Product summary table
- Highest stock value item
- Recent movement ledger
- Adjustment audit log
