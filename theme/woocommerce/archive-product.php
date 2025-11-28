<?php
/**
 * The Template for displaying product archives, including the main shop page
 *
 * @package Tienda_Suplementos
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

	<main id="primary" class="site-main woocommerce-products-header">
		<div class="container">

		<?php if ( woocommerce_product_loop() ) : ?>

			<?php
			/**
			 * Hook: woocommerce_before_shop_loop.
			 */
			do_action( 'woocommerce_before_shop_loop' );
			?>

			<?php woocommerce_product_loop_start(); ?>

				<?php if ( wc_get_loop_prop( 'is_shortcode' ) ) : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<?php wc_get_template_part( 'content', 'product' ); ?>
					<?php endwhile; ?>
				<?php else : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<?php wc_get_template_part( 'content', 'product' ); ?>
					<?php endwhile; ?>
				<?php endif; ?>

			<?php woocommerce_product_loop_end(); ?>

			<?php
			/**
			 * Hook: woocommerce_after_shop_loop.
			 */
			do_action( 'woocommerce_after_shop_loop' );
			?>

		<?php else : ?>

			<?php
			/**
			 * Hook: woocommerce_no_products_found.
			 */
			do_action( 'woocommerce_no_products_found' );
			?>

		<?php endif; ?>

		</div><!-- .container -->
	</main><!-- #primary -->

<?php
get_footer( 'shop' );

