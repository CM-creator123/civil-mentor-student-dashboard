<?php
/**
 * Plugin Name: Learning Dashboard Suite
 * Description: An independent student dashboard foundation with course enrolment, learning resources and study targets.
 * Version: 0.1.4
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Open-source contributors
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: learning-dashboard-suite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'LDS_VERSION', '0.1.4' );
define( 'LDS_FILE', __FILE__ );
define( 'LDS_PATH', plugin_dir_path( __FILE__ ) );
define( 'LDS_URL', plugin_dir_url( __FILE__ ) );

require_once LDS_PATH . 'includes/class-lds-roles.php';
require_once LDS_PATH . 'includes/class-lds-content.php';
require_once LDS_PATH . 'includes/class-lds-targets.php';
require_once LDS_PATH . 'includes/class-lds-shortcodes.php';

function lds_activate() {
	LDS_Roles::register_roles();
	LDS_Content::register_post_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'lds_activate' );

function lds_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'lds_deactivate' );

add_action( 'init', array( 'LDS_Roles', 'ensure_roles' ), 5 );
add_action( 'init', array( 'LDS_Content', 'register_post_types' ) );
add_action( 'init', array( 'LDS_Targets', 'handle_submission' ) );
add_action( 'wp_enqueue_scripts', 'lds_register_assets' );

function lds_register_assets() {
	wp_register_style( 'lds-dashboard', LDS_URL . 'assets/css/dashboard.css', array(), LDS_VERSION );
	wp_register_script( 'lds-dashboard', LDS_URL . 'assets/js/dashboard.js', array(), LDS_VERSION, true );
}

add_shortcode( 'cm_student_login', array( 'LDS_Shortcodes', 'login' ) );
add_shortcode( 'cm_student_dashboard', array( 'LDS_Shortcodes', 'dashboard' ) );


/**
 * Hide the WordPress admin toolbar from student accounts.
 *
 * @param bool $show Whether the toolbar should be shown.
 * @return bool
 */
function lds_hide_student_admin_bar( $show ) {
	if ( is_user_logged_in() ) {
		$user = wp_get_current_user();
		if ( in_array( 'student', (array) $user->roles, true ) ) {
			return false;
		}
	}

	return $show;
}
add_filter( 'show_admin_bar', 'lds_hide_student_admin_bar' );

/**
 * Redirect student accounts away from the WordPress administration area.
 *
 * Use a root-relative destination so the browser stays on the current host.
 * This avoids wp_safe_redirect() falling back to wp-admin if the configured
 * WordPress home host differs from the host used to access the site.
 */
function lds_redirect_students_from_admin() {
	if ( ! is_admin() || wp_doing_ajax() || ! is_user_logged_in() ) {
		return;
	}

	$user = wp_get_current_user();
	if ( ! in_array( 'student', (array) $user->roles, true ) ) {
		return;
	}

	nocache_headers();
	wp_redirect( '/dashboard/', 302, 'Learning Dashboard Suite' );
	exit;
}
add_action( 'admin_init', 'lds_redirect_students_from_admin', 1 );

