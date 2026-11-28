<?php
/**
 * Roles and capabilities.
 *
 * @package CivilMentorStudentDashboard
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CM_SD_Roles {
	public static function register_roles() {
		if ( ! get_role( 'cm_student' ) ) {
			add_role( 'cm_student', __( 'Student', 'civil-mentor-student-dashboard' ), array( 'read' => true ) );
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

		$mentor = get_role( 'cm_mentor' );
		if ( ! $mentor ) {
			add_role( 'cm_mentor', __( 'Mentor', 'civil-mentor-student-dashboard' ), $mentor_caps );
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
	}

	public static function ensure_roles() {
		// Refresh plugin capabilities after plugin updates as well as first activation.
		self::register_roles();
	}
}
