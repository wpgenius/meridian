<?php
/**
 * Title: Outcomes list
 * Slug: shaili/outcomes-list
 * Categories: shaili-sections, portfolio
 * Keywords: work, case study, portfolio, results, outcomes
 * Description: Case-study rows: a big result on the left, then the title, the context and tags.
 *
 * @package Shaili
 */

$shaili_outcomes = array(
	array(
		'metric' => __( '4.8s → 1.2s', 'shaili' ),
		'label'  => __( 'Page load time', 'shaili' ),
		'title'  => __( 'Made a slow online store fast again', 'shaili' ),
		'detail' => __( 'Retail brand · 12k visitors a month · audit, refactor and an image pipeline', 'shaili' ),
		'tag'    => __( 'Performance', 'shaili' ),
		'time'   => __( '3 weeks', 'shaili' ),
	),
	array(
		'metric' => __( '92%', 'shaili' ),
		'label'  => __( 'Fewer urgent issues', 'shaili' ),
		'title'  => __( 'Stabilised a ten-year-old system after years of drift', 'shaili' ),
		'detail' => __( 'Service business · full audit · consolidation · monthly retainer ongoing', 'shaili' ),
		'tag'    => __( 'Maintenance', 'shaili' ),
		'time'   => __( 'Retainer (12+ months)', 'shaili' ),
	),
	array(
		'metric' => __( 'Zero', 'shaili' ),
		'label'  => __( 'Downtime during the move', 'shaili' ),
		'title'  => __( 'Moved a busy site to a new home without a maintenance window', 'shaili' ),
		'detail' => __( 'Education sector · 200k+ monthly visits · staging, rehearsal and a careful switch-over', 'shaili' ),
		'tag'    => __( 'Infrastructure', 'shaili' ),
		'time'   => __( '1 week', 'shaili' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Outcomes', 'Block name', 'shaili' ); ?>"},"className":"is-style-shaili-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-shaili-rows">
<?php
foreach ( $shaili_outcomes as $shaili_outcome ) :
	?>
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|8"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"32%","style":{"spacing":{"blockGap":"var:preset|spacing|1"}}} -->
<div class="wp-block-column" style="flex-basis:32%"><!-- wp:paragraph {"className":"shaili-metric","style":{"typography":{"lineHeight":"1.15","fontWeight":"500"}},"textColor":"contrast","fontSize":"xl","fontFamily":"fraunces"} -->
<p class="shaili-metric has-contrast-color has-text-color has-fraunces-font-family has-xl-font-size" style="font-weight:500;line-height:1.15"><?php echo esc_html( $shaili_outcome['metric'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php echo esc_html( $shaili_outcome['label'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"68%","style":{"spacing":{"blockGap":"var:preset|spacing|3"}}} -->
<div class="wp-block-column" style="flex-basis:68%"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $shaili_outcome['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php echo esc_html( $shaili_outcome['detail'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-pill"} -->
<p class="is-style-shaili-pill"><?php echo esc_html( $shaili_outcome['tag'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"xs"} -->
<p class="has-muted-color has-text-color has-xs-font-size"><?php echo esc_html( $shaili_outcome['time'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group -->
