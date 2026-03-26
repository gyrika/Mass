# Phase 1 Deliverable

## Folder/File Tree

```text
app/
  Controllers/
    Admin/
      RoleController.php
      UserController.php
    Auth/
      LoginController.php
    DashboardController.php
  Core/
    Controller.php
    Csrf.php
    Database.php
    Env.php
    Request.php
    Response.php
    Router.php
    Session.php
    View.php
  Helpers/
    helpers.php
  Middleware/
    AuthMiddleware.php
    GuestMiddleware.php
    PermissionMiddleware.php
  Models/
    AuditLog.php
    BaseModel.php
    LoginHistory.php
    Permission.php
    Role.php
    User.php
  Services/
    AuditService.php
    AuthService.php
    PermissionService.php
  Views/
    admin/
    auth/
    dashboard/
    errors/
    layouts/
config/
  app.php
  database.php
  permissions.php
database/
  schema.sql
  seeds/
    seed.sql
docs/
  architecture.md
  phase-1.md
  role-permission-matrix.md
public/
  .htaccess
  assets/
    css/app.css
    js/app.js
  index.php
.env.example
bootstrap.php
routes.php
```

## SQL Schema or Migrations

- Full schema: `database/schema.sql`
- Seed data: `database/seeds/seed.sql`
- Includes users, roles, permissions, CRM, inventory, sales, void logs, notifications, audit logs, and analytics-ready relationships.

## Backend Files

- Core bootstrapping, routing, session, config, CSRF, database, and view rendering are implemented.
- Authentication is active with session regeneration and login history.
- Route-level and action-level RBAC is active.
- Audit logging exists for logins, user creation, and user updates.

## Frontend Files

- W3.CSS login screen
- Permission-aware dashboard shell
- User management page
- Role-permission matrix page

## How to Run

1. Copy `.env.example` to `.env` and update database credentials.
2. Create the MySQL database and import `database/schema.sql`.
3. Import `database/seeds/seed.sql`.
4. Point your local server or cPanel document root to `public/`.
5. Open the app in the browser and sign in with `superadmin` / `Password@123`.
6. If running locally with PHP's built-in server, run `php -S localhost:8000 -t public` from the `cheesy-bees-retail` folder.

## Next-Step Checklist

- Build POS transaction flow and bill item capture
- Add product CRUD and customer CRUD
- Connect sales completion to inventory deduction
- Add dashboard metrics cards and charts
- Introduce transactional reporting endpoints
