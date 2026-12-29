<?php
/**
 * Papermoss theme functions.
 *
 * Almost everything lives in theme.json, templates/ and patterns/. This file only
 * covers what those cannot do: pattern category, block styles, the featured post
 * on the blog home, and a fallback for posts without a featured image.
 *
 * @package Papermoss
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the small stylesheet in the editor too.
 */
function papermoss_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'papermoss_setup' );

/**
 * Loads style.css on the front end.
 */
function papermoss_enqueue_styles() {
	wp_enqueue_style( 'papermoss-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'papermoss-style', 'path', get_stylesheet_directory() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'papermoss_enqueue_styles' );

/**
 * Registers the pattern category and two block styles (their CSS is in style.css).
 */
function papermoss_register_blocks() {
	register_block_pattern_category(
		'papermoss',
		array(
			'label'       => __( 'Papermoss', 'papermoss' ),
			'description' => __( 'Layouts for blogs and magazines.', 'papermoss' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'papermoss-checklist',
			'label' => __( 'Checklist', 'papermoss' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'papermoss-pull-quote',
			'label' => __( 'Pull quote', 'papermoss' ),
		)
	);
}
add_action( 'init', 'papermoss_register_blocks' );

/**
 * Returns the ID of the featured post: the newest sticky post, or the newest post.
 *
 * @return int Post ID, or 0 when there are no posts.
 */
function papermoss_get_featured_post_id() {
	static $featured_id = null;

	if ( null !== $featured_id ) {
		return $featured_id;
	}

	$args = array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 1,
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'fields'                 => 'ids',
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	);

	$ids    = array();
	$sticky = array_filter( array_map( 'absint', (array) get_option( 'sticky_posts' ) ) );

	if ( $sticky ) {
		$ids = get_posts( array_merge( $args, array( 'post__in' => $sticky ) ) );
	}

	if ( ! $ids ) {
		$ids = get_posts( $args );
	}

	$featured_id = $ids ? (int) $ids[0] : 0;

	return $featured_id;
}

/**
 * Adjusts the theme's own Query Loops.
 *
 * - "papermossFeatured": shows the featured post (not on page 2 and later of the blog).
 * - "papermossRelated": newest posts first, without the post that is being read.
 *
 * @param array    $query Query arguments.
 * @param WP_Block $block Block instance.
 * @return array Query arguments.
 */
function papermoss_query_loop_vars( $query, $block ) {
	$settings = isset( $block->context['query'] ) ? $block->context['query'] : array();

	if ( ! empty( $settings['papermossFeatured'] ) ) {
		$query['post__in']            = array( is_home() && is_paged() ? 0 : papermoss_get_featured_post_id() );
		$query['ignore_sticky_posts'] = true;
	}

	if ( ! empty( $settings['papermossRelated'] ) ) {
		$query['ignore_sticky_posts'] = true;

		if ( is_singular() ) {
			$excluded              = isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array();
			$excluded[]            = get_queried_object_id();
			$query['post__not_in'] = $excluded;
		}
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'papermoss_query_loop_vars', 10, 2 );

/**
 * Keeps the featured post out of the grid below it, so it is not listed twice.
 *
 * Runs only while the blog home template still contains the featured post, so nothing
 * goes missing if you remove that section in the Site Editor.
 *
 * @param WP_Query $query The main query.
 */
function papermoss_exclude_featured_post( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed() ) {
		return;
	}

	$template = get_block_template( get_stylesheet() . '//home' );

	if ( ! $template || false === strpos( $template->content, '"papermossFeatured":true' ) ) {
		return;
	}

	$featured_id = papermoss_get_featured_post_id();

	if ( $featured_id ) {
		$excluded   = (array) $query->get( 'post__not_in' );
		$excluded[] = $featured_id;

		$query->set( 'post__not_in', $excluded );
		$query->set( 'ignore_sticky_posts', true );
	}
}
add_action( 'pre_get_posts', 'papermoss_exclude_featured_post' );

/**
 * Shows a coloured block with the category name when a card has no featured image.
 *
 * Only applies to Featured Image blocks with the "has-fallback" CSS class.
 *
 * @param string   $content  Rendered block.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string Rendered block.
 */
function papermoss_featured_image_fallback( $content, $block, $instance ) {
	$attributes = $block['attrs'];
	$class_name = isset( $attributes['className'] ) ? $attributes['className'] : '';

	if ( '' !== trim( $content ) || false === strpos( $class_name, 'has-fallback' ) || empty( $instance->context['postId'] ) ) {
		return $content;
	}

	$post_id = (int) $instance->context['postId'];
	$terms   = get_the_category( $post_id );
	$label   = $terms ? $terms[0]->name : get_bloginfo( 'name' );
	$tone    = $terms ? $terms[0]->term_id % 3 : 0;
	$ratio   = isset( $attributes['aspectRatio'] ) ? $attributes['aspectRatio'] : '3/2';

	// Decorative: the category and the title are both linked right below it.
	return sprintf(
		'<div class="wp-block-post-featured-image papermoss-fallback is-tone-%1$d %2$s" style="%3$s" aria-hidden="true"><span>%4$s</span></div>',
		$tone,
		esc_attr( $class_name ),
		esc_attr( safecss_filter_attr( 'aspect-ratio:' . $ratio ) ),
		esc_html( $label )
	);
}
add_filter( 'render_block_core/post-featured-image', 'papermoss_featured_image_fallback', 10, 3 );

/**
 * Removes a Query Loop with the "hide-when-empty" CSS class when it found no posts,
 * so its heading is not left on its own.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string Rendered block.
 */
function papermoss_hide_empty_query( $content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';

	if ( false !== strpos( $class_name, 'hide-when-empty' ) && false === strpos( $content, 'wp-block-post-template' ) ) {
		return '';
	}

	return $content;
}
add_filter( 'render_block_core/query', 'papermoss_hide_empty_query', 10, 2 );
