# Cheesy Bees System Architecture

## Overview

Cheesy Bees is structured as a lightweight PHP MVC application designed for shared hosting and cPanel-style deployment. The platform is organized to support phased delivery while preserving transactional integrity, role-based control, and auditability from the beginning.

## Application Layers

### 1. Presentation Layer
- W3.CSS-based server-rendered PHP views
- Vanilla JavaScript for targeted interactions
- Mobile-friendly admin shell with permission-aware navigation

### 2. Application Layer
- Controllers coordinate requests, validation, and workflow steps
- Middleware enforces authentication and permission checks
- Services handle cross-cutting concerns like auth, audits, and later AI insight orchestration

### 3. Domain/Data Layer
- Models encapsulate database access using PDO prepared statements
- MySQL stores operational, customer, inventory, and analytics-ready data
- Audit and login tracking preserve operational accountability

### 4. Integration Layer
- AI assistant will use a controlled service layer with approved query templates
- Chart library can be added in later phases without changing backend contracts
- Shared hosting compatibility is preserved by avoiding framework lock-in

## Phase Map

### Phase 1
- Core bootstrap and config
- Authentication and sessions
- Roles and permissions
- Audit logs and login history

### Phase 2
- POS billing interface
- Product management
- Customer/CRM foundation

### Phase 3
- Inventory workflows
- Sales reports and void controls
- Dashboard metrics

### Phase 4
- Analytics views
- Customer behavior and segmentation
- Staff performance and reminders

### Phase 5
- AI insights assistant
- Daily summaries
- Safe analytics question handling

## Routing and Access Control

- `public/index.php` is the single entry point
- `routes.php` defines route-to-controller mappings
- Middleware provides route-level access control
- Views hide unavailable sections based on current permissions
- Action methods perform server-side permission enforcement even if UI elements are hidden

## Security Controls

- Password hashing with PHP `password_hash`
- Prepared statements via PDO
- CSRF protection for form submissions
- Session regeneration on login
- Audit logging for sensitive actions
- No hard deletes for critical records

## Shared Hosting Deployment Model

- Public web root points to `public/`
- Environment settings load from `.env`
- Database setup uses `database/schema.sql` and `database/seeds/seed.sql`
- No Composer requirement for the base app
