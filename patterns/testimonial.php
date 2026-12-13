<?php
/**
 * Title: Testimonial
 * Slug: meridian/testimonial
 * Categories: meridian-sections, testimonials
 * Keywords: testimonial, quote, review, client
 * Description: A single client quote in italic serif type with an accent rule.
 *
 * @package Meridian
 */

?>
<!-- wp:quote {"metadata":{"name":"<?php echo esc_attr_x( 'Testimonial', 'Block name', 'meridian' ); ?>"}} -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( '“The kind of person who answers an email three years after a project, and still remembers why we made the decision we did.”', 'meridian' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( '— Long-term client · City, Country', 'meridian' ); ?></cite></blockquote>
<!-- /wp:quote -->
