<?php
/**
 * Roles and capabilities.
 *
 * @package CivilMentorStudentDashboard
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CM_SD_Roles {
	public static function register_roles() {
		if ( ! get_role( 'student' ) ) {
			add_role( 'student', __( 'Student', 'civil-mentor-student-dashboard' ), array( 'read' => true ) );
		}

		$mentor_caps = array(
			'read' => true,
			'edit_cm_courses' => true,
			'edit_cm_course' => true,
			'read_cm_course' => true,
			'publish_cm_courses' => true,
			'edit_published_cm_courses' => true,
			'delete_cm_course' => true,
			'delete_published_cm_courses' => true,
			'read_private_cm_courses' => true,
			'edit_cm_resources' => true,
			'edit_cm_resource' => true,
			'read_cm_resource' => true,
			'publish_cm_resources' => true,
			'edit_published_cm_resources' => true,
			'delete_cm_resource' => true,
			'delete_published_cm_resources' => true,
			'read_private_cm_resources' => true,
		);

		$mentor = get_role( 'mentor' );
		if ( ! $mentor ) {
			add_role( 'mentor', __( 'Mentor', 'civil-mentor-student-dashboard' ), $mentor_caps );
		} else {
			foreach ( $mentor_caps as $cap => $grant ) {
				$mentor->add_cap( $cap, $grant );
			}
		}

		$admin_caps = array(
			'edit_cm_courses', 'edit_cm_course', 'read_cm_course', 'edit_others_cm_courses',
			'publish_cm_courses', 'read_private_cm_courses', 'delete_cm_courses',
			'delete_cm_course', 'delete_private_cm_courses', 'delete_published_cm_courses',
			'delete_others_cm_courses', 'edit_private_cm_courses', 'edit_published_cm_courses',
			'edit_cm_resources', 'edit_cm_resource', 'read_cm_resource', 'edit_others_cm_resources',
			'publish_cm_resources', 'read_private_cm_resources', 'delete_cm_resources',
			'delete_cm_resource', 'delete_private_cm_resources', 'delete_published_cm_resources',
			'delete_others_cm_resources', 'edit_private_cm_resources', 'edit_published_cm_resources',
		);

		$administrator = get_role( 'administrator' );
		if ( $administrator ) {
			foreach ( $admin_caps as $cap ) {
				$administrator->add_cap( $cap );
			}
		}

		self::migrate_legacy_roles();
	}

	/**
	 * Move users from the old prefixed role slugs to the simpler role slugs.
	 * Existing user roles are preserved; only the legacy role is replaced.
	 */
	private static function migrate_legacy_roles() {
		if ( get_option( 'cm_sd_role_slug_migration_014' ) ) {
			return;
		}

		$migrations = array(
			'cm_student' => 'student',
			'cm_mentor'  => 'mentor',
		);

		foreach ( $migrations as $old_role => $new_role ) {
			$users = get_users(
				array(
					'role'   => $old_role,
					'fields' => 'ID',
					'number' => -1,
				)
			);

			foreach ( $users as $user_id ) {
				$user = get_userdata( $user_id );
				if ( $user && ! in_array( $new_role, (array) $user->roles, true ) ) {
					$user->add_role( $new_role );
				}
				if ( $user ) {
					$user->remove_role( $old_role );
				}
			}
		}

		remove_role( 'cm_student' );
		remove_role( 'cm_mentor' );
		update_option( 'cm_sd_role_slug_migration_014', 1 );
	}

	public static function ensure_roles() {
		// Refresh plugin capabilities and migrate legacy role slugs after updates.
		self::register_roles();
	}
}
