<?php
/**
 * Title: Outcomes list
 * Slug: meridian/outcomes-list
 * Categories: meridian-sections, portfolio
 * Keywords: work, case study, portfolio, results, outcomes
 * Description: Case-study rows: a big result on the left, then the title, the context and tags.
 *
 * @package Meridian
 */

$meridian_outcomes = array(
	array(
		'metric' => __( '4.8s → 1.2s', 'meridian' ),
		'label'  => __( 'Page load time', 'meridian' ),
		'title'  => __( 'Made a slow online store fast again', 'meridian' ),
		'detail' => __( 'Retail brand · 12k visitors a month · audit, refactor and an image pipeline', 'meridian' ),
		'tag'    => __( 'Performance', 'meridian' ),
		'time'   => __( '3 weeks', 'meridian' ),
	),
	array(
		'metric' => __( '92%', 'meridian' ),
		'label'  => __( 'Fewer urgent issues', 'meridian' ),
		'title'  => __( 'Stabilised a ten-year-old system after years of drift', 'meridian' ),
		'detail' => __( 'Service business · full audit · consolidation · monthly retainer ongoing', 'meridian' ),
		'tag'    => __( 'Maintenance', 'meridian' ),
		'time'   => __( 'Retainer (12+ months)', 'meridian' ),
	),
	array(
		'metric' => __( 'Zero', 'meridian' ),
		'label'  => __( 'Downtime during the move', 'meridian' ),
		'title'  => __( 'Moved a busy site to a new home without a maintenance window', 'meridian' ),
		'detail' => __( 'Education sector · 200k+ monthly visits · staging, rehearsal and a careful switch-over', 'meridian' ),
		'tag'    => __( 'Infrastructure', 'meridian' ),
		'time'   => __( '1 week', 'meridian' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Outcomes', 'Block name', 'meridian' ); ?>"},"className":"is-style-meridian-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-meridian-rows">
<?php
foreach ( $meridian_outcomes as $meridian_outcome ) :
	?>
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|8"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"32%","style":{"spacing":{"blockGap":"var:preset|spacing|1"}}} -->
<div class="wp-block-column" style="flex-basis:32%"><!-- wp:paragraph {"className":"meridian-metric","style":{"typography":{"lineHeight":"1.15","fontWeight":"500"}},"textColor":"contrast","fontSize":"xl","fontFamily":"fraunces"} -->
<p class="meridian-metric has-contrast-color has-text-color has-fraunces-font-family has-xl-font-size" style="font-weight:500;line-height:1.15"><?php echo esc_html( $meridian_outcome['metric'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php echo esc_html( $meridian_outcome['label'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"68%","style":{"spacing":{"blockGap":"var:preset|spacing|3"}}} -->
<div class="wp-block-column" style="flex-basis:68%"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $meridian_outcome['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php echo esc_html( $meridian_outcome['detail'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-pill"} -->
<p class="is-style-meridian-pill"><?php echo esc_html( $meridian_outcome['tag'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"xs"} -->
<p class="has-muted-color has-text-color has-xs-font-size"><?php echo esc_html( $meridian_outcome['time'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group -->
