<?php
/**
 * Title: Resources page
 * Slug: hungry-heartland-ca/page-resources
 * Categories: hhca-pages, hhca-resources
 * Keywords: resources, food banks, calfresh, wic, pantry, help, food insecurity, food deserts
 * Post Types: page
 * Description: Food resources and background explainers. Only the confirmed Fresno State link is public at first; every other listing starts in a hidden draft section flagged for editorial verification.
 *
 * @package HungryHeartlandCA
 */

/**
 * Unverified listing: name only; every other detail is flagged.
 */
$hhca_unverified = static function ( $name ) {
	return '<!-- wp:group {"metadata":{"name":' . wp_json_encode( 'Resource: ' . $name . ' (needs verification)' ) . '},"className":"hh-resource","style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-resource"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html( $name ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[NEEDS EDITORIAL REVIEW: write a one- or two-sentence description from the organization\'s official materials.]</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"hh-resource__details"} -->
<ul class="wp-block-list hh-resource__details"><!-- wp:list-item -->
<li><strong>Official website:</strong> [NEEDS VERIFICATION — add only the organization\'s official URL]</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Serves:</strong> [NEEDS VERIFICATION — location or service area]</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Contact:</strong> [Add only contact details verified with the organization, or delete this line]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"hh-resource__reviewed"} -->
<p class="hh-resource__reviewed">Last reviewed: not yet reviewed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->';
};

/**
 * Section of unverified listings, hidden from visitors.
 */
$hhca_section = static function ( $title, $names ) use ( $hhca_unverified ) {
	$cards = implode( "\n\n", array_map( $hhca_unverified, $names ) );
	return '<!-- wp:group {"metadata":{"name":' . wp_json_encode( 'Hidden draft: ' . $title . ' (verify each listing, then set Styles to Default)' ) . '},"className":"is-style-hh-draft","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-hh-draft" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html( $title ) . '</h2>
<!-- /wp:heading -->

' . $cards . '</div>
<!-- /wp:group -->';
};
?>
<?php hhca_page_header_markup( 'Resources', 'Food resources and background', 'Where to find food assistance in California\'s Central San Joaquin Valley, and background on the issues our reporting covers.' ); ?>

<!-- wp:group {"metadata":{"name":"Resources"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"className":"is-style-hh-note"} -->
<p class="is-style-hh-note">Listings are reviewed by our editorial team. Hours, locations and eligibility can change, so please confirm details directly with each organization. Hungry Heartland California is a journalism project and does not provide food assistance.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Hidden draft: Understanding food insecurity (editorial review needed)"},"className":"is-style-hh-draft","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-hh-draft" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:heading -->
<h2 class="wp-block-heading">Understanding food insecurity</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Food insecurity describes a household's limited or uncertain access to enough food for an active, healthy life, usually because of a lack of money or other resources. It can be short-term or long-lasting, and it affects people who are working, studying and raising families.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Food insecurity is different from limited food access. Food insecurity is about whether people can reliably afford and obtain enough food. Limited access is about place: whether affordable, nutritious food is available nearby and reachable. A person can live near a supermarket and still be food insecure, and a neighborhood can lack healthy food options even where many households can afford them.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-hh-note"} -->
<p class="is-style-hh-note">EDITORIAL REVIEW: confirm this wording against the U.S. Department of Agriculture Economic Research Service definitions and add a link to the original source before publishing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Hidden draft: Food deserts and limited food access (editorial review needed)"},"className":"is-style-hh-draft","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-hh-draft" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:heading -->
<h2 class="wp-block-heading">Understanding food deserts and limited food access</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>"Food desert" is a common term for an area where residents have limited access to affordable, nutritious food — for example, communities far from a full-service grocery store, or where many households lack reliable transportation. Researchers and government agencies often describe these places in more specific terms, such as low-income, low-access areas.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-hh-note"} -->
<p class="is-style-hh-note">EDITORIAL REVIEW: confirm terminology and cite the original source (for example, the USDA Food Access Research Atlas). Do not add local statistics unless they are verified and dated.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--60)">Student resources at Fresno State</h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Resource: Fresno State Food Security Project"},"className":"hh-resource","style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group hh-resource"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Fresno State Food Security Project</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Fresno State's official page for student food security resources, including the Amendola Family Student Cupboard and CalFresh application assistance.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"hh-resource__details"} -->
<ul class="wp-block-list hh-resource__details"><!-- wp:list-item -->
<li><strong>Official website:</strong> <a href="https://studentaffairs.fresnostate.edu/foodsecurity/index.html">studentaffairs.fresnostate.edu/foodsecurity</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"metadata":{"name":"Hidden draft: review date"},"className":"is-style-hh-draft","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-hh-draft"><!-- wp:paragraph {"className":"hh-resource__reviewed"} -->
<p class="hh-resource__reviewed">Last reviewed: [add the date after an editor checks the official page].</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php
echo $hhca_section( 'More student resources', array( 'Amendola Family Student Cupboard', 'CalFresh Application Assistance (Fresno State)' ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $hhca_section( 'Government assistance', array( 'CalFresh', 'WIC', 'School and child nutrition programs' ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $hhca_section( 'Community food banks', array( 'Central California Food Bank', 'FoodLink for Tulare County', 'Merced County food assistance organizations', 'Madera County food assistance organizations' ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $hhca_section( 'Food assistance programs and pantries', array( '2-1-1 United Way', 'The Fresno Center', 'Catholic Charities food pantries', 'Bulldog Pantry', 'Salvation Army food pantries', 'Wesley United Methodist Church food distribution', 'Bethlehem Center' ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $hhca_section( 'Community gardens', array( 'Fresno Metro Ministry community gardens' ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $hhca_section( 'Food recovery programs', array( '[Food recovery organization — to be identified by the editorial team]' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?></div>
<!-- /wp:group -->
