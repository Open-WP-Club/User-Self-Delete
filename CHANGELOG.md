# Changelog

All notable changes to this project are documented here.

## [2.1.2] - 2026-12-29

### Added
- A "Keep data when the plugin is deleted" setting, and an `uninstall.php` that removes the plugin's options, cron event, log and archive tables when it is not ticked.

### Changed
- Requires PHP 8.2.
- The front-end script and stylesheet load only where the delete section is shown (the WooCommerce account details page, or the user's own profile screen), not on every page for every logged-in user.
- The modal's class names are prefixed (`user-delete-modal-content`, `user-delete-modal-header`, …). The bare `.modal-content`, `.modal-header`, `.modal-body`, `.modal-footer` and `body.modal-open` clashed with Bootstrap and with themes that use the same names.

### Fixed
- Without WooCommerce the delete button on the profile screen did nothing: the script and stylesheet were only loaded on the front end.

## [2.1.1] - 2026-12-28

### Fixed
- Passwords with `<`, `%` followed by two characters, or repeated spaces were changed by `sanitize_text_field()` before the check, so those users could never delete their account ("Invalid password"). The password is now compared as typed, in the AJAX handler and the REST endpoint.
- The daily cleanup of expired archived users stopped with a fatal error (the archived user ID comes from the database as a string, the eraser takes an int), so archived data was never removed; `wp user-self-delete cleanup` failed the same way. Both now remove the archive row by its own ID. Removing it through the old user ID could also have deleted a live account that had been given the same ID.
- Anonymized orders kept the customer's IP address, browser and shipping phone. Orders are now anonymized with WooCommerce's own eraser, which also removes the personal data other plugins register.

## [2.1.0] - 2026-07-15

### Added
- Archived Users table in Settings page — admins can now view all soft-deleted users with deletion date, scheduled permanent removal, and retention period
- ARIA attributes on deletion modal (`role="dialog"`, `aria-modal`, `aria-labelledby`, `aria-expanded` on trigger button)
- Focus trap on deletion modal — Tab/Shift+Tab cycles only within the modal while open; focus returns to trigger on close
- `Tested up to: 6.8` and `WC tested up to: 9.9` headers

### Removed
- Dead `anonymize_user_data()` method — superseded by the archive table + `anonymize_woocommerce_orders()` in v2.0.0
- No-op `prevent_deleted_user_login` filter — archived users are deleted from `wp_users`, so the filter never fires
- Dead `add_user_list_styles()` and `modify_deleted_user_actions()` admin methods — archived users do not appear in the WordPress Users list
- Unimplemented option defaults (`require_password`, `deletion_cooldown`, `cooldown_period`) from plugin activation

## [2.0.0] - 2025-01-01

### Added
- Country-based data retention periods for 40+ countries
- Soft delete system — users moved to archive table, permanently deleted after retention period
- Archive table (`wp_user_self_delete_archive`) with scheduled deletion dates
- Daily cron job for automatic cleanup of expired archived users
- REST API endpoints for account deletion (`/wp-json/user-self-delete/v1/delete-account`)
- WooCommerce HPOS compatibility declaration
- WP-CLI commands: `stats`, `log`, `cleanup`, `export`, `settings`, `clear-log`
- Vanilla ES6+ frontend — no jQuery dependency
- Migration from legacy soft-delete meta flags to archive table on activation

### Changed
- Minimum PHP raised to 8.2
- Minimum WordPress raised to 6.4
- Plugin renamed to "User Self Delete for WordPress"
