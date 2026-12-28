<?php
/**
 * Localization file for the Cleanup module.
 *
 * @package WordPress
 * @subpackage Machete
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$this->params['title']       = __( 'Optimization', 'machete' );
$this->params['full_title']  = __( 'WordPress Optimization', 'machete' );
$this->params['description'] = __( 'Reduces much of the legacy code bloat in WordPress page headers. It also has some tweaks to make your site faster and safer.', 'machete' );

/* Cleanup array */
$this->cleanup_array['rsd_link']         = array(
	'title'       => __( 'RSD', 'machete' ),
	'description' => __( 'Remove Really Simple Discovery (RSD) links. They are used for automatic pingbacks.', 'machete' ),
);
$this->cleanup_array['feed_links']       = array(
	'title'       => __( 'feed_links', 'machete' ),
	'description' => __( 'Remove Automatics RSS links. RSS will still work, but you will need to provide your own links.', 'machete' ),
);
$this->cleanup_array['feed_generator']   = array(
	'title'       => __( 'feed_generator', 'machete' ),
	'description' => __( 'Remove generator tag from RSS feeds.', 'machete' ),
);
$this->cleanup_array['shortlink']        = array(
	'title'       => __( 'shortlink', 'machete' ),
	'description' => __( 'Remove the shortlink url from header', 'machete' ),
);
$this->cleanup_array['wp_generator']     = array(
	'title'       => __( 'wp_generator', 'machete' ),
	'description' => __( 'Remove WordPress and WooCommerce meta generator tags. Used by attackers to detect the WordPress version.', 'machete' ),
);
$this->cleanup_array['ver']              = array(
	'title'       => __( 'version', 'machete' ),
	'description' => __( 'Remove WordPress version var (?ver=) after styles and scripts. Used by attackers to detect the WordPress version.', 'machete' ),
);
$this->cleanup_array['rest_discovery']   = array(
	'title'       => __( 'rest_discovery', 'machete' ),
	'description' => __( 'Only hide the REST API link, both in the page header and in the HTTP headers, for all visitors. The REST API keeps working.', 'machete' ),
);
$this->cleanup_array['oembed_discovery'] = array(
	'title'       => __( 'oembed_discovery', 'machete' ),
	'description' => __( 'Remove the oEmbed discovery links from the header. Other sites may no longer show your posts as embeds.', 'machete' ),
);

/* Optimize array */
$this->optimize_array['emojicons']           = array(
	'title'       => __( 'Emojicons', 'machete' ),
	'description' => __( 'Remove lots of emoji styles and scripts from the header, RSS, mail function, tinyMCE editor...', 'machete' ),
);
$this->optimize_array['pdf_thumbnails']      = array(
	'title'       => __( 'PDF Thumbnails', 'machete' ),
	'description' => __( 'Starting with 4.7, WordPress tries to make thumbnails from each PDF you upload, potentially crashing your server if GhostScript and ImageMagick aren\'t properly configured. This option disables PDF thumbnails.', 'machete' ),
);
$this->optimize_array['limit_revisions']     = array(
	'title'       => __( 'Limit Post Revisions', 'machete' ),
	'description' => __( 'Limits the number of stored revisions to 5 only if WP_POST_REVISIONS constant has not been defined.', 'machete' ),
);
$this->optimize_array['empty_trash_soon']    = array( // @fpuente addons
	'title'       => __( 'Empty trash every week', 'machete' ),
	'description' => __( 'You can shorten the time posts are kept in the trash, which is 30 days by default, to 1 week.', 'machete' ),
);
$this->optimize_array['capital_P_dangit']    = array(
	'title'       => __( 'capital_P_dangit', 'machete' ),
	'description' => __( 'Removes the filter that converts Wordpress to WordPress in every dang title, content or comment text.', 'machete' ),
);
$this->optimize_array['medium_large_size']   = array(
	'title'       => __( 'medium_large thumbnail', 'machete' ),
	'description' => __( 'Prevents WordPress from generating the medium_large 768px thumbnail size of image uploads.', 'machete' ),
);
$this->optimize_array['1536x1536_size']      = array(
	'title'       => __( '1536x1536 thumbnail', 'machete' ),
	'description' => __( 'Prevents WordPress from generating the 1536x1536 thumbnail size of image uploads.', 'machete' ),
);
$this->optimize_array['2048x2048_size']      = array(
	'title'       => __( '2048x2048 thumbnail', 'machete' ),
	'description' => __( 'Prevents WordPress from generating the 2048x2048 thumbnail size of image uploads.', 'machete' ),
);
$this->optimize_array['comment_autolinks']   = array(
	'title'       => __( 'No comment autolinks', 'machete' ),
	'description' => __( 'URLs in comments are converted to links by default. This feature is often exploited by spammers.', 'machete' ),
);
$this->optimize_array['self_pingbacks']      = array(
	'title'       => __( 'self_pingbacks', 'machete' ),
	'description' => __( 'Do not send pingbacks to your own site when you link to your own posts.', 'machete' ),
);
$this->optimize_array['random_content']      = array(
	'title'       => __( 'Random content redirect', 'machete' ),
	'description' => __( 'Disables the /random/ URLs, added in WordPress 7.2, that redirect visitors to a random post. Each visit runs a slow random query on the database.', 'machete' ),
);
$this->optimize_array['disable_login_langs'] = array(
	'title'       => __( 'Disable login languages', 'machete' ),
	'description' => __( 'WordPress shows a language switcher at the bottom of the login screen. It\'s not need if you only use one language.', 'machete' ),
);
$this->optimize_array['disable_editor']      = array(
	'title'       => __( 'Plugin and theme editor', 'machete' ),
	'description' => __( 'Disables the plugins and theme editor. A mostly useless tool that can be very dangerous in the wrong hands.', 'machete' ),
);

/* Tweaks array */
$this->tweaks_array['ai_support']        = array(
	'title'       => __( 'Core AI Support', 'machete' ),
	'description' => __( 'Disable all WordPress core AI support features.', 'machete' ),
);
$this->tweaks_array['json_api']          = array(
	'title'       => __( 'REST API', 'machete' ),
	'description' => __( 'Require authentication to use the REST API. Also remove the REST API and oEmbed links from page headers for visitors who are not logged in.', 'machete' ) . ' <br><span style="color: #d94f4f">' . __( 'May break plugins, headless frontends, and the block editor when not logged in. Test any integration that uses the REST API after enabling.', 'machete' ) . '</span>',
);
$this->tweaks_array['xmlrpc']            = array(
	'title'       => __( 'XML-RPC', 'machete' ),
	'description' => __( 'Disable the XML-RPC interface.', 'machete' ) . ' <br><span style="color: #d94f4f">' . __( 'May break the WordPress mobile app, Jetpack, pingbacks, and plugins that rely on XML-RPC.', 'machete' ) . '</span>',
);
$this->tweaks_array['jquery-migrate']    = array(
	'title'       => __( 'remove jQuery-migrate', 'machete' ),
	'description' => __( 'Removes jQuery-migrate from the frontend dependency chain. It is a compatibility layer for older jQuery code.', 'machete' ) . ' <br><span style="color: #d94f4f">' . __( 'May break themes and plugins that rely on deprecated jQuery APIs. Test thoroughly, especially after upgrading to WordPress 7.0.', 'machete' ) . '</span>',
);
$this->tweaks_array['jpeg_quality']      = array(
	'title'       => __( 'Reduce JPEG quality', 'machete' ),
	'description' => __( 'When WordPress generates a JPEG thumbnail it compresses the image to 82% quality. Check this to reduce the default quality to 72%. (It doesn\'t affect original image quality).', 'machete' ),
);
$this->tweaks_array['big_image_scaling'] = array(
	'title'       => __( 'Disable big image scaling', 'machete' ),
	'description' => __( 'When you upload a huge image, WordPress generates a 2560px version of it. Check this to disable this feature.', 'machete' ),
);
$this->tweaks_array['gutenberg_css']     = array(
	'title'       => __( 'Remove block editor CSS', 'machete' ),
	'description' => __( 'Dequeues block editor CSS stylesheets from the frontend.', 'machete' ) . '<br><span style="color: #d94f4f">' . __( 'Do not enable on sites that render blocks on the frontend. WordPress 7.0 loads block styles on demand in classic themes too; disabling them will break block layout and appearance.', 'machete' ) . '</span>',
);
