<?php
/**
 * The Template for displaying all single products
 *
 * @package Tienda_Suplementos
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

	<main id="primary" class="site-main single-product">
		<div class="container">

		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<?php wc_get_template_part( 'content', 'single-product' ); ?>

			<?php
			// Secciones específicas para suplementos
			// Estas se implementarán en Sprint 2 con campos personalizados
			$beneficios = get_post_meta( get_the_ID(), '_product_benefits', true );
			$ingredientes = get_post_meta( get_the_ID(), '_product_ingredients', true );
			$uso = get_post_meta( get_the_ID(), '_product_usage', true );
			$advertencias = get_post_meta( get_the_ID(), '_product_warnings', true );
			?>

			<?php if ( $beneficios ) : ?>
				<div class="product-benefits">
					<h3><?php esc_html_e( 'Beneficios', 'tienda-suplementos' ); ?></h3>
					<?php echo wp_kses_post( wpautop( $beneficios ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $ingredientes ) : ?>
				<div class="product-ingredients">
					<h3><?php esc_html_e( 'Ingredientes', 'tienda-suplementos' ); ?></h3>
					<?php echo wp_kses_post( wpautop( $ingredientes ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $uso ) : ?>
				<div class="product-usage">
					<h3><?php esc_html_e( 'Cómo tomarlo', 'tienda-suplementos' ); ?></h3>
					<?php echo wp_kses_post( wpautop( $uso ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $advertencias ) : ?>
				<div class="product-warnings">
					<h3><?php esc_html_e( 'Advertencias', 'tienda-suplementos' ); ?></h3>
					<?php echo wp_kses_post( wpautop( $advertencias ) ); ?>
				</div>
			<?php endif; ?>

			<?php
			/**
			 * Hook: woocommerce_after_single_product_summary.
			 */
			do_action( 'woocommerce_after_single_product_summary' );
			?>

		<?php endwhile; // end of the loop. ?>

		</div><!-- .container -->
	</main><!-- #primary -->

<?php
get_footer( 'shop' );

