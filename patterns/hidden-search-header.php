<?php
/**
 * Title: Search results header
 * Slug: shaili/hidden-search-header
 * Inserter: no
 *
 * @package Shaili
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|5","margin":{"bottom":"var:preset|spacing|10"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--10)"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Search', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search"} /-->

<!-- wp:pattern {"slug":"shaili/hidden-search-form"} /--></div>
<!-- /wp:group -->
