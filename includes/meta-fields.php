<?php
/**
 * Custom Meta Fields for Business Post Type
 */

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

/**
 * Add Meta Boxes
 */
function plugin_directory_add_meta_boxes() {
	add_meta_box(
		'business_details',
		__( 'Business Details', 'plugin-directory' ),
		'plugin_directory_business_details_callback',
		'business',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'plugin_directory_add_meta_boxes' );

/**
 * Meta Box Callback function
 */
function plugin_directory_business_details_callback( $post ) {
	// Add nonce for security
	wp_nonce_field( 'plugin_directory_save_meta_data', 'plugin_directory_meta_nonce' );

	// Get current values
	$business_name    = get_post_meta( $post->ID, '_business_name', true );
	$business_category = get_post_meta( $post->ID, '_business_category', true );
	$business_address  = get_post_meta( $post->ID, '_business_address', true );
	$business_phone    = get_post_meta( $post->ID, '_business_phone', true );
	$business_email    = get_post_meta( $post->ID, '_business_email', true );
	$business_website  = get_post_meta( $post->ID, '_business_website', true );
	$business_rating   = get_post_meta( $post->ID, '_business_rating', true );
	$business_description = get_post_meta( $post->ID, '_business_description', true );
	$is_featured         = get_post_meta( $post->ID, '_is_featured', true );

	?>
	<div class="plugin-directory-admin-card">
		<div class="plugin-directory-field-group">
			<label for="business_name"><?php _e( 'Business Name', 'plugin-directory' ); ?></label>
			<input type="text" id="business_name" name="business_name" value="<?php echo esc_attr( $business_name ); ?>" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_category"><?php _e( 'Category', 'plugin-directory' ); ?></label>
			<input type="text" id="business_category" name="business_category" value="<?php echo esc_attr( $business_category ); ?>" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_address"><?php _e( 'Address', 'plugin-directory' ); ?></label>
			<textarea id="business_address" name="business_address" rows="3" class="widefat"><?php echo esc_textarea( $business_address ); ?></textarea>
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_phone"><?php _e( 'Phone Number', 'plugin-directory' ); ?></label>
			<input type="text" id="business_phone" name="business_phone" value="<?php echo esc_attr( $business_phone ); ?>" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_email"><?php _e( 'Email', 'plugin-directory' ); ?></label>
			<input type="email" id="business_email" name="business_email" value="<?php echo esc_attr( $business_email ); ?>" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_website"><?php _e( 'Website URL', 'plugin-directory' ); ?></label>
			<input type="url" id="business_website" name="business_website" value="<?php echo esc_url( $business_website ); ?>" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_rating"><?php _e( 'Rating (1-5)', 'plugin-directory' ); ?></label>
			<input type="number" id="business_rating" name="business_rating" value="<?php echo esc_attr( $business_rating ); ?>" min="1" max="5" step="0.5" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_hours"><?php _e( 'Opening Hours', 'plugin-directory' ); ?></label>
			<input type="text" id="business_hours" name="business_hours" value="<?php echo esc_attr( $business_hours ); ?>" class="widefat">
		</div>

		<div class="plugin-directory-field-group">
			<label for="business_description"><?php _e( 'Short Description', 'plugin-directory' ); ?></label>
			<textarea id="business_description" name="business_description" rows="2" class="widefat" placeholder="<?php _e( 'A brief summary of the business (e.g., "Fresh food and family dining")', 'plugin-directory' ); ?>"><?php echo esc_textarea( $business_description ); ?></textarea>
		</div>

		<div class="plugin-directory-field-group plugin-directory-checkbox-group">
			<label for="is_featured">
				<input type="checkbox" id="is_featured" name="is_featured" value="1" <?php checked( $is_featured, 1 ); ?>>
				<?php _e( 'Featured / Premium Listing', 'plugin-directory' ); ?>
			</label>
		</div>
	</div>
	<?php
}

/**
 * Save Meta Data
 */
function plugin_directory_save_meta_data( $post_id ) {
	// Check if nonce is set
	if ( ! isset( $_POST['plugin_directory_meta_nonce'] ) ) {
		return;
	}

	// Verify nonce
	if ( ! wp_verify_nonce( $_POST['plugin_directory_meta_nonce'], 'plugin_directory_save_meta_data' ) ) {
		return;
	}

	// Check if not an auto-save
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// Check permissions
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Sanitize and save data
	if ( isset( $_POST['business_name'] ) ) {
		update_post_meta( $post_id, '_business_name', sanitize_text_field( $_POST['business_name'] ) );
	}
	if ( isset( $_POST['business_category'] ) ) {
		update_post_meta( $post_id, '_business_category', sanitize_text_field( $_POST['business_category'] ) );
	}
	if ( isset( $_POST['business_address'] ) ) {
		update_post_meta( $post_id, '_business_address', sanitize_textarea_field( $_POST['business_address'] ) );
	}
	if ( isset( $_POST['business_phone'] ) ) {
		update_post_meta( $post_id, '_business_phone', sanitize_text_field( $_POST['business_phone'] ) );
	}
	if ( isset( $_POST['business_email'] ) ) {
		update_post_meta( $post_id, '_business_email', sanitize_email( $_POST['business_email'] ) );
	}
	if ( isset( $_POST['business_website'] ) ) {
		update_post_meta( $post_id, '_business_website', esc_url_raw( $_POST['business_website'] ) );
	}
	if ( isset( $_POST['business_rating'] ) ) {
		update_post_meta( $post_id, '_business_rating', sanitize_text_field( $_POST['business_rating'] ) );
	}
	if ( isset( $_POST['business_hours'] ) ) {
		update_post_meta( $post_id, '_business_hours', sanitize_text_field( $_POST['business_hours'] ) );
	}
	if ( isset( $_POST['business_description'] ) ) {
		update_post_meta( $post_id, '_business_description', sanitize_textarea_field( $_POST['business_description'] ) );
	}
	
	// Checkbox logic
	$is_featured = isset( $_POST['is_featured'] ) ? 1 : 0;
	update_post_meta( $post_id, '_is_featured', $is_featured );
}
add_action( 'save_post', 'plugin_directory_save_meta_data' );
