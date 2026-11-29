<?php
/**
 * Plugin Name: Civil Mentor Student Dashboard
 * Description: An independent student dashboard foundation with course enrolment, learning resources and study targets.
 * Version: 0.1.3
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Civil Mentor contributors
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: civil-mentor-student-dashboard
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'CM_SD_VERSION', '0.1.3' );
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

/**
 * Redirect student accounts away from the WordPress administration area.
 *
 * Use a root-relative destination so the browser stays on the current host.
 * This avoids wp_safe_redirect() falling back to wp-admin if the configured
 * WordPress home host differs from the host used to access the site.
 */
function cm_sd_redirect_students_from_admin() {
	if ( ! is_admin() || wp_doing_ajax() || ! is_user_logged_in() ) {
		return;
	}

	$user = wp_get_current_user();
	if ( ! in_array( 'cm_student', (array) $user->roles, true ) ) {
		return;
	}

	nocache_headers();
	wp_redirect( '/dashboard/', 302, 'Civil Mentor Student Dashboard' );
	exit;
}
add_action( 'admin_init', 'cm_sd_redirect_students_from_admin', 1 );

