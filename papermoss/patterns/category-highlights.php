<?php
/**
 * Title: Category highlights
 * Slug: papermoss/category-highlights
 * Description: Your four most used categories, each with its post count.
 * Categories: papermoss
 * Keywords: categories, topics
 * Viewport Width: 1200
 *
 * @package Papermoss
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Browse by topic', 'papermoss' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:tag-cloud {"taxonomy":"category","numberOfTags":4,"showTagCounts":true,"smallestFontSize":"1.5rem","largestFontSize":"1.5rem","className":"papermoss-category-tiles"} /--></div>
<!-- /wp:group -->
