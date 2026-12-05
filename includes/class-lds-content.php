<?php
/**
 * Private course and resource post types.
 *
 * @package LearningDashboardSuite
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class LDS_Content {
	public static function register_post_types() {
		register_post_type( 'lds_course', array(
			'labels' => array(
				'name' => __( 'Student Courses', 'learning-dashboard-suite' ),
				'singular_name' => __( 'Student Course', 'learning-dashboard-suite' ),
				'add_new_item' => __( 'Add Student Course', 'learning-dashboard-suite' ),
				'edit_item' => __( 'Edit Student Course', 'learning-dashboard-suite' ),
			),
			'public' => false, 'show_ui' => true, 'show_in_menu' => true,
			'show_in_rest' => false, 'exclude_from_search' => true,
			'publicly_queryable' => false, 'has_archive' => false,
			'supports' => array( 'title', 'editor', 'thumbnail', 'author' ),
			'menu_icon' => 'dashicons-welcome-learn-more',
			'capability_type' => array( 'lds_course', 'lds_courses' ), 'map_meta_cap' => true,
		) );

		register_post_type( 'lds_resource', array(
			'labels' => array(
				'name' => __( 'Learning Resources', 'learning-dashboard-suite' ),
				'singular_name' => __( 'Learning Resource', 'learning-dashboard-suite' ),
				'add_new_item' => __( 'Add Learning Resource', 'learning-dashboard-suite' ),
				'edit_item' => __( 'Edit Learning Resource', 'learning-dashboard-suite' ),
			),
			'public' => false, 'show_ui' => true, 'show_in_menu' => true,
			'show_in_rest' => false, 'exclude_from_search' => true,
			'publicly_queryable' => false, 'has_archive' => false,
			'supports' => array( 'title', 'editor', 'author' ),
			'menu_icon' => 'dashicons-media-document',
			'capability_type' => array( 'lds_resource', 'lds_resources' ), 'map_meta_cap' => true,
		) );

		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_lds_course', array( __CLASS__, 'save_enrolments' ) );
		add_action( 'save_post_lds_resource', array( __CLASS__, 'save_resource_course' ) );
	}

	public static function add_meta_boxes() {
		add_meta_box( 'lds-course-enrolments', __( 'Student Enrolments', 'learning-dashboard-suite' ), array( __CLASS__, 'render_enrolment_box' ), 'lds_course', 'side', 'default' );
		add_meta_box( 'lds-resource-course', __( 'Associated Course', 'learning-dashboard-suite' ), array( __CLASS__, 'render_resource_course_box' ), 'lds_resource', 'side', 'default' );
	}

	public static function render_enrolment_box( $post ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			echo '<p>' . esc_html__( 'Enrolments are managed by an administrator.', 'learning-dashboard-suite' ) . '</p>';
			return;
		}
		$user_ids = get_post_meta( $post->ID, '_lds_enrolled_user_ids', true );
		$value = is_array( $user_ids ) ? implode( ', ', array_map( 'absint', $user_ids ) ) : '';
		wp_nonce_field( 'lds_save_enrolments_' . $post->ID, 'lds_enrolments_nonce' );
		echo '<p>' . esc_html__( 'Enter WordPress student user IDs separated by commas. Only these students will see this course.', 'learning-dashboard-suite' ) . '</p>';
		echo '<label class="screen-reader-text" for="lds-enrolled-user-ids">' . esc_html__( 'Enrolled student user IDs', 'learning-dashboard-suite' ) . '</label>';
		echo '<input type="text" class="widefat" id="lds-enrolled-user-ids" name="lds_enrolled_user_ids" value="' . esc_attr( $value ) . '" placeholder="e.g. 14, 28, 35">';
	}

	public static function save_enrolments( $post_id ) {
		if ( ! isset( $_POST['lds_enrolments_nonce'] ) ) { return; }
		$nonce = sanitize_text_field( wp_unslash( $_POST['lds_enrolments_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'lds_save_enrolments_' . $post_id ) ) { return; }
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'manage_options' ) ) { return; }

		$raw = isset( $_POST['lds_enrolled_user_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['lds_enrolled_user_ids'] ) ) : '';
		$parts = preg_split( '/[,\s]+/', trim( $raw ) );
		$user_ids = array();
		foreach ( $parts as $part ) {
			$user_id = absint( $part );
			if ( $user_id && get_user_by( 'id', $user_id ) ) { $user_ids[] = $user_id; }
		}
		update_post_meta( $post_id, '_lds_enrolled_user_ids', array_values( array_unique( $user_ids ) ) );
	}

	public static function render_resource_course_box( $post ) {
		$selected = absint( get_post_meta( $post->ID, '_lds_course_id', true ) );
		$args = array( 'post_type' => 'lds_course', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' );
		if ( ! current_user_can( 'manage_options' ) ) { $args['author'] = get_current_user_id(); }
		$courses = get_posts( $args );
		wp_nonce_field( 'lds_save_resource_course_' . $post->ID, 'lds_resource_course_nonce' );
		echo '<label for="lds-course-id">' . esc_html__( 'Course', 'learning-dashboard-suite' ) . '</label>';
		echo '<select class="widefat" id="lds-course-id" name="lds_course_id">';
		echo '<option value="0">' . esc_html__( 'Select a course', 'learning-dashboard-suite' ) . '</option>';
		foreach ( $courses as $course ) {
			printf( '<option value="%1$d" %2$s>%3$s</option>', absint( $course->ID ), selected( $selected, $course->ID, false ), esc_html( get_the_title( $course ) ) );
		}
		echo '</select>';
	}

	public static function save_resource_course( $post_id ) {
		if ( ! isset( $_POST['lds_resource_course_nonce'] ) ) { return; }
		$nonce = sanitize_text_field( wp_unslash( $_POST['lds_resource_course_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'lds_save_resource_course_' . $post_id ) ) { return; }
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		$course_id = isset( $_POST['lds_course_id'] ) ? absint( $_POST['lds_course_id'] ) : 0;
		if ( $course_id && 'lds_course' !== get_post_type( $course_id ) ) { $course_id = 0; }
		if ( $course_id && ! current_user_can( 'edit_post', $course_id ) && ! current_user_can( 'manage_options' ) ) { return; }
		update_post_meta( $post_id, '_lds_course_id', $course_id );
	}
}
