<?php
/**
 * Starter content: real media coverage entries.
 *
 * This data is only used by Appearance > Site setup to fill the "In the media"
 * lists on the Home, Watch and Listen pages the FIRST time those pages are
 * created. After that the lists live in the pages themselves: editors add,
 * edit and remove entries in the normal WordPress editor (Management Guide,
 * "Media coverage"), and Site setup never overwrites them.
 *
 * Every entry below was checked against the live page on 1 December 2026
 * (see "03 - Content/Media Coverage/Coverage log.md" in the project folder). Tracking parameters such as
 * "fbclid" were removed from the links.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Official, confirmed social media accounts (clean URLs, no tracking codes).
 * Instagram is the primary platform; TikTok is secondary. Add another account
 * here only after it is confirmed as an official project account.
 *
 * @return array<string, array{url:string, handle:string, label:string}>
 */
function hhca_social_accounts() {
	return array(
		'instagram' => array(
			'url'    => 'https://www.instagram.com/hungryheartlandca/',
			'handle' => '@hungryheartlandca',
			'label'  => 'Hungry Heartland California on Instagram',
		),
		'tiktok'    => array(
			'url'    => 'https://www.tiktok.com/@hungryheartlandca',
			'handle' => '@hungryheartlandca',
			'label'  => 'Hungry Heartland California on TikTok',
		),
	);
}

/**
 * Published coverage of the project, newest first.
 *
 * kind: 'article', 'video' or 'radio' (decides which pages list it).
 *
 * @return array<int, array<string,string>>
 */
function hhca_starter_media_coverage() {
	return array(
		array(
			'kind'   => 'video',
			'outlet' => 'Fresno State Focus TV',
			'date'   => 'October 28, 2026',
			'title'  => 'Fresno State Joins Kansas State For Hungry Heartland Project',
			'url'    => 'https://www.youtube.com/watch?v=AjMSnJa8XoY',
			'note'   => 'Video on YouTube, 1:56',
		),
		array(
			'kind'   => 'radio',
			'outlet' => '90.7 KFSR, Fresno State Radio',
			'date'   => 'October 10, 2026',
			'title'  => 'Fresno State Focus: Radio Edition (episode of October 10, 2026)',
			'url'    => 'https://kfsr.fresnostate.edu/programming/fsf-radio-edition-podcasts.html',
			'note'   => 'Radio podcast, listed on the KFSR website',
		),
		array(
			'kind'   => 'article',
			'outlet' => 'The Collegian',
			'date'   => 'October 9, 2026',
			'title'  => 'Hungry Heartland: A Fresno State and Kansas State collaboration',
			'url'    => 'https://fscollegian.com/2026/10/hungry-heartland-a-fresno-state-and-kansas-state-collaboration/',
			'note'   => 'By Nazish S. Iftiaz, staff reporter',
		),
	);
}

/**
 * Block markup for an "In the media" section holding the starter entries of
 * the given kinds. If there are none, a hidden draft placeholder section is
 * returned instead, so a page never shows an empty list.
 *
 * Every section states clearly that the items were produced by OTHER news
 * organizations, so outside coverage is never confused with the project's own
 * reporting.
 *
 * @param string[] $kinds        Kinds to include; empty = all.
 * @param string   $heading      Section heading shown to visitors.
 * @param string   $draft_title  Name of the placeholder section when empty.
 * @param bool     $embed_videos Show YouTube coverage as an embedded player
 *                               (with a caption link that still works if the
 *                               player is blocked) instead of a list line.
 * @return string
 */
function hhca_media_coverage_section( $kinds, $heading, $draft_title, $embed_videos = false ) {
	$entries = array_filter(
		hhca_starter_media_coverage(),
		static function ( $entry ) use ( $kinds ) {
			return empty( $kinds ) || in_array( $entry['kind'], $kinds, true );
		}
	);

	if ( empty( $entries ) ) {
		ob_start();
		hhca_draft_open( $draft_title );
		echo str_replace( 'In the media', esc_html( $heading ), hhca_get_pattern_markup( 'media-coverage' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		hhca_draft_close();
		return ob_get_clean();
	}

	$items  = array();
	$embeds = array();
	foreach ( $entries as $entry ) {
		if ( $embed_videos && 'video' === $entry['kind'] && preg_match( '#^https://www\.youtube\.com/watch\?v=[\w-]+$#', $entry['url'] ) ) {
			$url      = esc_url( $entry['url'] );
			$embeds[] = '<!-- wp:embed {"url":"' . $url . '","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio hh-coverage-video"} -->' . "\n" .
				'<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio hh-coverage-video"><div class="wp-block-embed__wrapper">' . "\n" .
				$url . "\n" .
				'</div><figcaption class="wp-element-caption"><strong>' . esc_html( $entry['outlet'] . ' · ' . $entry['date'] ) . '</strong><br>' . esc_html( $entry['title'] ) . '. <a href="' . $url . '">Watch on YouTube</a></figcaption></figure>' . "\n" .
				'<!-- /wp:embed -->';
			continue;
		}
		$items[] = '<!-- wp:list-item -->' . "\n" .
			'<li><strong>' . esc_html( $entry['outlet'] . ' · ' . $entry['date'] ) . '</strong>' .
			'<a href="' . esc_url( $entry['url'] ) . '">' . esc_html( $entry['title'] ) . '</a>' .
			'<em>' . esc_html( $entry['note'] ) . '</em></li>' . "\n" .
			'<!-- /wp:list-item -->';
	}

	return '<!-- wp:group {"metadata":{"name":"Media coverage"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->' . "\n" .
		'<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->' . "\n" .
		'<div class="wp-block-group alignwide"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->' . "\n" .
		'<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">' . esc_html( $heading ) . '</h2>' . "\n" .
		'<!-- /wp:heading -->' . "\n\n" .
		'<!-- wp:paragraph {"className":"hh-coverage-intro"} -->' . "\n" .
		'<p class="hh-coverage-intro">Coverage of the project by other news organizations. These pieces were produced by the outlets named, not by the Hungry Heartland California team.</p>' . "\n" .
		'<!-- /wp:paragraph -->' .
		( $embeds ? "\n\n" . implode( "\n\n", $embeds ) : '' ) .
		( $items ? "\n\n" . '<!-- wp:list {"className":"hh-coverage-list"} -->' . "\n" .
			'<ul class="wp-block-list hh-coverage-list">' . implode( "\n\n", $items ) . '</ul>' . "\n" .
			'<!-- /wp:list -->' : '' ) .
		'</div>' . "\n" .
		'<!-- /wp:group --></div>' . "\n" .
		'<!-- /wp:group -->';
}

/**
 * Block markup for the Watch page's TikTok sections: the official creator
 * profile (TikTok's own embed, always with a plain link underneath in case
 * the embed is blocked), plus a hidden slot for selected TikTok videos.
 *
 * @return string
 */
function hhca_tiktok_watch_sections() {
	$tt  = hhca_social_accounts()['tiktok'];
	$url = esc_url( $tt['url'] );
	ob_start();
	?>
<!-- wp:group {"metadata":{"name":"On TikTok (official profile)"},"align":"full","className":"hh-tiktok-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hh-tiktok-section" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Short videos on TikTok</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Short vertical videos from the team are posted on TikTok, <a href="<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $tt['handle'] ); ?></a>. Videos do not play until you choose to start them.</p>
<!-- /wp:paragraph -->

<!-- wp:embed {"url":"<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>","type":"rich","providerNameSlug":"tiktok","responsive":true,"className":"is-style-hh-vertical"} -->
<figure class="wp-block-embed is-type-rich is-provider-tiktok wp-block-embed-tiktok is-style-hh-vertical"><div class="wp-block-embed__wrapper">
<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

</div><figcaption class="wp-element-caption"><a href="<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">Open <?php echo esc_html( $tt['handle'] ); ?> on TikTok</a></figcaption></figure>
<!-- /wp:embed --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Hidden draft: selected TikTok videos (paste video links, then set Styles to Default)"},"align":"full","className":"is-style-hh-draft","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-hh-draft" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading {"className":"is-style-hh-section-title","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-hh-section-title has-x-small-font-size">Selected TikTok videos</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Paste the link of a TikTok video (it looks like https://www.tiktok.com/@hungryheartlandca/video/…) into each embed below. They keep the phone (vertical) shape. Delete any you do not need, then change this section's Styles to Default.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:embed {"type":"video","providerNameSlug":"tiktok","responsive":true,"className":"is-style-hh-vertical"} /-->

<!-- wp:embed {"type":"video","providerNameSlug":"tiktok","responsive":true,"className":"is-style-hh-vertical"} /-->

<!-- wp:embed {"type":"video","providerNameSlug":"tiktok","responsive":true,"className":"is-style-hh-vertical"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
	<?php
	return trim( ob_get_clean() );
}
