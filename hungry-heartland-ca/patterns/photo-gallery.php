<?php
/**
 * Title: Photo gallery collection
 * Slug: hungry-heartland-ca/photo-gallery
 * Categories: hhca-multimedia, gallery
 * Keywords: gallery, photos, photography, collection, images, lightbox
 * Description: A titled photo collection. Visitors can click a photo to see it larger. Select the gallery and use "Add" to choose photos; write each caption as "What is happening. Photo by Name / Hungry Heartland California" and fill in Alternative text.
 *
 * @package HungryHeartlandCA
 */

$hhca_placeholder = hhca_image( 'placeholders/placeholder-photo-landscape.svg' );
?>
<!-- wp:group {"metadata":{"name":"Photo collection"},"align":"full","className":"hh-gallery-collection","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-gallery-collection" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Collection title</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Where and when these photographs were made, and what they show.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:gallery {"columns":3,"linkTo":"none","align":"wide"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-3 is-cropped"><!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo $hhca_placeholder; ?>" alt="Placeholder image: replace with a documentary photograph"/><figcaption class="wp-element-caption">Caption describing the moment. Photo by [Name] / Hungry Heartland California</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo $hhca_placeholder; ?>" alt="Placeholder image: replace with a documentary photograph"/><figcaption class="wp-element-caption">Caption describing the moment. Photo by [Name] / Hungry Heartland California</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo $hhca_placeholder; ?>" alt="Placeholder image: replace with a documentary photograph"/><figcaption class="wp-element-caption">Caption describing the moment. Photo by [Name] / Hungry Heartland California</figcaption></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
