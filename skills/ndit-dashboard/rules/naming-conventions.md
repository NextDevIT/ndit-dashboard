# Naming Conventions

## Core Principle

Consistent naming makes the codebase navigable. A developer familiar with one controller should immediately understand another. Wrong naming in session keys or cache keys causes cross-package collisions.

## PHP Identifiers

### Classes
- PascalCase matching directory structure
- `NextDevIT\NditDashboard\Http\Controllers\UserController`
- `NextDevIT\NditDashboard\Models\Media`
- `NextDevIT\NditDashboard\Concerns\HasCrud`

### Methods & Properties
- camelCase: `getUserModel()`, `isAdmin()`, `$resourceFields`
- Boolean methods prefixed with `is` or `has`: `isAdmin()`, `hasAccess()`
- Trait boot methods: `boot{ClassName}()` pattern — not `initialize{ClassName}()`

### Traits & Concerns
- PascalCase: `HasCrud`, `HasProfilePhoto`, `HasNditRoles`
- Descriptive prefix: `Has` or `Can` for traits that add capabilities

### Controllers
- PascalCase, `{Resource}Controller` pattern: `UserController`, `RoleController`
- `ResourceController` is the special dynamic CRUD controller
- `BaseController` is the abstract base — never instantiated directly

## Config Keys

- snake_case: `admin_roles`, `collapsible_sidebar`, `profile_photo_upload`
- Namespaced by section: `features.invitation_system`, `branding.sidebar_bg`
- `.env` variable: `NDIT_DASHBOARD_` prefix, uppercase with underscores

## Route Names

- Format: `{prefix}.{resource}.{action}`
- Examples: `ndit-dashboard.users.index`, `ndit-dashboard.roles.create`
- Actions: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`
- Custom actions: `{resource}.{verb}` — `users.suspend`, `users.unsuspend`
- Prefix is handled by `DashboardRoute` — never hardcoded in route definitions

## View Names

### File Names
- snake_case matching controller action: `index.blade.php`, `create.blade.php`, `edit.blade.php`

### View Namespace
- `ndit-dashboard::` prefix for all package views
- `ndit-dashboard::dashboard.admin`, `ndit-dashboard::users.index`
- Published views: same relative paths under `resources/views/vendor/ndit-dashboard/`

### Blade Section Names
- snake_case, stable across versions: `content`, `title`, `scripts`, `styles`
- Section names are public API — changing them breaks consumer-published layouts

## CSS & JavaScript

### CSS Classes
- kebab-case following shadcn/ui conventions
- Component-specific prefix where needed: `.media-card`, `.admin-bar`
- No BEM — keep it simple with shadcn/ui patterns

### CSS Custom Properties
- kebab-case with `--` prefix: `--primary`, `--sidebar-background`, `--admin-bar-height`
- Semantic naming: what it is, not what it looks like — `--primary` not `--blue-500`

### JavaScript Variables
- camelCase: `themePreference`, `sidebarCollapsed`
- Global API: `window.NditDashboardMediaPicker` — namespaced, PascalCase constructor

## Cache & Session Keys

### Cache Keys
- Prefixed with package namespace: `ndit:user-{id}:roles`, `ndit:user-{id}:privileges`
- Ndit Dashboard cache: `ndit_dashboard_fields_{md5}_{hash}`, `ndit_dashboard_hash_{md5}`
- Ndit Login cache: `ndit-login:otp:{userId}`, `ndit-login:lockout-attempts:{ip}`

### Session Keys
- Ndit Login uses dot-namespaced keys: `ndit-login.otp.user_id`, `ndit-login.otp.*`
- Ndit Dashboard uses **flat, package-distinguishing** keys (no `ndit-dashboard.` prefix): `impersonator_id` is the historical example
- The flat convention predates the dot-namespaced style and is preserved for backward compatibility. New Ndit Dashboard session keys must follow the same flat, package-distinguishing style (e.g. `impersonator_id`, not `ndit-dashboard.impersonator_id`)
- Other examples: `login.id`, `login.remember`
- Session keys are public API — consumers and plugins may read them

## `.env` Variables

- Prefix by package: `NDIT_DASHBOARD_*`, `NDIT_*`, `NDIT_LOGIN_*`
- Uppercase with underscores: `NDIT_DASHBOARD_APP_NAME`, `NDIT_DASHBOARD_SIDEBAR_BG`
- Boolean convention: `NDIT_DASHBOARD_ENABLE_*` for feature toggles

## Database

### Tables
- snake_case plural with `ndit_` prefix: `ndit_media`, `ndit_starred_import_images`
- Pivot tables: alphabetical singular — `privilege_role` not `role_privilege`
- Pivot tables don't need `ndit_` prefix if they follow Laravel convention

### Columns
- snake_case: `user_id`, `created_at`, `profile_photo_path`
- Foreign keys: `{relation}_id` (singular)
- Boolean columns: `is_active`, `has_verified` or `use_gravatar`

## Artisan Commands

- Prefix: `ndit-dashboard:`
- Format: `{prefix}:{verb}-{noun}` — `ndit-dashboard:make-resource`, `ndit-dashboard:clear-cache`
- Verbs: `make`, `create`, `install`, `update`, `publish`, `clear`, `remove`, `setup`
