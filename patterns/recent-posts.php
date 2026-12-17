<?php
/**
 * Title: Recent posts
 * Slug: shaili/recent-posts
 * Categories: shaili-sections, query
 * Keywords: posts, blog, writing, latest
 * Description: The three latest posts as a clean list with date and category, and a link to all posts.
 *
 * @package Shaili
 */

// Link to the posts page when one is set, otherwise to the home page where the posts are.
$shaili_posts_page = (int) get_option( 'page_for_posts' );
$shaili_posts_url  = $shaili_posts_page ? get_permalink( $shaili_posts_page ) : home_url( '/' );
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent posts', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Writing', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Recent posts', 'shaili' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><a href="<?php echo esc_url( $shaili_posts_url ); ?>"><?php esc_html_e( 'All posts →', 'shaili' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":5,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"shaili-post-rows"} -->
<div class="wp-block-query shaili-post-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"shaili-post-row","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group shaili-post-row"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"md"} /-->

<!-- wp:group {"className":"shaili-post-row__meta","style":{"spacing":{"blockGap":"0.4em","padding":{"top":"0.25rem"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group shaili-post-row__meta" style="padding-top:0.25rem"><!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

<!-- wp:paragraph {"className":"shaili-meta-sep","fontSize":"xs"} -->
<p class="shaili-meta-sep has-xs-font-size">&middot;</p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
