<?php
/**
 * Title: Talks list
 * Slug: shaili/talks-list
 * Categories: shaili-sections
 * Keywords: speaking, talks, events, conferences
 * Description: Past or upcoming talks: date, event, place, your role and a short summary.
 *
 * @package Shaili
 */

$shaili_talks = array(
	array(
		'date'    => __( 'Aug 2025', 'shaili' ),
		'event'   => __( 'Conference Name 2025', 'shaili' ),
		'role'    => __( 'Speaker', 'shaili' ),
		'place'   => __( 'City, Country', 'shaili' ),
		'summary' => __( 'A talk on what years of client work taught me about keeping things simple.', 'shaili' ),
	),
	array(
		'date'    => __( 'Feb 2025', 'shaili' ),
		'event'   => __( 'Regional Summit 2025', 'shaili' ),
		'role'    => __( 'Organiser', 'shaili' ),
		'place'   => __( 'City, Country', 'shaili' ),
		'summary' => __( 'Part of the organising team: speakers, volunteers and a hundred small calls.', 'shaili' ),
	),
	array(
		'date'    => __( 'Ongoing', 'shaili' ),
		'event'   => __( 'Local Meetup', 'shaili' ),
		'role'    => __( 'Speaker · Organiser', 'shaili' ),
		'place'   => __( 'Your city', 'shaili' ),
		'summary' => __( 'Regular speaker and co-organiser of the local meetup.', 'shaili' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Talks', 'Block name', 'shaili' ); ?>"},"className":"is-style-shaili-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-shaili-rows">
<?php
foreach ( $shaili_talks as $shaili_talk ) :
	?>
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|6"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"},"spacing":{"padding":{"top":"0.2rem"}}},"textColor":"muted","fontSize":"sm","fontFamily":"fraunces"} -->
<p class="has-muted-color has-text-color has-fraunces-font-family has-sm-font-size" style="padding-top:0.2rem;font-style:italic"><?php echo esc_html( $shaili_talk['date'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"80%","style":{"spacing":{"blockGap":"var:preset|spacing|2"}}} -->
<div class="wp-block-column" style="flex-basis:80%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $shaili_talk['event'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-shaili-pill"} -->
<p class="is-style-shaili-pill"><?php echo esc_html( $shaili_talk['role'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"xs"} -->
<p class="has-muted-color has-text-color has-xs-font-size"><?php echo esc_html( $shaili_talk['place'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php echo esc_html( $shaili_talk['summary'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group -->
