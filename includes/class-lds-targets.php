<?php
/**
 * Student-owned study targets.
 *
 * @package LearningDashboardSuite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class LDS_Targets {
	public static function handle_submission() {
		if ( ! is_user_logged_in() || ! isset( $_POST['lds_action'] ) || 'add_target' !== sanitize_key( wp_unslash( $_POST['lds_action'] ) ) ) { return; }
		if ( ! isset( $_POST['lds_target_nonce'] ) ) { return; }
		$nonce = sanitize_text_field( wp_unslash( $_POST['lds_target_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'lds_add_target' ) ) { return; }
		$title = isset( $_POST['lds_target_title'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['lds_target_title'] ) ) ) : '';
		if ( '' === $title || strlen( $title ) > 180 ) { return; }

		$user_id = get_current_user_id();
		$targets = get_user_meta( $user_id, '_lds_targets', true );
		if ( ! is_array( $targets ) ) { $targets = array(); }
		$targets[] = array( 'id' => wp_generate_uuid4(), 'title' => $title, 'created' => current_time( 'mysql' ), 'done' => false );
		update_user_meta( $user_id, '_lds_targets', $targets );

		$redirect = wp_get_referer();
		if ( ! $redirect ) { $redirect = home_url( '/dashboard/' ); }
		wp_safe_redirect( add_query_arg( 'cm_target_added', '1', $redirect ) );
		exit;
	}

	public static function render() {
		$user_id = get_current_user_id();
		$targets = get_user_meta( $user_id, '_lds_targets', true );
		if ( ! is_array( $targets ) ) { $targets = array(); }
		ob_start();
		?>
		<section class="lds-panel" id="cm-targets">
			<div class="lds-section-heading">
				<div><p class="lds-eyebrow"><?php esc_html_e( 'STAY CONSISTENT', 'learning-dashboard-suite' ); ?></p><h2><?php esc_html_e( 'My study targets', 'learning-dashboard-suite' ); ?></h2></div>
				<span class="lds-count"><?php echo esc_html( (string) count( $targets ) ); ?></span>
			</div>
			<form method="post" class="lds-target-form">
				<label class="screen-reader-text" for="lds-target-title"><?php esc_html_e( 'New study target', 'learning-dashboard-suite' ); ?></label>
				<input id="lds-target-title" name="lds_target_title" type="text" maxlength="180" placeholder="<?php esc_attr_e( 'e.g. Revise Fundamental Rights', 'learning-dashboard-suite' ); ?>" required>
				<?php wp_nonce_field( 'lds_add_target', 'lds_target_nonce' ); ?>
				<input type="hidden" name="lds_action" value="add_target">
				<button type="submit"><?php esc_html_e( 'Add target', 'learning-dashboard-suite' ); ?></button>
			</form>
			<?php if ( empty( $targets ) ) : ?>
				<p class="lds-muted"><?php esc_html_e( 'Your study targets will appear here. Start by adding your first target.', 'learning-dashboard-suite' ); ?></p>
			<?php else : ?>
				<ul class="lds-target-list">
					<?php foreach ( array_reverse( $targets ) as $target ) : ?>
						<li><span class="lds-target-dot" aria-hidden="true"></span><span><?php echo esc_html( isset( $target['title'] ) ? $target['title'] : '' ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
		<?php
		return ob_get_clean();
	}
}
