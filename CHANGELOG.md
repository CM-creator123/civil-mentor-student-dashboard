# Changelog

All notable changes to this project will be documented here.

## 0.1.1 - 2026-11-29
- Redirect student accounts to the front-end dashboard after login.
- Block student accounts from accessing the WordPress administration area.
- Hide the WordPress admin toolbar for student accounts.
- Keep mentor course-management access unchanged.

## 0.1.2 - 2026-11-29
- Remove the incomplete student admin/login redirect hooks that caused redirect loops on some installations.
- Retain hiding the WordPress admin toolbar for student accounts.

## 0.1.3 - 2026-11-29
- Restore the student-only WordPress Admin redirect using a same-host relative dashboard URL.
- Exclude AJAX requests and leave administrator and mentor access unchanged.

## Unreleased
- Establish the public repository structure and project policies.
- Add the initial plugin foundation with student and mentor roles.
- Add private course and resource content types.
- Add administrator-managed course enrolment.
- Add student dashboard and personal study targets.
