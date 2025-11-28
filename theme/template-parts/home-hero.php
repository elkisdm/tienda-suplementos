<?php
/**
 * Template part for displaying home hero section
 *
 * @package Tienda_Suplementos
 */
?>

<section class="home-hero">
	<div class="container">
		<h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
		<p><?php bloginfo( 'description' ); ?></p>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary btn-large">
			<?php esc_html_e( 'Ver Productos', 'tienda-suplementos' ); ?>
		</a>
	</div>
</section>

