# RBAC Module Usage Guide

Your project now has a robust Role-Based Access Control (RBAC) system.

## 1. Structure

-   **Roles**: Defined in `roles` table (e.g., Admin, Manager, User, Viewer).
-   **Rights**: Defined in `rights` table. Format: `module.action` (e.g., `projects.create`).
-   **Role Rights**: Pivot table `role_rights` assigning permissions to roles.
-   **User Roles**: Pivot table `user_roles` assigning roles to users.
    -   *Note*: The system also supports the legacy `role_id` column in the `users` table as a fallback.

## 2. Default Configuration

The `RbacSeeder` has populated the following:
-   **Admin**: Full access to all modules.
-   **Viewer**: Read-only access (`index`, `show`, `get...`).
-   **Manager/User**: Standard access (can be customized).
-   **Permissions**: Automatically derived for all existing modules (`Projects`, `CapitalManagement`, `AssetControl`, etc.).

## 3. Protecting a New Route

The system uses `RbacFilter` to automatically enforce permissions based on the Controller and Method name.

**Step 1: Create Controller & Method**
```php
class SecretOps extends ResourceController {
    public function launch() {
        return $this->respond(['status' => 'launched']);
    }
}
```
*Permissions string derived:* `secretops.launch`

**Step 2: Add Route**
Ensure the route is in the `api` group or uses the `['auth', 'rbac']` filter.
```php
$routes->post('secret/launch', 'SecretOps::launch');
```

**Step 3: Assign Permission**
You must add the permission to the database and assign it to a role. You can do this via a migration, seeder, or manually.
```sql
INSERT INTO rights (name, module) VALUES ('secretops.launch', 'secretops');
-- Assign to Admin (Role ID 1)
INSERT INTO role_rights (role_id, right_id) VALUES (1, (SELECT id FROM rights WHERE name = 'secretops.launch'));
```

## 4. Checking Permissions in Code

If you need to check permissions inside a controller logic:
```php
$user = $this->request->user; // If AuthFilter attaches user
// Or just replicate logic
// Currently RBAC is enforced at the Route level via Filters.
```

## 5. Middleware (Filter)

The `RbacFilter` is registered as `rbac` and applied globally to the `api` route group in `app/Config/Routes.php`.
