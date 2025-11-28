<?php
/**
 * Functions and definitions
 *
 * @package Tienda_Suplementos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme setup
 */
function tienda_suplementos_setup() {
	// Add theme support
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	
	// WooCommerce support
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	
	// Register navigation menus
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'tienda-suplementos' ),
		'footer'  => esc_html__( 'Footer Menu', 'tienda-suplementos' ),
	) );
}
add_action( 'after_setup_theme', 'tienda_suplementos_setup' );

/**
 * Enqueue scripts and styles
 */
function tienda_suplementos_scripts() {
	// Main stylesheet (compiled from SASS)
	wp_enqueue_style( 'tienda-suplementos-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0' );
	
	// Main JavaScript
	wp_enqueue_script( 'tienda-suplementos-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );
	
	// WooCommerce specific scripts
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'tienda-suplementos-woocommerce', get_template_directory_uri() . '/assets/js/woocommerce.js', array( 'jquery' ), '1.0.0', true );
	}
}
add_action( 'wp_enqueue_scripts', 'tienda_suplementos_scripts' );

/**
 * Register widget areas
 */
function tienda_suplementos_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'tienda-suplementos' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'tienda-suplementos' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'tienda_suplementos_widgets_init' );

/**
 * Custom product fields for supplements
 * Hooks para agregar campos personalizados a productos
 */
function tienda_suplementos_product_custom_fields() {
	// Esta función se implementará en Sprint 2
	// Para agregar: beneficios, ingredientes, cómo tomar, advertencias
}
add_action( 'woocommerce_product_options_general_product_data', 'tienda_suplementos_product_custom_fields' );

/**
 * Hooks preparados para futuras automatizaciones e IA
 */
function tienda_suplementos_automation_hooks() {
	// Hooks para recomendaciones de productos
	do_action( 'tienda_suplementos_product_recommendation', get_the_ID() );
	
	// Hooks para tracking de comportamiento
	do_action( 'tienda_suplementos_user_interaction', array(
		'product_id' => get_the_ID(),
		'action'     => 'view',
	) );
}
add_action( 'woocommerce_single_product_summary', 'tienda_suplementos_automation_hooks', 25 );

/**
 * Prints HTML with meta information for the current post-date/time.
 */
function tienda_suplementos_posted_on() {
	$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
	}

	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_attr( get_the_modified_date( DATE_W3C ) ),
		esc_html( get_the_modified_date() )
	);

	printf(
		'<span class="posted-on">%1$s<a href="%2$s" rel="bookmark">%3$s</a></span>',
		'<span class="screen-reader-text">' . esc_html__( 'Posted on', 'tienda-suplementos' ) . '</span>',
		esc_url( get_permalink() ),
		$time_string
	);
}

/**
 * Prints HTML with meta information for the current author.
 */
function tienda_suplementos_posted_by() {
	printf(
		'<span class="byline">%1$s<span class="author vcard"><a class="url fn n" href="%2$s">%3$s</a></span></span>',
		'<span class="screen-reader-text">' . esc_html__( 'Posted by', 'tienda-suplementos' ) . '</span>',
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Prints HTML with meta information for the categories, tags and comments.
 */
function tienda_suplementos_entry_footer() {
	// Hide category and tag text for pages.
	if ( 'post' === get_post_type() ) {
		/* translators: used between list items, there is a space after the comma */
		$categories_list = get_the_category_list( esc_html__( ', ', 'tienda-suplementos' ) );
		if ( $categories_list ) {
			printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'tienda-suplementos' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		/* translators: used between list items, there is a space after the comma */
		$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'tienda-suplementos' ) );
		if ( $tags_list ) {
			printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'tienda-suplementos' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="comments-link">';
		comments_popup_link(
			sprintf(
				wp_kses(
					/* translators: %s: post title */
					__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'tienda-suplementos' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			)
		);
		echo '</span>';
	}
}

