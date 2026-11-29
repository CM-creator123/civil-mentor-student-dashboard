<?php
/**
 * Plugin Name: Civil Mentor Student Dashboard
 * Description: An independent student dashboard foundation with course enrolment, learning resources and study targets.
 * Version: 0.1.1
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Civil Mentor contributors
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: civil-mentor-student-dashboard
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'CM_SD_VERSION', '0.1.1' );
define( 'CM_SD_FILE', __FILE__ );
define( 'CM_SD_PATH', plugin_dir_path( __FILE__ ) );
define( 'CM_SD_URL', plugin_dir_url( __FILE__ ) );

require_once CM_SD_PATH . 'includes/class-cm-sd-roles.php';
require_once CM_SD_PATH . 'includes/class-cm-sd-content.php';
require_once CM_SD_PATH . 'includes/class-cm-sd-targets.php';
require_once CM_SD_PATH . 'includes/class-cm-sd-shortcodes.php';

function cm_sd_activate() {
	CM_SD_Roles::register_roles();
	CM_SD_Content::register_post_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'cm_sd_activate' );

function cm_sd_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'cm_sd_deactivate' );

add_action( 'init', array( 'CM_SD_Roles', 'ensure_roles' ), 5 );
add_action( 'init', array( 'CM_SD_Content', 'register_post_types' ) );
add_action( 'init', array( 'CM_SD_Targets', 'handle_submission' ) );
add_action( 'wp_enqueue_scripts', 'cm_sd_register_assets' );

function cm_sd_register_assets() {
	wp_register_style( 'cm-sd-dashboard', CM_SD_URL . 'assets/css/dashboard.css', array(), CM_SD_VERSION );
	wp_register_script( 'cm-sd-dashboard', CM_SD_URL . 'assets/js/dashboard.js', array(), CM_SD_VERSION, true );
}

add_shortcode( 'cm_student_login', array( 'CM_SD_Shortcodes', 'login' ) );
add_shortcode( 'cm_student_dashboard', array( 'CM_SD_Shortcodes', 'dashboard' ) );


/**
 * Keep student accounts out of the WordPress administration area.
 *
 * Students use the front-end dashboard. Mentors retain their current
 * course-management access in this development version.
 */
function cm_sd_restrict_student_admin_access() {
	if ( ! is_user_logged_in() || wp_doing_ajax() ) {
		return;
	}

	$user = wp_get_current_user();
	if ( in_array( 'cm_student', (array) $user->roles, true ) ) {
		wp_safe_redirect( home_url( '/dashboard/' ) );
		exit;
	}
}
add_action( 'admin_init', 'cm_sd_restrict_student_admin_access' );

/**
 * Always send students to the front-end dashboard after logging in.
 *
 * @param string           $redirect_to           Default redirect destination.
 * @param string           $requested_redirect_to Requested redirect destination.
 * @param WP_User|WP_Error $user                  Authenticated user or error.
 * @return string
 */
function cm_sd_student_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( $user instanceof WP_User && in_array( 'cm_student', (array) $user->roles, true ) ) {
		return home_url( '/dashboard/' );
	}

	return $redirect_to;
}
add_filter( 'login_redirect', 'cm_sd_student_login_redirect', 10, 3 );

/**
 * Hide the WordPress admin toolbar from student accounts.
 *
 * @param bool $show Whether the toolbar should be shown.
 * @return bool
 */
function cm_sd_hide_student_admin_bar( $show ) {
	if ( is_user_logged_in() ) {
		$user = wp_get_current_user();
		if ( in_array( 'cm_student', (array) $user->roles, true ) ) {
			return false;
		}
	}

	return $show;
}
add_filter( 'show_admin_bar', 'cm_sd_hide_student_admin_bar' );
