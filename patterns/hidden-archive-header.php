<?php
/**
 * Title: Archive header
 * Slug: meridian/hidden-archive-header
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4","margin":{"bottom":"var:preset|spacing|10"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--10)"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Archive', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"archive","showPrefix":false} /-->

<!-- wp:term-description {"fontSize":"md"} /--></div>
<!-- /wp:group -->
