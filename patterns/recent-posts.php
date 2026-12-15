<?php
/**
 * Title: Recent posts
 * Slug: meridian/recent-posts
 * Categories: meridian-sections, query
 * Keywords: posts, blog, writing, latest
 * Description: The three latest posts as a clean list with date and category, and a link to all posts.
 *
 * @package Meridian
 */

// Link to the posts page when one is set, otherwise to the home page where the posts are.
$meridian_posts_page = (int) get_option( 'page_for_posts' );
$meridian_posts_url  = $meridian_posts_page ? get_permalink( $meridian_posts_page ) : home_url( '/' );
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent posts', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Writing', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Recent posts', 'meridian' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><a href="<?php echo esc_url( $meridian_posts_url ); ?>"><?php esc_html_e( 'All posts →', 'meridian' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":5,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"meridian-post-rows"} -->
<div class="wp-block-query meridian-post-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"meridian-post-row","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group meridian-post-row"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"md"} /-->

<!-- wp:group {"className":"meridian-post-row__meta","style":{"spacing":{"blockGap":"0.4em","padding":{"top":"0.25rem"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group meridian-post-row__meta" style="padding-top:0.25rem"><!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

<!-- wp:paragraph {"className":"meridian-meta-sep","fontSize":"xs"} -->
<p class="meridian-meta-sep has-xs-font-size">&middot;</p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
