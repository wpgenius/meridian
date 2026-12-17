<?php
/**
 * Title: Services list
 * Slug: shaili/services-list
 * Categories: shaili-sections, services
 * Keywords: services, offers, work with me, pricing
 * Description: A list of services, each with a short description and an engagement badge.
 *
 * @package Shaili
 */

$shaili_services = array(
	array(
		'title' => __( 'Strategy & Planning', 'shaili' ),
		'badge' => __( 'Project · Retainer', 'shaili' ),
		'text'  => __( 'Turn a fuzzy goal into a plan your team can act on: priorities, milestones and the trade-offs you are making.', 'shaili' ),
	),
	array(
		'title' => __( 'Hands-on Delivery', 'shaili' ),
		'badge' => __( 'Project', 'shaili' ),
		'text'  => __( 'The build itself, done carefully and documented, with small improvements that quietly add up.', 'shaili' ),
	),
	array(
		'title' => __( 'Ongoing Support', 'shaili' ),
		'badge' => __( 'Monthly retainer', 'shaili' ),
		'text'  => __( 'Regular check-ins, updates and dependable help when something breaks. The boring work that keeps things running.', 'shaili' ),
	),
	array(
		'title' => __( 'Advice & Second Opinions', 'shaili' ),
		'badge' => __( 'Hourly · Fixed scope', 'shaili' ),
		'text'  => __( 'Audits, decisions and reviews. When you need someone with experience to look at the plan before you commit.', 'shaili' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Services', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Services', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'How we can work together', 'shaili' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-shaili-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-shaili-rows">
<?php
foreach ( $shaili_services as $shaili_service ) :
	?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $shaili_service['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-shaili-badge"} -->
<p class="is-style-shaili-badge"><?php echo esc_html( $shaili_service['badge'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $shaili_service['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
