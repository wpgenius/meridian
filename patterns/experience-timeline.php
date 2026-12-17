<?php
/**
 * Title: Experience timeline
 * Slug: shaili/experience-timeline
 * Categories: shaili-sections
 * Keywords: experience, career, timeline, resume, cv
 * Description: A vertical timeline of roles, each with dates, organisation and a short summary.
 *
 * @package Shaili
 */

$shaili_roles = array(
	array(
		'role'    => __( 'Co-Founder & Chief Operating Officer', 'shaili' ),
		'dates'   => __( '2022 – Present', 'shaili' ),
		'company' => __( 'Company Name', 'shaili' ),
		'summary' => __( 'Describe your responsibilities and the results you delivered in this role. Focus on outcomes your audience cares about.', 'shaili' ),
	),
	array(
		'role'    => __( 'Chief Operating Officer', 'shaili' ),
		'dates'   => __( '2018 – 2022', 'shaili' ),
		'company' => __( 'Company Name', 'shaili' ),
		'summary' => __( 'Summarize the strategies you led, the teams you built and the improvements you made.', 'shaili' ),
	),
	array(
		'role'    => __( 'Head of Delivery', 'shaili' ),
		'dates'   => __( '2014 – 2018', 'shaili' ),
		'company' => __( 'Company Name', 'shaili' ),
		'summary' => __( 'Highlight key projects, clients or milestones from this part of your career.', 'shaili' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Experience', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Experience', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Where I have done the work', 'shaili' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaili-timeline","style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaili-timeline">
<?php
foreach ( $shaili_roles as $shaili_role ) :
	?>
<!-- wp:group {"className":"shaili-timeline__item","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group shaili-timeline__item"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $shaili_role['role'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-shaili-badge"} -->
<p class="is-style-shaili-badge"><?php echo esc_html( $shaili_role['dates'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"accent","fontSize":"sm"} -->
<p class="has-accent-color has-text-color has-sm-font-size" style="font-weight:500"><?php echo esc_html( $shaili_role['company'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php echo esc_html( $shaili_role['summary'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
