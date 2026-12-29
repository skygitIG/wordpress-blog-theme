<?php
/**
 * Title: Page header
 * Slug: papermoss/page-header
 * Description: Large title and introduction. Use it with the “Page without title” template so the page has one main heading.
 * Categories: papermoss, banner
 * Keywords: title, intro, header
 * Post Types: page
 * Viewport Width: 1200
 *
 * @package Papermoss
 */

?>
<!-- wp:group {"align":"wide","className":"papermoss-page-header","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide papermoss-page-header" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'A clear title for this page', 'papermoss' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'One or two sentences that tell visitors what they will find here.', 'papermoss' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
