# Learning Dashboard Suite

A generic, open-source WordPress plugin foundation for course access, student dashboards, learning resources and personal study targets.

**Status:** Early development. This is not a complete or production-ready learning management system.

## Current implemented foundation

- Private course and learning-resource content types.
- Student and mentor WordPress roles.
- Administrator-managed course enrolment.
- Student dashboard showing published courses assigned to the signed-in student.
- Course-linked learning resources.
- Student-owned study targets.
- Front-end login shortcode and dashboard shortcode.
- Student admin-toolbar suppression and redirect from the WordPress administration area.

## Shortcodes

- `[lds_login]` — front-end WordPress login form.
- `[lds_dashboard]` — student/mentor dashboard foundation.

Create pages for the login and dashboard shortcodes. The student redirect currently expects the dashboard at `/dashboard/`; adjust the plugin setting/code if your site uses a different route.

## Requirements

- WordPress 6.2+
- PHP 7.4+

Compatibility has not yet been validated across all supported versions.

## Install for development

1. Use a local or staging WordPress site with dummy accounts and content.
2. Copy the plugin folder into `wp-content/plugins/learning-dashboard-suite/`.
3. Activate **Learning Dashboard Suite**.
4. Add `[lds_login]` to a login page and `[lds_dashboard]` to a dashboard page.
5. Create test student and mentor accounts.
6. Create courses and enrol test students using the course editor.
7. Create learning resources and associate them with courses.

Do not install this early development build on a production site.

## Not yet implemented

This repository currently does **not** provide a complete course curriculum/lesson classroom, lesson completion tracking, protected media delivery, mentor-to-student assignment workflows, mentor dashboard analytics, mentor-side assigned-course curriculum editing, registration approval, messaging/chat, tests/test series, payments, or a full automated test suite/security audit.

These features may exist in separate private development work, but they have not been integrated and verified in this public repository. They are not advertised as implemented here.

## Privacy and security

- Do not commit personal data, student records, production databases, backups, credentials, API keys, private configuration, or proprietary course content.
- Use dummy accounts and sample content during development.
- Review `SECURITY.md` before reporting a vulnerability.
- Uploaded media may not inherit the access restrictions of private course pages. Do not upload confidential files until protected file delivery has been implemented and tested.

## Contributing and license

See [CONTRIBUTING.md](CONTRIBUTING.md). Licensed under GPL-2.0-or-later; see [LICENSE](LICENSE).
