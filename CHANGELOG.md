# Changelog

All notable changes to `nextdevit/ndit-dashboard` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.4.0] - 2026-12-24

### Added

- `banner_view` option (default `null`): the name of one of the app's views, shown at the top of every dashboard page (the `user`, `admin` and `app` layouts), above the top bar. For a notice of the app's own, such as a read-only view of an account.
- `features.profile_email_change` option (`NDIT_DASHBOARD_ALLOW_EMAIL_CHANGE`, default `true`). Set it to `false` for an app that does not let users change their address on the profile page: the field is shown read-only with a note, it is not sent, and the profile update keeps the address as it is.

## [1.3.0] - 2026-12-23

### Added

- `features.image_importer` option (`NDIT_DASHBOARD_ENABLE_IMAGE_IMPORTER`, default `true`). Set it to `false` to hide the "Import Images" button of the media library, for an app that does not open the importer routes.

### Fixed

- The media library showed the user sidebar to admins whose role slug is not `admin` or `superadmin`: its layout now picks the sidebar by `admin_roles`, like the other pages.

## [1.2.0] - 2026-12-19

### Added

- `routes.hosts` option (`NDIT_DASHBOARD_HOSTS`, comma separated, default empty). When it lists hosts, the dashboard pages answer only there and every other host gets a 404 (before the sign-in redirect). Empty keeps today's behaviour: every host. The routes carry no domain, so route names stay unique and generated links stay on the visitor's host. Done by the new `EnsureDashboardHost` middleware, put first in the route group.

## [1.1.0] - 2026-11-30

### Added

- `routes.enabled` option (`NDIT_DASHBOARD_ROUTES_ENABLED`, default `true`). Set it to `false` to run headless: no dashboard pages or route-name fallback are registered, while migrations, models, traits, the media library and admin notices keep working.

### Fixed

- `ndit-dashboard:install` no longer loops forever in `createsuperuser` under `--no-interaction` (`03f3fc0`).

## [1.0.0] - 2026-07-16

### Added

- Initial release: 1:1 functional-parity fork of the Tyro Dashboard package, upstream tag v1.46.1 (MIT), rebranded to NextDevIT naming (`nextdevit/ndit-dashboard`, namespace `NextDevIT\NditDashboard`).
- Parity baseline: upstream tag `v1.46.1` (commit `fbfe730`), retained locally via the `upstream` git remote for future diff/port work.
- Full admin & user dashboard: statistics overview, user management (CRUD, suspension with reasons, 2FA management, bulk operations, self-suspension protection, protected users), role/privilege management with protected-role enforcement, dynamic resource CRUD (config-declared and zero-config `HasCrud` trait mode), three-tier file upload priority (model beats resource beats global), impersonation, global admin notice bar, audit trail UI, invitation/referral management UI, and profile photos with Gravatar fallback.

### Changed (naming only — no functional changes)

- Package name → `nextdevit/ndit-dashboard`; namespace → `NextDevIT\NditDashboard`; env prefix `TYRO_DASHBOARD_` → `NDIT_DASHBOARD_`; command prefix `tyro-dashboard:` → `ndit-dashboard:`; config `config/tyro-dashboard.php` → `config/ndit-dashboard.php`.
- Service provider `TyroDashboardServiceProvider` → `NditDashboardServiceProvider`; view namespace `tyro-dashboard::` → `ndit-dashboard::`; route name prefix `tyro-dashboard.*` → `ndit-dashboard.*`.
- AI skill directory `skills/tyro-dashboard/` → `skills/ndit-dashboard/`; `AGENTS.md` re-pointed to the new skill path.
- Core/login integration re-points to `nextdevit/ndit` (`^1.0`) and `nextdevit/ndit-login` (`^1.0`) — both declared as hard `require` (matches upstream's own composer.json shape) plus `repositories` VCS entries so this package's own installs resolve.
- Cross-package env references inside dashboard views (e.g. the login-settings tab's `TYRO_LOGIN_*` fields) re-pointed to `NDIT_LOGIN_*` per the three-tier token map.
- Documentation/version commands point at `github.com/NextDevIT/ndit-dashboard`.

### Notes

- README prerequisites corrected to Laravel 12.x/13.x (upstream's own README said "10.0+ or 11.x", inconsistent with the badges and the rest of the ecosystem — doc fix, not a functional change).
- Upstream's external docs-site links (`hasinhayder.github.io/tyro-dashboard/doc.html`) had no NextDevIT equivalent yet; replaced with a `TODO: docs site` placeholder in the README and `ndit-dashboard:version` command output.
- No upstream test suite exists (no `tests/` directory, no phpunit.xml) — acceptance for this release is the scripted manual click-through protocol, not a test run. Writing an actual test suite is the first sanctioned post-parity improvement.

### Credits

- Forked from the Tyro Dashboard package — thank you to the original author (copyright retained in LICENSE).

[1.1.0]: https://github.com/NextDevIT/ndit-dashboard/releases/tag/v1.1.0
[1.0.0]: https://github.com/NextDevIT/ndit-dashboard/releases/tag/v1.0.0
