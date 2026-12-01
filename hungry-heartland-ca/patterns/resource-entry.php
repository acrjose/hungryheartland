<?php
/**
 * Title: Resource listing
 * Slug: hungry-heartland-ca/resource-entry
 * Categories: hhca-resources
 * Keywords: resource, food bank, pantry, organization, program, listing, help
 * Description: One resource: organization name, description, official website, service area, verified contact information and the date it was last reviewed. Only publish details checked against the organization's official source.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Resource listing"},"className":"hh-resource","style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-resource"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Organization or program name</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>What the organization or program offers, in one or two plain sentences.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"hh-resource__details"} -->
<ul class="wp-block-list hh-resource__details"><!-- wp:list-item -->
<li><strong>Official website:</strong> <a href="#">[verified URL]</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Serves:</strong> [city, county or group served]</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Contact:</strong> [verified phone or address — delete this line if not verified]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"hh-resource__reviewed"} -->
<p class="hh-resource__reviewed">Last reviewed: [Month Day, Year]. Hours and eligibility can change — confirm directly with the organization.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
