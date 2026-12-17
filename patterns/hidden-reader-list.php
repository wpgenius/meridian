<?php
/**
 * Title: Reader post list
 * Slug: shaili/hidden-reader-list
 * Inserter: no
 *
 * @package Shaili
 */

?>
<!-- wp:group {"className":"shaili-reader-list__inner","style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaili-reader-list__inner"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow shaili-reader-list__label"} -->
<p class="is-style-shaili-eyebrow shaili-reader-list__label"><?php esc_html_e( 'Writing', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":20,"query":{"perPage":30,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"500","lineHeight":"1.4","letterSpacing":"0"}},"fontSize":"sm","fontFamily":"inter"} /-->

<!-- wp:post-date {"isLink":true,"style":{"typography":{"textTransform":"none","letterSpacing":"0"},"spacing":{"margin":{"top":"0.15rem"}}}} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
