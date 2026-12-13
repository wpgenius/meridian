<?php
/**
 * Title: Search results header
 * Slug: meridian/hidden-search-header
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|5","margin":{"bottom":"var:preset|spacing|10"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--10)"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Search', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search"} /-->

<!-- wp:pattern {"slug":"meridian/hidden-search-form"} /--></div>
<!-- /wp:group -->
