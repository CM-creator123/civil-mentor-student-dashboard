<?php
/**
 * Front-end login and dashboard shortcodes.
 *
 * @package CivilMentorStudentDashboard
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CM_SD_Shortcodes {
	public static function login() {
		if ( is_user_logged_in() ) {
			return '<div class="cm-sd-panel"><p>' . esc_html__( 'You are already logged in.', 'civil-mentor-student-dashboard' ) . ' <a href="' . esc_url( home_url( '/dashboard/' ) ) . '">' . esc_html__( 'Open dashboard', 'civil-mentor-student-dashboard' ) . '</a></p></div>';
		}
		$redirect = home_url( '/dashboard/' );
		if ( isset( $_GET['redirect_to'] ) ) {
			$candidate = esc_url_raw( wp_unslash( $_GET['redirect_to'] ) );
			$redirect = wp_validate_redirect( $candidate, $redirect );
		}
		ob_start();
		?>
		<div class="cm-sd-login-wrap">
			<div class="cm-sd-login-brand">CIVIL MENTOR</div>
			<div class="cm-sd-panel cm-sd-login-panel">
				<p class="cm-sd-eyebrow"><?php esc_html_e( 'STUDENT PORTAL', 'civil-mentor-student-dashboard' ); ?></p>
				<h1><?php esc_html_e( 'Welcome back', 'civil-mentor-student-dashboard' ); ?></h1>
				<p class="cm-sd-muted"><?php esc_html_e( 'Log in to continue your preparation.', 'civil-mentor-student-dashboard' ); ?></p>
				<?php
				wp_login_form( array(
					'echo' => true, 'redirect' => $redirect, 'remember' => true, 'form_id' => 'cm-sd-loginform',
					'label_username' => __( 'Username or email', 'civil-mentor-student-dashboard' ),
					'label_password' => __( 'Password', 'civil-mentor-student-dashboard' ),
					'label_remember' => __( 'Remember me', 'civil-mentor-student-dashboard' ),
					'label_log_in' => __( 'Log in', 'civil-mentor-student-dashboard' ),
				) );
				?>
				<p class="cm-sd-login-help"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'civil-mentor-student-dashboard' ); ?></a></p>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function dashboard() {
		if ( ! is_user_logged_in() ) {
			$login_url = add_query_arg( 'redirect_to', rawurlencode( get_permalink() ), home_url( '/student-login/' ) );
			return '<div class="cm-sd-panel"><p>' . esc_html__( 'Please log in to access your dashboard.', 'civil-mentor-student-dashboard' ) . ' <a href="' . esc_url( $login_url ) . '">' . esc_html__( 'Student login', 'civil-mentor-student-dashboard' ) . '</a></p></div>';
		}

		wp_enqueue_style( 'cm-sd-dashboard' );
		wp_enqueue_script( 'cm-sd-dashboard' );
		$user = wp_get_current_user();
		$is_student = in_array( 'cm_student', (array) $user->roles, true );
		$is_mentor = in_array( 'cm_mentor', (array) $user->roles, true );
		$courses = array();
		$resources = array();

		if ( $is_student ) {
			$all_courses = get_posts( array(
				'post_type' => 'cm_course', 'post_status' => 'publish', 'numberposts' => -1,
				'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true,
			) );
			foreach ( $all_courses as $course ) {
				$enrolled_ids = get_post_meta( $course->ID, '_cm_sd_enrolled_user_ids', true );
				if ( is_array( $enrolled_ids ) && in_array( (int) $user->ID, array_map( 'absint', $enrolled_ids ), true ) ) { $courses[] = $course; }
			}
			if ( ! empty( $courses ) ) {
				$course_ids = wp_list_pluck( $courses, 'ID' );
				$resources = get_posts( array(
					'post_type' => 'cm_resource', 'post_status' => 'publish', 'numberposts' => -1,
					'meta_query' => array( array( 'key' => '_cm_sd_course_id', 'value' => $course_ids, 'compare' => 'IN' ) ),
					'no_found_rows' => true,
				) );
			}
		}

		$targets = get_user_meta( $user->ID, '_cm_sd_targets', true );
		if ( ! is_array( $targets ) ) { $targets = array(); }

		ob_start();
		?>
		<div class="cm-sd-app">
			<aside class="cm-sd-sidebar">
				<a class="cm-sd-brand" href="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>">CIVIL MENTOR</a>
				<p class="cm-sd-sidebar-label"><?php esc_html_e( 'LEARNING SPACE', 'civil-mentor-student-dashboard' ); ?></p>
				<nav aria-label="<?php esc_attr_e( 'Student dashboard navigation', 'civil-mentor-student-dashboard' ); ?>">
					<a class="is-active" href="#cm-overview"><?php esc_html_e( 'Overview', 'civil-mentor-student-dashboard' ); ?></a>
					<a href="#cm-courses"><?php esc_html_e( 'My courses', 'civil-mentor-student-dashboard' ); ?></a>
					<a href="#cm-targets"><?php esc_html_e( 'Study targets', 'civil-mentor-student-dashboard' ); ?></a>
					<a href="#cm-resources"><?php esc_html_e( 'Resources', 'civil-mentor-student-dashboard' ); ?></a>
				</nav>
				<a class="cm-sd-logout" href="<?php echo esc_url( wp_logout_url( home_url( '/student-login/' ) ) ); ?>"><?php esc_html_e( 'Log out', 'civil-mentor-student-dashboard' ); ?></a>
			</aside>
			<main class="cm-sd-main">
				<header class="cm-sd-header" id="cm-overview">
					<div><p class="cm-sd-eyebrow"><?php esc_html_e( 'YOUR PREPARATION, IN ONE PLACE', 'civil-mentor-student-dashboard' ); ?></p>
					<h1><?php echo esc_html( sprintf( __( 'Welcome, %s', 'civil-mentor-student-dashboard' ), $user->display_name ) ); ?></h1>
					<p class="cm-sd-muted"><?php esc_html_e( 'Keep your learning organised and your preparation moving forward.', 'civil-mentor-student-dashboard' ); ?></p></div>
					<div class="cm-sd-avatar" aria-hidden="true"><?php echo esc_html( strtoupper( substr( $user->display_name, 0, 1 ) ) ); ?></div>
				</header>

				<?php if ( $is_student ) : ?>
					<div class="cm-sd-stats">
						<div class="cm-sd-stat"><span><?php esc_html_e( 'Enrolled courses', 'civil-mentor-student-dashboard' ); ?></span><strong><?php echo esc_html( (string) count( $courses ) ); ?></strong></div>
						<div class="cm-sd-stat"><span><?php esc_html_e( 'Learning resources', 'civil-mentor-student-dashboard' ); ?></span><strong><?php echo esc_html( (string) count( $resources ) ); ?></strong></div>
						<div class="cm-sd-stat"><span><?php esc_html_e( 'My study targets', 'civil-mentor-student-dashboard' ); ?></span><strong><?php echo esc_html( (string) count( $targets ) ); ?></strong></div>
					</div>
					<section class="cm-sd-panel" id="cm-courses">
						<p class="cm-sd-eyebrow"><?php esc_html_e( 'YOUR LEARNING', 'civil-mentor-student-dashboard' ); ?></p><h2><?php esc_html_e( 'My courses', 'civil-mentor-student-dashboard' ); ?></h2>
						<?php if ( empty( $courses ) ) : ?>
							<p class="cm-sd-muted"><?php esc_html_e( 'No courses have been assigned to your account yet. Please contact the Civil Mentor team if you think this is incorrect.', 'civil-mentor-student-dashboard' ); ?></p>
						<?php else : ?>
							<div class="cm-sd-course-grid"><?php foreach ( $courses as $course ) : ?>
								<article class="cm-sd-course-card"><span class="cm-sd-course-tag"><?php esc_html_e( 'YOUR COURSE', 'civil-mentor-student-dashboard' ); ?></span><h3><?php echo esc_html( get_the_title( $course ) ); ?></h3><div class="cm-sd-course-description"><?php echo wp_kses_post( wpautop( $course->post_content ) ); ?></div></article>
							<?php endforeach; ?></div>
						<?php endif; ?>
					</section>
					<?php echo CM_SD_Targets::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<section class="cm-sd-panel" id="cm-resources">
						<p class="cm-sd-eyebrow"><?php esc_html_e( 'STUDY MATERIAL', 'civil-mentor-student-dashboard' ); ?></p><h2><?php esc_html_e( 'Learning resources', 'civil-mentor-student-dashboard' ); ?></h2>
						<?php if ( empty( $resources ) ) : ?><p class="cm-sd-muted"><?php esc_html_e( 'Resources for your enrolled courses will appear here.', 'civil-mentor-student-dashboard' ); ?></p>
						<?php else : ?><ul class="cm-sd-resource-list"><?php foreach ( $resources as $resource ) : ?><li><h3><?php echo esc_html( get_the_title( $resource ) ); ?></h3><div><?php echo wp_kses_post( wpautop( $resource->post_content ) ); ?></div></li><?php endforeach; ?></ul><?php endif; ?>
					</section>
				<?php elseif ( $is_mentor ) : ?>
					<section class="cm-sd-panel"><p class="cm-sd-eyebrow"><?php esc_html_e( 'MENTOR WORKSPACE', 'civil-mentor-student-dashboard' ); ?></p><h2><?php esc_html_e( 'Welcome to your mentor workspace', 'civil-mentor-student-dashboard' ); ?></h2><p class="cm-sd-muted"><?php esc_html_e( 'You can manage course content authored by you from the WordPress administration area. Assigned-student target reviews and mentor communication are planned for a future release.', 'civil-mentor-student-dashboard' ); ?></p><a class="cm-sd-button-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=cm_course' ) ); ?>"><?php esc_html_e( 'Manage courses', 'civil-mentor-student-dashboard' ); ?></a></section>
				<?php else : ?>
					<section class="cm-sd-panel"><h2><?php esc_html_e( 'Dashboard access', 'civil-mentor-student-dashboard' ); ?></h2><p class="cm-sd-muted"><?php esc_html_e( 'This account does not have the Student or Mentor role. Please contact the website administrator.', 'civil-mentor-student-dashboard' ); ?></p></section>
				<?php endif; ?>
			</main>
		</div>
		<?php
		return ob_get_clean();
	}
}
