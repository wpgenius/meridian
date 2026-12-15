<?php
/**
 * Title: Post list
 * Slug: meridian/hidden-post-list
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:query {"queryId":2,"query":{"perPage":20,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"meridian-post-rows"} -->
<div class="wp-block-query meridian-post-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"meridian-post-row","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group meridian-post-row"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"md"} /-->

<!-- wp:group {"className":"meridian-post-row__meta","style":{"spacing":{"blockGap":"0.4em","padding":{"top":"0.25rem"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group meridian-post-row__meta" style="padding-top:0.25rem"><!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

<!-- wp:paragraph {"className":"meridian-meta-sep","fontSize":"xs"} -->
<p class="meridian-meta-sep has-xs-font-size">&middot;</p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"meridian/hidden-no-results"} /-->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|10"}}}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
