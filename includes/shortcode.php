<?php
/**
 * Shortcode and AJAX Filtering
 */

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

/**
 * Register Shortcode: [plugin_directory]
 */
function plugin_directory_shortcode( $atts ) {
	ob_start();
	?>
	<div class="plugin-directory-container" id="plugin-directory-app">
		<div class="plugin-directory-main-wrapper">
			<!-- Sidebar Filter (Left) -->
			<aside class="plugin-directory-sidebar">
				<div class="plugin-directory-filter-section">
					<h4 class="sidebar-title"><?php _e( 'Filter Results', 'plugin-directory' ); ?></h4>
					<form id="plugin-directory-filter-form" class="plugin-directory-filter-form">
						<div class="filter-field">
							<label><?php _e( 'Keyword', 'plugin-directory' ); ?></label>
							<div class="input-with-icon">
								<span class="dashicons dashicons-search"></span>
								<input type="text" name="search" placeholder="<?php _e( 'e.g. Pizza, Salon...', 'plugin-directory' ); ?>">
							</div>
						</div>
						<div class="filter-field">
							<label><?php _e( 'Category', 'plugin-directory' ); ?></label>
							<div class="input-with-icon">
								<span class="dashicons dashicons-category"></span>
								<input type="text" name="category" placeholder="<?php _e( 'e.g. Restaurant...', 'plugin-directory' ); ?>">
							</div>
						</div>
						<div class="filter-field">
							<label><?php _e( 'Location', 'plugin-directory' ); ?></label>
							<div class="input-with-icon">
								<span class="dashicons dashicons-location"></span>
								<input type="text" name="location" placeholder="<?php _e( 'e.g. Kathmandu...', 'plugin-directory' ); ?>">
							</div>
						</div>
						<div class="filter-field action-field">
							<button type="submit" class="btn-filter-submit">
								<?php _e( 'Search', 'plugin-directory' ); ?>
							</button>
						</div>
					</form>
				</div>
			</aside>

			<!-- Results Area (Right) -->
			<div class="plugin-directory-results-column">
				<div id="plugin-directory-results" class="plugin-directory-grid">
					<?php plugin_directory_render_results(); ?>
				</div>

				<!-- Loader -->
				<div id="plugin-directory-loader" style="display:none; text-align:center; padding:20px;">
					<span class="spinner is-active"></span>
				</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'plugin_directory', 'plugin_directory_shortcode' );

/**
 * Render Results Logic
 */
function plugin_directory_render_results( $search = '', $category = '', $location = '', $paged = 1 ) {
	$args = array(
		'post_type'      => 'business',
		'posts_per_page' => 10, // Adjust as needed
		'paged'          => $paged,
		'post_status'    => 'publish',
		'orderby'        => 'meta_value_num',
		'meta_key'       => '_is_featured',
		'order'          => 'DESC',
	);

	// Meta query for filtering
	$meta_query = array( 'relation' => 'AND' );

	if ( ! empty( $category ) ) {
		$meta_query[] = array(
			'key'     => '_business_category',
			'value'   => $category,
			'compare' => 'LIKE',
		);
	}

	if ( ! empty( $location ) ) {
		$meta_query[] = array(
			'key'     => '_business_address',
			'value'   => $location,
			'compare' => 'LIKE',
		);
	}

	if ( count( $meta_query ) > 1 ) {
		$args['meta_query'] = $meta_query;
	}

	// Search by title
	if ( ! empty( $search ) ) {
		$args['s'] = $search;
	}

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id             = get_the_ID();
			$business_category    = get_post_meta( $post_id, '_business_category', true );
			$business_address     = get_post_meta( $post_id, '_business_address', true );
			$business_phone       = get_post_meta( $post_id, '_business_phone', true );
			$business_rating      = get_post_meta( $post_id, '_business_rating', true );
			$business_description = get_post_meta( $post_id, '_business_description', true );
			$is_featured          = get_post_meta( $post_id, '_is_featured', true );
			$featured_img_url     = get_the_post_thumbnail_url( $post_id, 'large' ) ?: 'https://via.placeholder.com/600x400?text=No+Image';

			$featured_class = $is_featured ? 'featured' : '';
			?>
			<article class="business-card horizontal-card <?php echo esc_attr( $featured_class ); ?>">
				<div class="business-card-left">
					<div class="business-header">
						<h3 class="business-title"><?php the_title(); ?></h3>
						<div class="business-meta-top">
							<div class="business-rating">
								<span class="dashicons dashicons-star-filled"></span>
								<span class="rating-value"><?php echo number_format( floatval( $business_rating ), 1 ); ?></span>
							</div>
							<span class="meta-divider">|</span>
							<div class="business-category"><?php echo esc_html( $business_category ); ?></div>
						</div>
					</div>

					<div class="business-info-list">
						<div class="business-info-item">
							<span class="dashicons dashicons-location"></span>
							<?php echo esc_html( $business_address ); ?>
						</div>
						<div class="business-info-item">
							<span class="dashicons dashicons-phone"></span>
							<?php echo esc_html( $business_phone ); ?>
						</div>
					</div>

					<div class="business-actions">
						<a href="<?php the_permalink(); ?>" class="btn btn-view-details">
							<?php _e( 'View Details', 'plugin-directory' ); ?>
						</a>
						<a href="tel:<?php echo esc_attr( $business_phone ); ?>" class="btn btn-call-now">
							<?php _e( 'Call Now', 'plugin-directory' ); ?>
						</a>
					</div>
				</div>

				<div class="business-card-right">
					<div class="business-image-wrapper">
						<img src="<?php echo esc_url( $featured_img_url ); ?>" alt="<?php the_title_attribute(); ?>">
						<div class="image-gradient-overlay"></div>
					</div>
				</div>
			</article>
			<?php
		}

		// Pagination
		$total_pages = $query->max_num_pages;
		if ( $total_pages > 1 ) {
			echo '<div class="plugin-directory-pagination">';
			echo paginate_links( array(
				'base'      => add_query_arg( 'paged', '%#%' ),
				'format'    => '',
				'prev_text' => '<span class="dashicons dashicons-arrow-left-alt2"></span>',
				'next_text' => '<span class="dashicons dashicons-arrow-right-alt2"></span> Next',
				'current'   => $paged,
				'total'     => $total_pages,
				'type'      => 'plain',
			) );
			echo '</div>';
		}

		wp_reset_postdata();
	} else {
		echo '<div class="no-results">' . __( 'No businesses found matching your criteria.', 'plugin-directory' ) . '</div>';
	}
}

/**
 * AJAX Handler for Filtering
 */
function plugin_directory_filter_ajax_handler() {
	check_ajax_referer( 'plugin_directory_filter_nonce', 'nonce' );

	$search   = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
	$category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';
	$location = isset( $_POST['location'] ) ? sanitize_text_field( $_POST['location'] ) : '';
	$paged    = isset( $_POST['paged'] ) ? intval( $_POST['paged'] ) : 1;

	plugin_directory_render_results( $search, $category, $location, $paged );

	wp_die();
}
add_action( 'wp_ajax_plugin_directory_filter', 'plugin_directory_filter_ajax_handler' );
add_action( 'wp_ajax_nopriv_plugin_directory_filter', 'plugin_directory_filter_ajax_handler' );

/**
 * Filter 'the_content' to show business details on single pages
 */
function plugin_directory_single_content_filter( $content ) {
	if ( is_singular( 'business' ) && in_the_loop() && is_main_query() ) {
		$post_id          = get_the_ID();
		$business_category = get_post_meta( $post_id, '_business_category', true );
		$business_address  = get_post_meta( $post_id, '_business_address', true );
		$business_phone    = get_post_meta( $post_id, '_business_phone', true );
		$business_email    = get_post_meta( $post_id, '_business_email', true );
		$business_website  = get_post_meta( $post_id, '_business_website', true );
		$business_rating   = get_post_meta( $post_id, '_business_rating', true );
		$business_hours    = get_post_meta( $post_id, '_business_hours', true );
		$featured_img      = get_the_post_thumbnail( $post_id, 'large' );

		ob_start();
		?>
		<div class="business-single-container">
			<div class="business-single-header">
				<div class="business-single-image">
					<?php echo $featured_img; ?>
				</div>
				<div class="business-single-main-info">
					<h1><?php the_title(); ?></h1>
					<div class="business-meta-top">
						<span class="business-rating">
							<span class="dashicons dashicons-star-filled"></span>
							<?php echo number_format( floatval( $business_rating ), 1 ); ?>
						</span>
						<span class="meta-divider">|</span>
						<span class="business-category"><?php echo esc_html( $business_category ); ?></span>
					</div>
					
					<div class="business-contact-grid">
						<div class="contact-item">
							<span class="dashicons dashicons-location"></span>
							<strong><?php _e( 'Address:', 'plugin-directory' ); ?></strong>
							<?php echo esc_html( $business_address ); ?>
						</div>
						<div class="contact-item">
							<span class="dashicons dashicons-phone"></span>
							<strong><?php _e( 'Phone:', 'plugin-directory' ); ?></strong>
							<a href="tel:<?php echo esc_attr( $business_phone ); ?>"><?php echo esc_html( $business_phone ); ?></a>
						</div>
						<?php if ( $business_email ) : ?>
							<div class="contact-item">
								<span class="dashicons dashicons-email"></span>
								<strong><?php _e( 'Email:', 'plugin-directory' ); ?></strong>
								<a href="mailto:<?php echo esc_attr( $business_email ); ?>"><?php echo esc_html( $business_email ); ?></a>
							</div>
						<?php endif; ?>
						<?php if ( $business_website ) : ?>
							<div class="contact-item">
								<span class="dashicons dashicons-admin-links"></span>
								<strong><?php _e( 'Website:', 'plugin-directory' ); ?></strong>
								<a href="<?php echo esc_url( $business_website ); ?>" target="_blank"><?php echo esc_url( $business_website ); ?></a>
							</div>
						<?php endif; ?>
						<?php if ( $business_hours ) : ?>
							<div class="contact-item">
								<span class="dashicons dashicons-clock"></span>
								<strong><?php _e( 'Hours:', 'plugin-directory' ); ?></strong>
								<?php echo esc_html( $business_hours ); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="business-single-description">
				<h2><?php _e( 'About this Business', 'plugin-directory' ); ?></h2>
				<?php echo $content; ?>
			</div>
			
			<div class="business-single-actions">
				<a href="tel:<?php echo esc_attr( $business_phone ); ?>" class="btn btn-call-now"><?php _e( 'Call Now', 'plugin-directory' ); ?></a>
				<a href="javascript:history.back()" class="btn btn-back"><?php _e( 'Go Back', 'plugin-directory' ); ?></a>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
	return $content;
}
/**
 * Force a custom template for single business posts
 */
function plugin_directory_force_single_template( $template ) {
	if ( is_singular( 'business' ) ) {
		$custom_template = PLUGIN_DIRECTORY_PATH . 'templates/single-business.php';
		if ( file_exists( $custom_template ) ) {
			return $custom_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'plugin_directory_force_single_template' );

/**
 * Flush rewrite rules on activation
 */
function plugin_directory_flush_rewrite_rules() {
	plugin_directory_register_post_type();
	flush_rewrite_rules();
}
register_activation_hook( WP_PLUGIN_DIR . '/plugin-directory/plugin-directory.php', 'plugin_directory_flush_rewrite_rules' );

// Ensure we flush at least once if not already done
add_action( 'init', function() {
	if ( get_option( 'plugin_directory_flush_done' ) !== 'yes' ) {
		flush_rewrite_rules();
		update_option( 'plugin_directory_flush_done', 'yes' );
	}
}, 20 );
