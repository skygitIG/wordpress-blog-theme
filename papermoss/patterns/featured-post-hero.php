<?php
/**
 * Title: Featured post hero
 * Slug: papermoss/featured-post-hero
 * Description: One large post card with image, title, excerpt and meta. Shows the newest sticky post, or the newest post.
 * Categories: papermoss, query
 * Keywords: hero, sticky, featured
 * Block Types: core/query
 * Viewport Width: 1200
 *
 * @package Papermoss
 */

?>
<!-- wp:query {"queryId":10,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"papermossFeatured":true},"align":"wide","className":"papermoss-featured hide-when-empty","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide papermoss-featured hide-when-empty"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"papermoss-card papermoss-card-featured","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group papermoss-card papermoss-card-featured"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"2/1","sizeSlug":"full","className":"has-fallback"} /-->

<!-- wp:group {"className":"papermoss-notch papermoss-notch-large","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group papermoss-notch papermoss-notch-large"><!-- wp:template-part {"slug":"post-meta"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"huge"} /-->

<!-- wp:post-excerpt {"excerptLength":32} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
