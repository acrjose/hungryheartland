<?php
/**
 * Title: Documentary feature
 * Slug: hungry-heartland-ca/documentary-feature
 * Categories: hhca-multimedia
 * Keywords: documentary, video, film, youtube, vimeo, feature, watch
 * Description: Dark section with a large video and the film's title, description and credits. Paste a YouTube or Vimeo link into the embed, or replace it with an uploaded Video block.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Documentary feature"},"align":"full","backgroundColor":"charcoal","textColor":"natural-cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-natural-cream-color has-charcoal-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%"><!-- wp:embed {"type":"video","responsive":true,"metadata":{"name":"Documentary video (paste a YouTube or Vimeo link)"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%"><!-- wp:paragraph {"className":"is-style-hh-kicker","textColor":"field-green"} -->
<p class="is-style-hh-kicker has-field-green-color has-text-color">Featured documentary</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"white","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-white-color has-text-color has-x-large-font-size">Documentary title</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A two- or three-sentence description of the film: who it follows, where it was filmed and what it shows.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-hh-credit","textColor":"natural-cream"} -->
<p class="is-style-hh-credit has-natural-cream-color has-text-color">Produced by [names] · Running time [minutes]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-hh-text-link"} -->
<div class="wp-block-button is-style-hh-text-link"><a class="wp-block-button__link wp-element-button" href="<?php echo hhca_url( 'watch' ); ?>">More from Watch</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
