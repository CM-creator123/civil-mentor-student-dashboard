<?php
/**
 * Student-owned study targets.
 *
 * @package CivilMentorStudentDashboard
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CM_SD_Targets {
	public static function handle_submission() {
		if ( ! is_user_logged_in() || ! isset( $_POST['cm_sd_action'] ) || 'add_target' !== sanitize_key( wp_unslash( $_POST['cm_sd_action'] ) ) ) { return; }
		if ( ! isset( $_POST['cm_sd_target_nonce'] ) ) { return; }
		$nonce = sanitize_text_field( wp_unslash( $_POST['cm_sd_target_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'cm_sd_add_target' ) ) { return; }
		$title = isset( $_POST['cm_sd_target_title'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['cm_sd_target_title'] ) ) ) : '';
		if ( '' === $title || strlen( $title ) > 180 ) { return; }

		$user_id = get_current_user_id();
		$targets = get_user_meta( $user_id, '_cm_sd_targets', true );
		if ( ! is_array( $targets ) ) { $targets = array(); }
		$targets[] = array( 'id' => wp_generate_uuid4(), 'title' => $title, 'created' => current_time( 'mysql' ), 'done' => false );
		update_user_meta( $user_id, '_cm_sd_targets', $targets );

		$redirect = wp_get_referer();
		if ( ! $redirect ) { $redirect = home_url( '/dashboard/' ); }
		wp_safe_redirect( add_query_arg( 'cm_target_added', '1', $redirect ) );
		exit;
	}

	public static function render() {
		$user_id = get_current_user_id();
		$targets = get_user_meta( $user_id, '_cm_sd_targets', true );
		if ( ! is_array( $targets ) ) { $targets = array(); }
		ob_start();
		?>
		<section class="cm-sd-panel" id="cm-targets">
			<div class="cm-sd-section-heading">
				<div><p class="cm-sd-eyebrow"><?php esc_html_e( 'STAY CONSISTENT', 'civil-mentor-student-dashboard' ); ?></p><h2><?php esc_html_e( 'My study targets', 'civil-mentor-student-dashboard' ); ?></h2></div>
				<span class="cm-sd-count"><?php echo esc_html( (string) count( $targets ) ); ?></span>
			</div>
			<form method="post" class="cm-sd-target-form">
				<label class="screen-reader-text" for="cm-sd-target-title"><?php esc_html_e( 'New study target', 'civil-mentor-student-dashboard' ); ?></label>
				<input id="cm-sd-target-title" name="cm_sd_target_title" type="text" maxlength="180" placeholder="<?php esc_attr_e( 'e.g. Revise Fundamental Rights', 'civil-mentor-student-dashboard' ); ?>" required>
				<?php wp_nonce_field( 'cm_sd_add_target', 'cm_sd_target_nonce' ); ?>
				<input type="hidden" name="cm_sd_action" value="add_target">
				<button type="submit"><?php esc_html_e( 'Add target', 'civil-mentor-student-dashboard' ); ?></button>
			</form>
			<?php if ( empty( $targets ) ) : ?>
				<p class="cm-sd-muted"><?php esc_html_e( 'Your study targets will appear here. Start by adding your first target.', 'civil-mentor-student-dashboard' ); ?></p>
			<?php else : ?>
				<ul class="cm-sd-target-list">
					<?php foreach ( array_reverse( $targets ) as $target ) : ?>
						<li><span class="cm-sd-target-dot" aria-hidden="true"></span><span><?php echo esc_html( isset( $target['title'] ) ? $target['title'] : '' ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
		<?php
		return ob_get_clean();
	}
}
