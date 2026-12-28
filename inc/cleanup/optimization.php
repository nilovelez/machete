<?php
/**
 * Optimization actions for the cleanup module.
 *
 * @package WordPress
 * @subpackage Machete
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
HEADER CLEANUP
rsd_link
feed_links
feed_generator
shortlink
wp_generator
ver
rest_discovery
oembed_discovery

FEATURE CLEANUP
emojicons
pdf_thumbnails
limit_revisions
empty_trash_soon
capital_P_dangit
medium_large_size
1536x1536_size
2048x2048_size
comment_autolinks
self_pingbacks
random_content
disable_login_langs
disable_editor

OPTIMIZATION TWEAKS
json_api
xmlrpc
jquery-migrate
jpeg_quality
big_image_scaling
gutenberg_css
*/


/*
******* HEADER CLEANUP **********
*/

// remove really simple discovery link.
if ( in_array( 'rsd_link', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'wp_head', 'rsd_link' );
}

// remove rss feed and exta feed links
// (make sure you add them in yourself if you are using as RSS service.
if ( in_array( 'feed_links', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
}
// Remove generator tag from RSS feeds.
if ( in_array( 'feed_generator', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'atom_head', 'the_generator' );
	remove_action( 'comments_atom_head', 'the_generator' );
	remove_action( 'rss_head', 'the_generator' );
	remove_action( 'rss2_head', 'the_generator' );
	remove_action( 'commentsrss2_head', 'the_generator' );
	remove_action( 'rdf_header', 'the_generator' );
	remove_action( 'opml_head', 'the_generator' );
	remove_action( 'app_head', 'the_generator' );
}

// remove the shortlink url from header.
if ( in_array( 'shortlink', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );
	remove_action( 'template_redirect', 'wp_shortlink_header', 11, 0 );
}

// remove WordPress generator version.
if ( in_array( 'wp_generator', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'wp_head', 'wp_generator' );
}

// Replace the version in the ?ver= of styles and scripts with a hash, so it still changes on every update.
// Also applied in the admin: since WordPress 7.2 the login screen prefetches admin files, and the URLs have to match.
if ( in_array( 'ver', $this->settings, true ) ) {
	$machete_hash_version = function ( $src ) {
		if ( ! is_string( $src ) || ! preg_match( '/[?&]ver=([^&#]+)/', $src, $version ) ) {
			return $src;
		}
		// The address is part of the hash, so files with the same version don't share it.
		$hash = substr( wp_hash( $version[1] . '|' . strtok( $src, '?' ) ), 0, 8 );
		return preg_replace( '/([?&])ver=[^&#]+/', '${1}ver=' . $hash, $src, 1 );
	};
	add_filter( 'style_loader_src', $machete_hash_version, 9999 );
	add_filter( 'script_loader_src', $machete_hash_version, 9999 );
	add_filter( 'script_module_loader_src', $machete_hash_version, 9999 );

	// Before WordPress 7.2, the login screen loads its files grouped, in URLs that skip the filters above.
	add_action(
		'login_init',
		function () {
			global $concatenate_scripts;
			$concatenate_scripts = false; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		}
	);
}

// remove the REST API discovery link, both from the header and the HTTP headers.
if ( in_array( 'rest_discovery', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
}

// remove the oEmbed discovery links.
if ( in_array( 'oembed_discovery', $this->settings, true ) && ! is_admin() ) {
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}

// Disable login languages.
if ( in_array( 'disable_login_langs', $this->settings, true ) && ! is_admin() ) {
	add_filter( 'login_display_language_dropdown', '__return_false' );
}


/*
******** FEATURE CLEANUP **********
*/

// remove emoji styles and script from header.
if ( in_array( 'emojicons', $this->settings, true ) ) {
	if ( is_admin() ) {
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter(
			'tiny_mce_plugins',
			function ( $plugins ) {
				if ( is_array( $plugins ) ) {
					return array_diff( $plugins, array( 'wpemoji' ) );
				}
				return array();
			}
		);
	} else {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	}
}

if ( in_array( 'pdf_thumbnails', $this->settings, true ) ) {
	add_filter(
		'fallback_intermediate_image_sizes',
		function () {
			return array();
		}
	);
}

// remove the capital_P_dangit filter.
if ( in_array( 'capital_P_dangit', $this->settings, true ) ) {
	foreach ( array( 'the_content', 'the_title', 'wp_title', 'document_title', 'comment_text', 'widget_text_content' ) as $machete_filter ) {
		$machete_priority = has_filter( $machete_filter, 'capital_P_dangit' );
		if ( false !== $machete_priority ) {
			remove_filter( $machete_filter, 'capital_P_dangit', $machete_priority );
		}
	}
}

if ( in_array( 'disable_editor', $this->settings, true ) ) {
	if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
		define( 'DISALLOW_FILE_EDIT', true ); // phpcs:ignore	
	}
}

if ( in_array( 'medium_large_size', $this->settings, true ) ) {
	add_image_size( 'medium_large', 0, 0 );

	add_filter(
		'intermediate_image_sizes',
		function ( $sizes ) {
			unset( $sizes['medium_large'] );
			return $sizes;
		},
		100
	);

	add_filter(
		'intermediate_image_sizes_advanced',
		function ( $sizes ) {
			unset( $sizes['medium_large'] );
			return $sizes;
		},
		100
	);

	add_filter( 'pre_option_medium_large_size_w', '__return_zero' );
	add_filter( 'pre_option_medium_large_size_h', '__return_zero' );
}

if ( in_array( '1536x1536_size', $this->settings, true ) ) {
	remove_image_size( '1536x1536' );
	add_filter(
		'intermediate_image_sizes',
		function ( $sizes ) {
			unset( $sizes['1536x1536'] );
			return $sizes;
		}
	);
	add_filter(
		'intermediate_image_sizes_advanced',
		function ( $sizes ) {
			unset( $sizes['1536x1536'] );
			return $sizes;
		}
	);
}

if ( in_array( '2048x2048_size', $this->settings, true ) ) {
	remove_image_size( '2048x2048' );
	add_filter(
		'intermediate_image_sizes',
		function ( $sizes ) {
			unset( $sizes['2048x2048'] );
			return $sizes;
		}
	);
	add_filter(
		'intermediate_image_sizes_advanced',
		function ( $sizes ) {
			unset( $sizes['2048x2048'] );
			return $sizes;
		}
	);
}


if ( in_array( 'comment_autolinks', $this->settings, true ) && ! is_admin() ) {
	remove_filter( 'comment_text', 'make_clickable', 9 );
}

// Don't send pingbacks to this site when a post links to other posts of its own.
if ( in_array( 'self_pingbacks', $this->settings, true ) ) {
	add_action(
		'pre_ping',
		function ( &$links ) {
			// Compare without the scheme, to also catch http links on https sites.
			$home = preg_replace( '#^https?://#i', '', trailingslashit( home_url() ) );
			foreach ( $links as $key => $link ) {
				$address = preg_replace( '#^https?://#i', '', trailingslashit( $link ) );
				if ( 0 === stripos( $address, $home ) ) {
					unset( $links[ $key ] );
				}
			}
		}
	);
}

// disable the /random/ content redirect (WordPress 7.2). Also needed in the admin, where the rewrite rules are generated.
if ( in_array( 'random_content', $this->settings, true ) ) {
	add_filter( 'wp_enable_random_content_redirect', '__return_false' );
}

/*
******** OPTIMIZATION TWEAKS **********
*/

// disable core ai support.
if ( in_array( 'ai_support', $this->settings, true ) ) {
	add_filter( 'wp_supports_ai', '__return_false' );
}
// disable the REST API for visitors who are not logged in, and remove its links from the headers.
if ( in_array( 'json_api', $this->settings, true ) ) {

	if ( ! is_user_logged_in() ) {
		remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		remove_action( 'rest_api_init', 'wp_oembed_register_route' );
		add_filter( 'embed_oembed_discover', '__return_false' );
		remove_filter( 'oembed_dataparse', 'wp_filter_oembed_result', 10 );
		remove_action( 'template_redirect', 'rest_output_link_header', 11, 0 );
	}

	// Require Authentication for All Reque​sts.
	// https://developer.wordpress.org/rest-api/using-the-rest-api/frequently-asked-questions/#require-authentication-for-all-requests .
	add_filter(
		'rest_authentication_errors',
		function ( $result ) {
			if ( ! empty( $result ) ) {
				return $result;
			}
			if ( ! is_user_logged_in() ) {
				return new WP_Error(
					'rest_disabled',
					__( 'The REST API on this site has been disabled.', 'machete' ) . ' Machete don\'t REST',
					array(
						'status' => rest_authorization_required_code(),
					)
				);
			}
			return $result;
		}
	);
}

if ( in_array( 'xmlrpc', $this->settings, true ) ) {
	// Remove REST API info from head and headers.
	add_filter( 'xmlrpc_enabled', '__return_false' );

	// Hide xmlrpc.php in HTTP response headers.
	add_filter(
		'wp_headers',
		function ( $headers ) {
			unset( $headers['X-Pingback'] );
			return $headers;
		}
	);

	remove_action( 'xmlrpc_rsd_apis', 'rest_output_rsd' );
	add_filter( 'xmlrpc_enabled', '__return_false' );
	add_filter(
		'xmlrpc_methods',
		function ( $methods ) {
			unset( $methods['pingback.ping'] );
			return $methods;
		}
	);
}

// Remove jQuery Migrate from the frontend.
if ( in_array( 'jquery-migrate', $this->settings, true ) && ! is_admin() ) {
	$machete_remove_jquery_migrate = function ( $scripts ) {
		if ( ! empty( $scripts->registered['jquery'] ) ) {
			$scripts->registered['jquery']->deps = array_diff(
				$scripts->registered['jquery']->deps,
				array( 'jquery-migrate' )
			);
		}
	};

	// The default scripts may not be registered yet: since WordPress 6.5 they usually aren't at this point.
	if ( did_action( 'wp_default_scripts' ) ) {
		$machete_remove_jquery_migrate( wp_scripts() );
	} else {
		add_action( 'wp_default_scripts', $machete_remove_jquery_migrate );
	}
}

if ( in_array( 'jpeg_quality', $this->settings, true ) ) {
	add_filter(
		'jpeg_quality',
		function ( $arg ) {
			$arg = null; // To prevent WPCS warning.
			return 72;
		}
	);
}

if ( in_array( 'big_image_scaling', $this->settings, true ) ) {
	add_filter(
		'big_image_size_threshold',
		'__return_false'
	);
}

if ( in_array( 'gutenberg_css', $this->settings, true ) ) {
	add_action(
		'wp_enqueue_scripts',
		function () {
			wp_dequeue_style( 'wp-block-library' );            // WordPress core.
			wp_dequeue_style( 'wp-block-library-theme' );      // WordPress core.
			wp_dequeue_style( 'wc-block-style' );              // WooCommerce.
		},
		100
	);
}
