<?php
/**
 * Front-end login and dashboard shortcodes.
 *
 * @package LearningDashboardSuite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class LDS_Shortcodes {
	public static function login() {
		if ( is_user_logged_in() ) {
			return '<div class="lds-panel"><p>' . esc_html__( 'You are already logged in.', 'learning-dashboard-suite' ) . ' <a href="' . esc_url( home_url( '/dashboard/' ) ) . '">' . esc_html__( 'Open dashboard', 'learning-dashboard-suite' ) . '</a></p></div>';
		}
		$redirect = home_url( '/dashboard/' );
		if ( isset( $_GET['redirect_to'] ) ) {
			$candidate = esc_url_raw( wp_unslash( $_GET['redirect_to'] ) );
			$redirect = wp_validate_redirect( $candidate, $redirect );
		}
		ob_start();
		?>
		<div class="lds-login-wrap">
			<div class="lds-login-brand">LEARNING DASHBOARD</div>
			<div class="lds-panel lds-login-panel">
				<p class="lds-eyebrow"><?php esc_html_e( 'STUDENT PORTAL', 'learning-dashboard-suite' ); ?></p>
				<h1><?php esc_html_e( 'Welcome back', 'learning-dashboard-suite' ); ?></h1>
				<p class="lds-muted"><?php esc_html_e( 'Log in to continue your preparation.', 'learning-dashboard-suite' ); ?></p>
				<?php
				wp_login_form( array(
					'echo' => true, 'redirect' => $redirect, 'remember' => true, 'form_id' => 'lds-loginform',
					'label_username' => __( 'Username or email', 'learning-dashboard-suite' ),
					'label_password' => __( 'Password', 'learning-dashboard-suite' ),
					'label_remember' => __( 'Remember me', 'learning-dashboard-suite' ),
					'label_log_in' => __( 'Log in', 'learning-dashboard-suite' ),
				) );
				?>
				<p class="lds-login-help"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'learning-dashboard-suite' ); ?></a></p>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function dashboard() {
		if ( ! is_user_logged_in() ) {
			$login_url = add_query_arg( 'redirect_to', rawurlencode( get_permalink() ), home_url( '/student-login/' ) );
			return '<div class="lds-panel"><p>' . esc_html__( 'Please log in to access your dashboard.', 'learning-dashboard-suite' ) . ' <a href="' . esc_url( $login_url ) . '">' . esc_html__( 'Student login', 'learning-dashboard-suite' ) . '</a></p></div>';
		}

		wp_enqueue_style( 'lds-dashboard' );
		wp_enqueue_script( 'lds-dashboard' );
		$user = wp_get_current_user();
		$is_student = in_array( 'student', (array) $user->roles, true );
		$is_mentor = in_array( 'mentor', (array) $user->roles, true );
		$courses = array();
		$resources = array();

		if ( $is_student ) {
			$all_courses = get_posts( array(
				'post_type' => 'lds_course', 'post_status' => 'publish', 'numberposts' => -1,
				'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true,
			) );
			foreach ( $all_courses as $course ) {
				$enrolled_ids = get_post_meta( $course->ID, '_lds_enrolled_user_ids', true );
				if ( is_array( $enrolled_ids ) && in_array( (int) $user->ID, array_map( 'absint', $enrolled_ids ), true ) ) { $courses[] = $course; }
			}
			if ( ! empty( $courses ) ) {
				$course_ids = wp_list_pluck( $courses, 'ID' );
				$resources = get_posts( array(
					'post_type' => 'lds_resource', 'post_status' => 'publish', 'numberposts' => -1,
					'meta_query' => array( array( 'key' => '_lds_course_id', 'value' => $course_ids, 'compare' => 'IN' ) ),
					'no_found_rows' => true,
				) );
			}
		}

		$targets = get_user_meta( $user->ID, '_lds_targets', true );
		if ( ! is_array( $targets ) ) { $targets = array(); }

		ob_start();
		?>
		<div class="lds-app">
			<aside class="lds-sidebar">
				<a class="lds-brand" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>">LEARNING DASHBOARD</a>
				<p class="lds-sidebar-label"><?php esc_html_e( 'LEARNING SPACE', 'learning-dashboard-suite' ); ?></p>
				<nav aria-label="<?php esc_attr_e( 'Student dashboard navigation', 'learning-dashboard-suite' ); ?>">
					<a class="is-active" href="#cm-overview"><?php esc_html_e( 'Overview', 'learning-dashboard-suite' ); ?></a>
					<a href="#cm-courses"><?php esc_html_e( 'My courses', 'learning-dashboard-suite' ); ?></a>
					<a href="#cm-targets"><?php esc_html_e( 'Study targets', 'learning-dashboard-suite' ); ?></a>
					<a href="#cm-resources"><?php esc_html_e( 'Resources', 'learning-dashboard-suite' ); ?></a>
				</nav>
				<a class="lds-logout" href="<?php echo esc_url( wp_logout_url( home_url( '/student-login/' ) ) ); ?>"><?php esc_html_e( 'Log out', 'learning-dashboard-suite' ); ?></a>
			</aside>
			<main class="lds-main">
				<header class="lds-header" id="cm-overview">
					<div><p class="lds-eyebrow"><?php esc_html_e( 'YOUR PREPARATION, IN ONE PLACE', 'learning-dashboard-suite' ); ?></p>
					<h1><?php echo esc_html( sprintf( __( 'Welcome, %s', 'learning-dashboard-suite' ), $user->display_name ) ); ?></h1>
					<p class="lds-muted"><?php esc_html_e( 'Keep your learning organised and your preparation moving forward.', 'learning-dashboard-suite' ); ?></p></div>
					<div class="lds-avatar" aria-hidden="true"><?php echo esc_html( strtoupper( substr( $user->display_name, 0, 1 ) ) ); ?></div>
				</header>

				<?php if ( $is_student ) : ?>
					<div class="lds-stats">
						<div class="lds-stat"><span><?php esc_html_e( 'Enrolled courses', 'learning-dashboard-suite' ); ?></span><strong><?php echo esc_html( (string) count( $courses ) ); ?></strong></div>
						<div class="lds-stat"><span><?php esc_html_e( 'Learning resources', 'learning-dashboard-suite' ); ?></span><strong><?php echo esc_html( (string) count( $resources ) ); ?></strong></div>
						<div class="lds-stat"><span><?php esc_html_e( 'My study targets', 'learning-dashboard-suite' ); ?></span><strong><?php echo esc_html( (string) count( $targets ) ); ?></strong></div>
					</div>
					<section class="lds-panel" id="cm-courses">
						<p class="lds-eyebrow"><?php esc_html_e( 'YOUR LEARNING', 'learning-dashboard-suite' ); ?></p><h2><?php esc_html_e( 'My courses', 'learning-dashboard-suite' ); ?></h2>
						<?php if ( empty( $courses ) ) : ?>
							<p class="lds-muted"><?php esc_html_e( 'No courses have been assigned to your account yet. Please contact the your site administrator if you think this is incorrect.', 'learning-dashboard-suite' ); ?></p>
						<?php else : ?>
							<div class="lds-course-grid"><?php foreach ( $courses as $course ) : ?>
								<article class="lds-course-card"><span class="lds-course-tag"><?php esc_html_e( 'YOUR COURSE', 'learning-dashboard-suite' ); ?></span><h3><?php echo esc_html( get_the_title( $course ) ); ?></h3><div class="lds-course-description"><?php echo wp_kses_post( wpautop( $course->post_content ) ); ?></div></article>
							<?php endforeach; ?></div>
						<?php endif; ?>
					</section>
					<?php echo LDS_Targets::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<section class="lds-panel" id="cm-resources">
						<p class="lds-eyebrow"><?php esc_html_e( 'STUDY MATERIAL', 'learning-dashboard-suite' ); ?></p><h2><?php esc_html_e( 'Learning resources', 'learning-dashboard-suite' ); ?></h2>
						<?php if ( empty( $resources ) ) : ?><p class="lds-muted"><?php esc_html_e( 'Resources for your enrolled courses will appear here.', 'learning-dashboard-suite' ); ?></p>
						<?php else : ?><ul class="lds-resource-list"><?php foreach ( $resources as $resource ) : ?><li><h3><?php echo esc_html( get_the_title( $resource ) ); ?></h3><div><?php echo wp_kses_post( wpautop( $resource->post_content ) ); ?></div></li><?php endforeach; ?></ul><?php endif; ?>
					</section>
				<?php elseif ( $is_mentor ) : ?>
					<section class="lds-panel"><p class="lds-eyebrow"><?php esc_html_e( 'MENTOR WORKSPACE', 'learning-dashboard-suite' ); ?></p><h2><?php esc_html_e( 'Welcome to your mentor workspace', 'learning-dashboard-suite' ); ?></h2><p class="lds-muted"><?php esc_html_e( 'You can manage course content authored by you from the WordPress administration area. Assigned-student target reviews and mentor communication are planned for a future release.', 'learning-dashboard-suite' ); ?></p><a class="lds-button-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=lds_course' ) ); ?>"><?php esc_html_e( 'Manage courses', 'learning-dashboard-suite' ); ?></a></section>
				<?php else : ?>
					<section class="lds-panel"><h2><?php esc_html_e( 'Dashboard access', 'learning-dashboard-suite' ); ?></h2><p class="lds-muted"><?php esc_html_e( 'This account does not have the Student or Mentor role. Please contact the website administrator.', 'learning-dashboard-suite' ); ?></p></section>
				<?php endif; ?>
			</main>
		</div>
		<?php
		return ob_get_clean();
	}
}
