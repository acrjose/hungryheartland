<?php
/**
 * Title: Draft outline: Food Insecurity in California's Central Valley
 * Slug: hungry-heartland-ca/article-draft-overview
 * Categories: hhca-stories
 * Keywords: draft, outline, overview, central valley, food insecurity
 * Post Types: post
 * Inserter: no
 * Description: Editorial outline used by Site setup to create the unpublished overview article. Contains structure and reporting notes only — no facts, statistics or quotations.
 *
 * @package HungryHeartlandCA
 */

$hhca_sections = array(
	'Agricultural abundance and food insecurity'      => 'Reporting needed: describe the contradiction at the heart of the project — the Valley\'s agricultural output beside local hunger. Use only figures from original, dated sources (for example county agricultural commissioner crop reports or USDA data), and attribute each one.',
	'What it means to experience food insecurity'     => 'Reporting needed: explain food insecurity in plain language and, with consent, through the experience of real people interviewed by the team. Confirm definitions against the USDA Economic Research Service.',
	'Food deserts and limited food access'            => 'Reporting needed: explain limited food access in specific Valley communities (distance to stores, transportation, prices). Cite the original source for any map or measure used.',
	'Farmworker challenges'                           => 'Reporting needed: document challenges described by farmworkers and the organizations that serve them. Attribute every claim; protect sources who request anonymity under the team\'s editorial policy.',
	'Community gardens'                               => 'Reporting needed: profile community gardens reported on by the team, with names, locations and quotes verified with the organizers.',
	'Food banks and food recovery'                    => 'Reporting needed: describe how food banks and food recovery programs operate in the region. Verify any distribution volumes, schedules or eligibility rules directly with each organization and date them.',
	'Government policies and assistance programs'     => 'Reporting needed: explain the programs and policies affecting food access (for example CalFresh, WIC and school meals). Verify every policy change, funding figure and eligibility requirement against the official source as of the publication date.',
	'Community responses'                             => 'Reporting needed: highlight how individuals, organizations and faith communities are responding — without assigning blame.',
);
?>
<!-- wp:paragraph {"className":"is-style-hh-note"} -->
<p class="is-style-hh-note">EDITORIAL DRAFT — NOT FOR PUBLICATION. This is an outline for the project's overview article. Replace each note with reporting drawn from the project's existing research and interviews. Every statistic, quotation, policy change, government funding figure and eligibility requirement must be verified against its original source before publication. The author and publication date have not been confirmed — set them before publishing.</p>
<!-- /wp:paragraph -->

<?php foreach ( $hhca_sections as $hhca_heading => $hhca_note ) : ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( $hhca_heading ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-hh-note"} -->
<p class="is-style-hh-note"><?php echo esc_html( $hhca_note ); ?></p>
<!-- /wp:paragraph -->

<?php endforeach; ?>
<?php hhca_pattern_markup( 'article-references' ); ?>

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Before publishing (delete this checklist)</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-hh-sources"} -->
<ul class="wp-block-list is-style-hh-sources"><!-- wp:list-item -->
<li>Every statistic has an original, dated source listed under Sources.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Every quotation was checked against the recording or notes.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Policy, funding and eligibility details were confirmed as current on the publication date.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Author, category, featured image (with alternative text and photo credit in its caption) and excerpt are set.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>An editor reviewed and approved the story.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
