<?php
/**
 * Title: Now: what I'm working on
 * Slug: shaili/now-list
 * Categories: shaili-sections
 * Keywords: now, current, focus, updates
 * Description: The few things you are focused on right now, each with a short note.
 *
 * @package Shaili
 */

$shaili_now = array(
	array(
		'title' => __( 'Organising a community event', 'shaili' ),
		'text'  => __( 'Logistics, speaker outreach and a hundred small calls. The closer it gets, the more it fills the calendar.', 'shaili' ),
	),
	array(
		'title' => __( 'A long-running client project', 'shaili' ),
		'text'  => __( 'Twelve months in. Quarterly reviews, steady improvements and the kind of slow, careful work that compounds.', 'shaili' ),
	),
	array(
		'title' => __( 'Writing more in public', 'shaili' ),
		'text'  => __( 'One practical post a month, drawn from real questions clients ask.', 'shaili' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Now', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Working on', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The three things on my plate', 'shaili' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-shaili-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-shaili-rows">
<?php
foreach ( $shaili_now as $shaili_item ) :
	?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $shaili_item['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $shaili_item['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
