<?php
/**
 * Title: Listen page
 * Slug: hungry-heartland-ca/page-listen
 * Categories: hhca-pages, hhca-multimedia
 * Keywords: listen, audio, radio, podcast, interviews, page
 * Post Types: page
 * Description: Audio page. Audio-format posts appear automatically; hidden draft sections hold a featured audio story and outside radio coverage until they are ready.
 *
 * @package HungryHeartlandCA
 */

?>
<?php hhca_page_header_markup( 'Listen', 'Listen', 'Radio reporting, audio interviews, podcasts and audio documentaries from Hungry Heartland California — with transcripts.' ); ?>

<?php hhca_draft_open( 'Featured audio story (add audio and transcript, then set Styles to Default)' ); ?><?php hhca_pattern_markup( 'audio-story' ); ?><?php hhca_draft_close(); ?>

<!-- wp:group {"metadata":{"name":"Audio stories"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><?php hhca_pattern_markup( 'audio-stories' ); ?></div>
<!-- /wp:group -->

<?php echo hhca_media_coverage_section( array( 'radio' ), 'Radio coverage', 'Radio and outside audio coverage (add real links, then set Styles to Default)' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<?php hhca_draft_open( 'Editor help: adding audio (always hidden from visitors)' ); ?><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">How audio gets onto this page</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"fontFamily":"brand-sans","fontSize":"small"} -->
<ol class="wp-block-list has-brand-sans-font-family has-small-font-size"><!-- wp:list-item -->
<li><strong>Audio stories (automatic):</strong> create a post, insert the pattern "Audio story with transcript" (or an Audio block / SoundCloud / Spotify embed), set a featured image, and in the post sidebar set <em>Format</em> to <em>Audio</em>. When published it appears above and in Our Stories.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Transcripts:</strong> every audio story should include a transcript in the "Read the transcript" section.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Radio coverage by other outlets:</strong> add the real link to the hidden "Radio coverage" list, then change its Styles to Default.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --><?php hhca_draft_close(); ?>
