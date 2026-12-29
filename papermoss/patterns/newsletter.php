<?php
/**
 * Title: Newsletter call to action
 * Slug: papermoss/newsletter
 * Description: Heading, short text and a button. Link the button to your newsletter sign-up page.
 * Categories: papermoss, call-to-action
 * Keywords: subscribe, email, banner
 * Viewport Width: 1200
 *
 * @package Papermoss
 */

?>
<!-- wp:group {"align":"wide","className":"papermoss-newsletter","backgroundColor":"highlight","textColor":"contrast","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide papermoss-newsletter has-contrast-color has-text-color has-highlight-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"className":"papermoss-newsletter-text","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group papermoss-newsletter-text"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'One good read, every Sunday', 'papermoss' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'New posts and a few links worth your time, sent once a week. Unsubscribe whenever you like.', 'papermoss' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Join the newsletter', 'papermoss' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
