<?php
/**
 * Title: Homepage
 * Slug: hungry-heartland-ca/page-home
 * Categories: hhca-pages
 * Keywords: home, homepage, front page, landing
 * Post Types: page
 * Description: The complete homepage: photo hero, featured story, latest stories, reporting categories, Read/Watch/Listen, mission, project introduction, social media — plus hidden draft sections for a featured documentary, selected photography and media coverage.
 *
 * @package HungryHeartlandCA
 */

?>
<?php hhca_pattern_markup( 'hero-photo' ); ?>

<?php hhca_pattern_markup( 'featured-story' ); ?>

<?php hhca_pattern_markup( 'latest-stories' ); ?>

<?php hhca_pattern_markup( 'reporting-categories' ); ?>

<?php hhca_pattern_markup( 'read-watch-listen' ); ?>

<?php hhca_draft_open( 'Featured documentary (add the video, then set Styles to Default)' ); ?><?php hhca_pattern_markup( 'documentary-feature' ); ?><?php hhca_draft_close(); ?>

<?php hhca_pattern_markup( 'mission' ); ?>

<?php hhca_draft_open( 'Selected photography (add real photos, then set Styles to Default)' ); ?><?php echo str_replace( 'Collection title', 'Selected photography', hhca_get_pattern_markup( 'photo-gallery' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php hhca_draft_close(); ?>

<?php hhca_pattern_markup( 'project-intro' ); ?>

<?php echo hhca_media_coverage_section( array(), 'In the media', 'Recent media coverage (add real coverage links, then set Styles to Default)' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<?php hhca_pattern_markup( 'social-media' ); ?>
