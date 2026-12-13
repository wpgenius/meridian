<?php
/**
 * Title: Services list
 * Slug: meridian/services-list
 * Categories: meridian-sections, services
 * Keywords: services, offers, work with me, pricing
 * Description: A list of services, each with a short description and an engagement badge.
 *
 * @package Meridian
 */

$meridian_services = array(
	array(
		'title' => __( 'Strategy & Planning', 'meridian' ),
		'badge' => __( 'Project · Retainer', 'meridian' ),
		'text'  => __( 'Turn a fuzzy goal into a plan your team can act on: priorities, milestones and the trade-offs you are making.', 'meridian' ),
	),
	array(
		'title' => __( 'Hands-on Delivery', 'meridian' ),
		'badge' => __( 'Project', 'meridian' ),
		'text'  => __( 'The build itself, done carefully and documented, with small improvements that quietly add up.', 'meridian' ),
	),
	array(
		'title' => __( 'Ongoing Support', 'meridian' ),
		'badge' => __( 'Monthly retainer', 'meridian' ),
		'text'  => __( 'Regular check-ins, updates and dependable help when something breaks. The boring work that keeps things running.', 'meridian' ),
	),
	array(
		'title' => __( 'Advice & Second Opinions', 'meridian' ),
		'badge' => __( 'Hourly · Fixed scope', 'meridian' ),
		'text'  => __( 'Audits, decisions and reviews. When you need someone with experience to look at the plan before you commit.', 'meridian' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Services', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Services', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'How we can work together', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-meridian-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-meridian-rows">
<?php
foreach ( $meridian_services as $meridian_service ) :
	?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $meridian_service['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meridian-badge"} -->
<p class="is-style-meridian-badge"><?php echo esc_html( $meridian_service['badge'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $meridian_service['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
