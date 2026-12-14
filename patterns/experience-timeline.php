<?php
/**
 * Title: Experience timeline
 * Slug: meridian/experience-timeline
 * Categories: meridian-sections
 * Keywords: experience, career, timeline, resume, cv
 * Description: A vertical timeline of roles, each with dates, organisation and a short summary.
 *
 * @package Meridian
 */

$meridian_roles = array(
	array(
		'role'    => __( 'Co-Founder & Chief Operating Officer', 'meridian' ),
		'dates'   => __( '2022 – Present', 'meridian' ),
		'company' => __( 'Company Name', 'meridian' ),
		'summary' => __( 'Describe your responsibilities and the results you delivered in this role. Focus on outcomes your audience cares about.', 'meridian' ),
	),
	array(
		'role'    => __( 'Chief Operating Officer', 'meridian' ),
		'dates'   => __( '2018 – 2022', 'meridian' ),
		'company' => __( 'Company Name', 'meridian' ),
		'summary' => __( 'Summarize the strategies you led, the teams you built and the improvements you made.', 'meridian' ),
	),
	array(
		'role'    => __( 'Head of Delivery', 'meridian' ),
		'dates'   => __( '2014 – 2018', 'meridian' ),
		'company' => __( 'Company Name', 'meridian' ),
		'summary' => __( 'Highlight key projects, clients or milestones from this part of your career.', 'meridian' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Experience', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Experience', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Where I have done the work', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"meridian-timeline","style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group meridian-timeline">
<?php
foreach ( $meridian_roles as $meridian_role ) :
	?>
<!-- wp:group {"className":"meridian-timeline__item","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group meridian-timeline__item"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $meridian_role['role'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meridian-badge"} -->
<p class="is-style-meridian-badge"><?php echo esc_html( $meridian_role['dates'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"accent","fontSize":"sm"} -->
<p class="has-accent-color has-text-color has-sm-font-size" style="font-weight:500"><?php echo esc_html( $meridian_role['company'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php echo esc_html( $meridian_role['summary'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
