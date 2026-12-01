<?php
/**
 * Title: Reporting categories
 * Slug: hungry-heartland-ca/reporting-categories
 * Categories: hhca-sections, hhca-stories
 * Keywords: categories, topics, beats, government, nonprofits, community, people
 * Description: The four reporting categories with descriptions, each linking to its archive page.
 *
 * @package HungryHeartlandCA
 */

$hhca_topics = hhca_reporting_categories();
?>
<!-- wp:group {"metadata":{"name":"Reporting categories"},"align":"full","backgroundColor":"soft-cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">What we report on</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $hhca_topics as $hhca_slug => $hhca_topic ) : ?><!-- wp:group {"className":"hh-topic","style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-topic"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo hhca_category_url( $hhca_slug ); ?>"><?php echo esc_html( $hhca_topic['name'] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $hhca_topic['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
