<?php
/**
 * Hungry Heartland California — theme functions.
 *
 * This theme is built from native WordPress blocks. Almost everything a
 * student or faculty editor needs (colors, fonts, menus, homepage sections,
 * team members) is edited in the WordPress dashboard, not in this file.
 *
 * The small amount of PHP below only:
 *   - loads the stylesheet, fonts and two tiny accessibility scripts;
 *   - registers block styles and pattern categories for the editor;
 *   - hides unfinished "Draft" sections and empty story lists from visitors;
 *   - provides an optional, safe-to-rerun "Site setup" screen.
 *
 * @package HungryHeartlandCA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HHCA_VERSION', '1.3.0' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/theme-setup.php';
require_once get_template_directory() . '/inc/block-styles.php';
require_once get_template_directory() . '/inc/patterns.php';
require_once get_template_directory() . '/inc/render-filters.php';
require_once get_template_directory() . '/inc/starter-content.php';
require_once get_template_directory() . '/inc/site-setup.php';
