<?php
/**
 * Template part for displaying home categories section
 *
 * @package Tienda_Suplementos
 */
?>

<section class="home-categories">
	<div class="container">
		<h2><?php esc_html_e( 'Nuestras Categorías', 'tienda-suplementos' ); ?></h2>
		<div class="categories-grid">
			<?php
			$categories = get_terms( array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'number'     => 4,
			) );

			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
				foreach ( $categories as $category ) :
					$thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
					$image_url = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'medium' ) : '';
					?>
					<div class="category-card">
						<?php if ( $image_url ) : ?>
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>">
						<?php endif; ?>
						<h3><?php echo esc_html( $category->name ); ?></h3>
						<a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="btn btn-secondary">
							<?php esc_html_e( 'Ver más', 'tienda-suplementos' ); ?>
						</a>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

