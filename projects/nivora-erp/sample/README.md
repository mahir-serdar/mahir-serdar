# Context-sensitive menu preference

A small source-derived adaptation of a custom Nivora ERP helper introduced in an owner-attributed structural-change commit. It retains the original category-menu preference override while replacing the host/auth/config lookup with an explicit boolean input.

This is a presentation-layer example, not authorization, tenant resolution or the complete ERP. The original host mappings, user identifiers, configuration, third-party packages and production data are excluded. A separate original route diagnostic was tested privately but is not published because its authorship could not be separated from the initial third-party-containing import.

PHP 8.2+, no external packages. Run `php test.php` for six synthetic checks. Source-derived adaptation, tests and documentation prepared for this portfolio; not an unchanged production file. No additional license granted.

[Project overview](../README.md)
