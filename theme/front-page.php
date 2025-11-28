<?php
/**
 * The front page template
 *
 * @package Tienda_Suplementos
 */

get_header();
?>

	<main id="primary" class="site-main">
		
		<?php
		// Hero section
		get_template_part( 'template-parts/home', 'hero' );
		
		// Categories section
		get_template_part( 'template-parts/home', 'categories' );
		
		// Featured products section
		get_template_part( 'template-parts/home', 'featured-products' );
		
		// Trust section (beneficios, badges, testimonios)
		get_template_part( 'template-parts/home', 'trust' );
		?>

	</main><!-- #primary -->

<?php
get_footer();

