<?php
/**
 * Title: Publications list
 * Slug: shaili/publications-list
 * Categories: shaili-sections
 * Keywords: books, articles, publications, writing, press
 * Description: Books, articles or press mentions as rows with a type badge, title, summary and link.
 *
 * @package Shaili
 */

$shaili_publications = array(
	array(
		'type'    => __( 'Book', 'shaili' ),
		'title'   => __( 'Title of Your Book', 'shaili' ),
		'summary' => __( 'A one-sentence summary of the book and the reader it is written for.', 'shaili' ),
	),
	array(
		'type'    => __( 'Article', 'shaili' ),
		'title'   => __( 'Title of Your Article', 'shaili' ),
		'summary' => __( 'Where it was published and the main idea it explores.', 'shaili' ),
	),
	array(
		'type'    => __( 'Podcast', 'shaili' ),
		'title'   => __( 'Name of the Show — Episode Title', 'shaili' ),
		'summary' => __( 'What you talked about, in a sentence.', 'shaili' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Publications', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Publications', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Elsewhere in print and on air', 'shaili' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-shaili-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-shaili-rows">
<?php
foreach ( $shaili_publications as $shaili_publication ) :
	?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-badge"} -->
<p class="is-style-shaili-badge"><?php echo esc_html( $shaili_publication['type'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $shaili_publication['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php echo esc_html( $shaili_publication['summary'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
