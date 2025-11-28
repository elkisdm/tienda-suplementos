<?php
/**
 * Template part for displaying home featured products section
 *
 * @package Tienda_Suplementos
 */
?>

<section class="home-featured-products">
	<div class="container">
		<h2><?php esc_html_e( 'Productos Destacados', 'tienda-suplementos' ); ?></h2>
		<?php
		$args = array(
			'post_type'      => 'product',
			'posts_per_page' => 6,
			'meta_key'       => '_featured',
			'meta_value'     => 'yes',
		);

		$featured_products = new WP_Query( $args );

		if ( $featured_products->have_posts() ) :
			?>
			<div class="products">
				<?php
				while ( $featured_products->have_posts() ) :
					$featured_products->the_post();
					wc_get_template_part( 'content', 'product' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
		endif;
		?>
	</div>
</section>

