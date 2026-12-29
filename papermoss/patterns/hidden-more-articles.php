<?php
/**
 * Title: More articles
 * Slug: papermoss/hidden-more-articles
 * Viewport Width: 1200
 * Inserter: no
 *
 * @package Papermoss
 */

?>
<!-- wp:query {"queryId":4,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"papermossRelated":true},"align":"wide","className":"hide-when-empty","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide hide-when-empty"><!-- wp:heading {"fontSize":"x-large","className":"papermoss-section-title"} -->
<h2 class="wp-block-heading papermoss-section-title has-x-large-font-size"><?php esc_html_e( 'More articles', 'papermoss' ); ?></h2>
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
