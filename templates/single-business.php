<?php
/**
 * Single Business Template
 */

get_header(); ?>

<div id="primary" class="content-area plugin-directory-single-page">
    <main id="main" class="site-main">
        <?php
        while ( have_posts() ) :
            the_post();
            
            $post_id          = get_the_ID();
            $business_category = get_post_meta( $post_id, '_business_category', true );
            $business_address  = get_post_meta( $post_id, '_business_address', true );
            $business_phone    = get_post_meta( $post_id, '_business_phone', true );
            $business_email    = get_post_meta( $post_id, '_business_email', true );
            $business_website  = get_post_meta( $post_id, '_business_website', true );
            $business_rating   = get_post_meta( $post_id, '_business_rating', true );
            $business_hours    = get_post_meta( $post_id, '_business_hours', true );
            $featured_img      = get_the_post_thumbnail( $post_id, 'large' );
            ?>

            <div class="plugin-directory-container">
                <div class="business-single-container">
                    <div class="business-single-header">
                        <div class="business-single-image">
                            <?php echo $featured_img; ?>
                        </div>
                        <div class="business-single-main-info">
                            <h1 class="entry-title"><?php the_title(); ?></h1>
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
                        <?php the_content(); ?>
                    </div>
                    
                    <div class="business-single-actions">
                        <a href="tel:<?php echo esc_attr( $business_phone ); ?>" class="btn btn-call-now"><?php _e( 'Call Now', 'plugin-directory' ); ?></a>
                        <a href="javascript:history.back()" class="btn btn-back"><?php _e( 'Go Back', 'plugin-directory' ); ?></a>
                    </div>
                </div>
            </div>

        <?php endwhile; ?>
    </main>
</div>

<?php get_footer(); ?>
