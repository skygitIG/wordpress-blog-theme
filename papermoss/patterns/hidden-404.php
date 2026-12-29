<?php
/**
 * Title: Page not found
 * Slug: papermoss/hidden-404
 * Viewport Width: 1200
 * Inserter: no
 *
 * @package Papermoss
 */

?>
<!-- wp:group {"align":"wide","className":"papermoss-archive-header","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide papermoss-archive-header" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'This page wandered off', 'papermoss' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'The link may be old, or the address may have a typo. Try a search, or pick one of the recent posts below.', 'papermoss' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"showLabel":false} /--></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"papermossRelated":true},"align":"wide","className":"hide-when-empty","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide hide-when-empty"><!-- wp:heading {"fontSize":"x-large","className":"papermoss-section-title"} -->
<h2 class="wp-block-heading papermoss-section-title has-x-large-font-size"><?php esc_html_e( 'Recent posts', 'papermoss' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
<!-- wp:group {"className":"papermoss-card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group papermoss-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","className":"has-fallback"} /-->

<!-- wp:template-part {"slug":"post-meta","className":"papermoss-notch"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":22,"fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
