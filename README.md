# Civil Mentor Student Dashboard

An independent WordPress plugin foundation for student learning dashboards, course access and study accountability.

**Project status:** Early development (0.1.4). Not production-ready.

## Project goals

- Provide a student-facing dashboard inside WordPress.
- Keep course and learning-resource post types private by default.
- Show students only courses for which an administrator has enrolled them.
- Let students create personal study targets.
- Support administrator-managed courses and mentor-authored course content.
- Grow through documented, tested and community-reviewed releases.

## Current foundation

- Custom WordPress roles: `student` and `mentor` (without a plugin prefix). Existing users assigned the earlier `cm_student` and `cm_mentor` roles are migrated automatically on update.
- Private custom post types for courses and learning resources.
- Mentor editing capabilities are intended to limit mentors to their own authored content.
- Administrators can enrol students in courses using the course editor.
- The student dashboard displays only published courses in which the current user is enrolled.
- Learning resources can be associated with a course and are displayed for students enrolled in that course.
- Students can create personal study targets.
- Student accounts are redirected from the WordPress administration area to `/dashboard/`; the login form also directs students to the front-end dashboard.
- The WordPress admin toolbar is hidden for student accounts. Mentor course-management access remains unchanged in this development version.
- Shortcodes: `[cm_student_login]` and `[cm_student_dashboard]`.

## Requirements

- WordPress 6.2 or later
- PHP 7.4 or later

These are initial project targets. Compatibility must be tested across supported WordPress and PHP versions before a stable release.

## Development installation

1. Download or clone this repository.
2. Place the plugin folder in `wp-content/plugins/civil-mentor-student-dashboard/`.
3. Activate **Civil Mentor Student Dashboard** in WordPress Admin → Plugins.
4. Create a page called **Student Login** and add `[cm_student_login]`.
5. Create a page called **Student Dashboard** and add `[cm_student_dashboard]`.
6. In WordPress Admin, create test users and assign the Student or Mentor role.
7. Create courses under **Student Courses**. An administrator can enrol students by entering their WordPress user IDs in the enrolment box on the course editor.
8. Create learning resources and associate each resource with a course.

Use a separate local or staging WordPress installation with dummy accounts and data. Do not install an early development build on a production site.

## Important limitations

This is an early foundation, not a complete learning management system. It does not yet include:

- Payment gateway integration or automatic purchase-to-enrolment synchronisation.
- Mentor-to-student assignment or mentor access to assigned students' targets.
- Test series, scoring or analytics.
- Student registration approval workflows.
- Messaging or mentor-student chat.
- A complete automated test suite or a security audit.

Direct links to uploaded media files may have different access controls from private course pages. Do not upload confidential course files until protected file delivery has been implemented and tested.

Do not represent planned features as available until they are implemented and tested.

## Security and privacy

- Never commit `wp-config.php`, database exports, credentials, API keys, student records, production backups or private website code.
- Use HTTPS and keep WordPress, PHP and plugins updated.
- Restrict access to the development site.
- Review [SECURITY.md](SECURITY.md) before reporting a vulnerability.
- Test course access with separate student accounts before any production use.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

This project is licensed under the GNU General Public License v2.0 or later. See [LICENSE](LICENSE).
