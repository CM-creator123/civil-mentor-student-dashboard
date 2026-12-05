<?php
/**
 * Roles and capabilities.
 *
 * @package LearningDashboardSuite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class LDS_Roles {
	public static function register_roles() {
		if ( ! get_role( 'student' ) ) {
			add_role( 'student', __( 'Student', 'learning-dashboard-suite' ), array( 'read' => true ) );
		}

		$mentor_caps = array(
			'read' => true,
			'edit_lds_courses' => true,
			'edit_lds_course' => true,
			'read_lds_course' => true,
			'publish_lds_courses' => true,
			'edit_published_lds_courses' => true,
			'delete_lds_course' => true,
			'delete_published_lds_courses' => true,
			'read_private_lds_courses' => true,
			'edit_lds_resources' => true,
			'edit_lds_resource' => true,
			'read_lds_resource' => true,
			'publish_lds_resources' => true,
			'edit_published_lds_resources' => true,
			'delete_lds_resource' => true,
			'delete_published_lds_resources' => true,
			'read_private_lds_resources' => true,
		);

		$mentor = get_role( 'mentor' );
		if ( ! $mentor ) {
			add_role( 'mentor', __( 'Mentor', 'learning-dashboard-suite' ), $mentor_caps );
		} else {
			foreach ( $mentor_caps as $cap => $grant ) {
				$mentor->add_cap( $cap, $grant );
			}
		}

		$admin_caps = array(
			'edit_lds_courses', 'edit_lds_course', 'read_lds_course', 'edit_others_lds_courses',
			'publish_lds_courses', 'read_private_lds_courses', 'delete_lds_courses',
			'delete_lds_course', 'delete_private_lds_courses', 'delete_published_lds_courses',
			'delete_others_lds_courses', 'edit_private_lds_courses', 'edit_published_lds_courses',
			'edit_lds_resources', 'edit_lds_resource', 'read_lds_resource', 'edit_others_lds_resources',
			'publish_lds_resources', 'read_private_lds_resources', 'delete_lds_resources',
			'delete_lds_resource', 'delete_private_lds_resources', 'delete_published_lds_resources',
			'delete_others_lds_resources', 'edit_private_lds_resources', 'edit_published_lds_resources',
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
		if ( get_option( 'lds_role_slug_migration_014' ) ) {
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
		update_option( 'lds_role_slug_migration_014', 1 );
	}

	public static function ensure_roles() {
		// Refresh plugin capabilities and migrate legacy role slugs after updates.
		self::register_roles();
	}
}
