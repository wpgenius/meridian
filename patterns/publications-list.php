<?php
/**
 * Title: Publications list
 * Slug: meridian/publications-list
 * Categories: meridian-sections
 * Keywords: books, articles, publications, writing, press
 * Description: Books, articles or press mentions as rows with a type badge, title, summary and link.
 *
 * @package Meridian
 */

$meridian_publications = array(
	array(
		'type'    => __( 'Book', 'meridian' ),
		'title'   => __( 'Title of Your Book', 'meridian' ),
		'summary' => __( 'A one-sentence summary of the book and the reader it is written for.', 'meridian' ),
	),
	array(
		'type'    => __( 'Article', 'meridian' ),
		'title'   => __( 'Title of Your Article', 'meridian' ),
		'summary' => __( 'Where it was published and the main idea it explores.', 'meridian' ),
	),
	array(
		'type'    => __( 'Podcast', 'meridian' ),
		'title'   => __( 'Name of the Show — Episode Title', 'meridian' ),
		'summary' => __( 'What you talked about, in a sentence.', 'meridian' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Publications', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Publications', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Elsewhere in print and on air', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-meridian-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-meridian-rows">
<?php
foreach ( $meridian_publications as $meridian_publication ) :
	?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-badge"} -->
<p class="is-style-meridian-badge"><?php echo esc_html( $meridian_publication['type'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><a href="#"><?php echo esc_html( $meridian_publication['title'] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php echo esc_html( $meridian_publication['summary'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
