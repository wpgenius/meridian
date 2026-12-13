<?php
/**
 * Title: Post tags and navigation
 * Slug: meridian/hidden-post-meta
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|12"},"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--12)"><!-- wp:post-terms {"term":"post_tag","prefix":"<?php echo esc_attr__( 'Tagged: ', 'meridian' ); ?>"} /-->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|rule","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|rule","width":"1px","style":"solid"}},"spacing":{"padding":{"top":"var:preset|spacing|5","bottom":"var:preset|spacing|5"}}},"fontSize":"sm","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-sm-font-size" style="border-top-color:var(--wp--preset--color--rule);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--rule);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--5);padding-bottom:var(--wp--preset--spacing--5)"><!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr__( 'Previous', 'meridian' ); ?>","showTitle":true,"arrow":"arrow"} /-->

<!-- wp:post-navigation-link {"textAlign":"right","label":"<?php echo esc_attr__( 'Next', 'meridian' ); ?>","showTitle":true,"arrow":"arrow"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
