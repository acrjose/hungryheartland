<?php
/**
 * Title: Gallery page
 * Slug: hungry-heartland-ca/page-gallery
 * Categories: hhca-pages, hhca-multimedia
 * Keywords: gallery, photography, photos, collections, page
 * Post Types: page
 * Description: Documentary photography page with one hidden draft collection per theme (agriculture, community, food distribution, interviews, Kansas fieldwork, behind the scenes, student experiences). Gallery-format posts appear automatically.
 *
 * @package HungryHeartlandCA
 */

$hhca_collections = array(
	'Agricultural landscapes',
	'Community reporting',
	'Food distribution',
	'Interviews',
	'Kansas fieldwork',
	'Behind the scenes',
	'Student experiences',
);
?>
<?php hhca_page_header_markup( 'Gallery', 'Gallery', 'Documentary photography from our reporting across California\'s Central San Joaquin Valley and our fieldwork with Hungry Heartland in Kansas. New collections are added as the reporting continues.' ); ?>

<?php hhca_pattern_markup( 'gallery-stories' ); ?>

<?php foreach ( $hhca_collections as $hhca_collection ) : ?>
<?php hhca_draft_open( $hhca_collection . ' (add real photos with captions and credits, then set Styles to Default)' ); ?><?php echo str_replace( 'Collection title', esc_html( $hhca_collection ), hhca_get_pattern_markup( 'photo-gallery' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php hhca_draft_close(); ?>

<?php endforeach; ?>
