<?php
/**
 * Title: Reader post list
 * Slug: meridian/hidden-reader-list
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:group {"className":"meridian-reader-list__inner","style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"default"}} -->
<div class="wp-block-group meridian-reader-list__inner"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow","style":{"spacing":{"padding":{"left":"0.8rem"}}}} -->
<p class="is-style-meridian-eyebrow" style="padding-left:0.8rem"><?php esc_html_e( 'Writing', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":20,"query":{"perPage":30,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontWeight":"500","lineHeight":"1.4","letterSpacing":"0"}},"fontSize":"sm","fontFamily":"inter"} /-->

<!-- wp:post-date {"isLink":true,"style":{"typography":{"textTransform":"none","letterSpacing":"0"},"spacing":{"margin":{"top":"0.15rem"}}}} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
