<?php
/**
 * Machete Social Sharing class
 *
 * @package    WordPress
 * @subpackage Machete
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Machete Social Sharing Module class
 */
class MACHETE_SOCIAL_MODULE extends MACHETE_MODULE {

	public $positions;
	public $networks;
	public $valid_post_types;

	/**
	 * Module constructor, init method overrides parent module default params
	 */
	public function __construct() {
		$this->init(
			array(
				'slug' => 'social',
				'role' => 'publish_posts', // targeting Author role.
			)
		);
		$this->default_settings = array(
			'status'       => 'enabled',
			'networks'     => array(
				'facebook',
				'twitter',
			),
			'positions'    => array( 'after', 'footer' ),
			'post_types'   => array( 'post' ),
			'force_styles' => 'disabled',
			'theme'        => 'color',
			'responsive'   => true,
		);
		$this->positions        = array(
			'before' => '',
			'after'  => '',
			'footer' => '',
		);
		$this->networks         = array(
			'twitter'   => array(
				'url' => 'https://x.com/intent/post?url=%1$s&text=%2$s',
			),
			'facebook'  => array(
				'url' => 'https://facebook.com/sharer/sharer.php?u=%s',
			),
			'linkedin'  => array(
				'url' => 'https://www.linkedin.com/shareArticle?mini=true&url=%s',
			),
			'whatsapp'  => array(
				'url' => 'https://api.whatsapp.com/send?text=%2$s%%20%1$s',
			),
			'pinterest' => array(
				'url' => 'https://www.pinterest.com/pin/create/button/?url=%1$s&description=%2$s',
			),

		);
	}

	/**
	 * Reads the modules settings to the settings proerty,
	 * also returns them in an array.
	 *
	 * @return array module settings array
	 */
	protected function read_settings() {

		$this->settings = get_option(
			'machete_' . $this->params['slug'] . '_settings',
			$this->default_settings
		);

		$below_pos = array_search( 'below', $this->settings['positions'], true );

		if ( false !== $below_pos ) {
			// Old positions were 'above' and 'below'.
			// 'below' is converted to 'after' + 'footer'.
			unset( $this->settings['positions'], $below_pos );
			$this->settings['positions'][] = 'after';
			$this->settings['positions'][] = 'footer';
		}

		// Settings saved without a status show the buttons, like a site that never saved them.
		if ( ! isset( $this->settings['status'] ) ) {
			$this->settings['status'] = 'enabled';
		}

		// fix for Machete 5.1
		if ( ! isset( $this->settings['force_styles'] ) ) {
			$this->settings['force_styles'] = 'disabled';
		}

		return array_merge( $this->default_settings, $this->settings );
	}

	/**
	 * Executes code related to the WordPress admin.
	 */
	public function admin() {

		$this->load_i18n();
		$this->read_settings();

		$this->valid_post_types = $this->get_valid_post_types();

		add_action(
			'admin_init',
			function () {
				if ( filter_input( INPUT_POST, 'machete-social-saved' ) !== null ) {
					check_admin_referer( 'machete_save_social' );
					$this->save_settings( filter_input_array( INPUT_POST ) );
				}
			}
		);
		add_action( 'admin_menu', array( $this, 'register_sub_menu' ) );
	}
	/**
	 * Executes code related to the front-end.
	 */
	public function frontend() {

		$this->load_i18n();
		$this->read_settings();

		if ( 'disabled' === $this->settings['status'] ) {
			add_shortcode( 'mct-social-share', '__return_empty_string' );
			return;
		}

		add_shortcode(
			'mct-social-share',
			function () {
				// The shortcode can be anywhere, so it asks for its styles itself.
				wp_enqueue_style( 'machete_social' );

				$out  = '<div id="mct-shortcode-share" class="mct-social-share">';
				$out .= $this->share_buttons();
				$out .= '</div>';
				return $out;
			}
		);

		add_action(
			'wp_enqueue_scripts',
			function () {

				global $post;

				wp_register_style(
					'machete_social',
					plugins_url( 'css/social.min.css', __FILE__ ),
					array(),
					MACHETE_VERSION
				);

				// bail if not on a single.
				if ( ! is_singular() ) {
					return;
				}

				// Load the styles in the head when the page is going to show buttons.
				if (
					has_shortcode( $post->post_content, 'mct-social-share' ) ||
					(
						in_array( $post->post_type, $this->settings['post_types'], true ) &&
						( count( $this->settings['positions'] ) > 0 || 'enabled' === $this->settings['force_styles'] )
					)
				) {
					wp_enqueue_style( 'machete_social' );
				}
			}
		);

		add_filter(
			'the_content',
			function ( $content ) {

				// bail if no active positions.
				if ( 0 === count( $this->settings['positions'] ) ) {
					return $content;
				}

				global $post;
				if (
					! is_singular() ||
					! is_main_query() ||
					// only the visited post, not the ones printed by a loop inside it.
					get_the_ID() !== get_queried_object_id() ||
					// check if current post type is active.
					( ! in_array( $post->post_type, $this->settings['post_types'], true ) )
				) {
					return $content;
				}

				$share_buttons = $this->share_buttons();

				if ( in_array( 'before', $this->settings['positions'], true ) ) {
					$content = $this->top_share_block( $share_buttons ) . $content;
				}

				if (
					in_array( 'after', $this->settings['positions'], true ) ||
					in_array( 'bottom', $this->settings['positions'], true )
				) {
					if ( ! empty( $this->settings['title'] ) ) {
						// replace the %%post_type%% placholder only if present.
						if ( false !== strpos( $this->settings['title'], '%%post_type%%' ) ) {

							// saves one DB query for standard post types.
							switch ( $post->post_type ) {
								case 'page':
									$post_type_name = _x( 'page', 'Page post type singular label', 'machete' );
									break;
								case 'post':
									$post_type_name = _x( 'post', 'Post post type singular label', 'machete' );
									break;
								case 'product':
									$post_type_name = _x( 'product', 'Product post type singular label', 'machete' );
									break;
								default:
									$post_type      = get_post_type_object( $post->post_type );
									$post_type_name = mb_strtolower( $post_type->labels->singular_name );

							}

							// replaces the %%post_type%% placholder.
							$title = str_replace(
								'%%post_type%%',
								$post_type_name,
								$this->settings['title']
							);
						} else {
							$title = $this->settings['title'];
						}
					} else {
						$title = null;
					}

					$content .= $this->bottom_share_block( $share_buttons, $title );
				} // end if after.

				return $content;
			}
		);
	}

	/**
	 * Pregenerates the HTML code for the buttons.
	 */
	private function share_buttons() {

		// bail if no active networks
		if ( count( $this->settings['networks'] ) === 0 ) {
			return;
		}

		$rt = '<ul class="mct-share-buttons">';

		// check id post ID is available in the current context
		$post_id = get_the_ID();
		if ( ! $post_id ) {
			// try to get the post ID from the queried object
			$post_id = get_queried_object_id();
			if ( ! $post_id ) {
				// if no post ID is found, return empty string
				return;
			}
		}

		// get the canonical URL for the post
		$canonical = wp_get_canonical_url( $post_id );
		if ( ! $canonical ) {
			// if no canonical URL is found, use the permalink
			$canonical = get_permalink( $post_id );
		}

		// the title as plain text, for the networks that accept it.
		$title = html_entity_decode( wp_strip_all_tags( get_the_title( $post_id ) ), ENT_QUOTES, 'UTF-8' );

		// loop through the active networks and generate the buttons
		foreach ( $this->settings['networks'] as $network_slug ) {
			$network = $this->networks[ $network_slug ];
			$url     = sprintf( $network['url'], rawurlencode( $canonical ), rawurlencode( $title ) );
			// Translators: Social button title. 1: Action, 2: Network. Example: Share on Facebook
			$alt = sprintf( __( '%1$s on %2$s', 'machete' ), $network['label'], $network['title'] );

			$rt .= sprintf(
				'<li class="mct-ico-%s"><a href="%s" title="%s" aria-label="%s" data-network="%s" target="_blank" rel="nofollow noopener noreferrer">%s</a></li>',
				esc_attr( $network_slug ),
				esc_url( $url ),
				esc_attr( $alt ),
				esc_attr( $alt ),
				esc_attr( $network_slug ),
				esc_html( $network['label'] )
			) . "\n";
		}

		$rt .= '</ul>';
		return $rt;
	}

	/**
	 * Composes top sharing blocks div
	 *
	 * @param string $buttons HTML code for the buttons, pre-generated by share_buttons().
	 */
	private function top_share_block( $buttons ) {
		return '<div id="mct-top-share" class="mct-social-share">' . $buttons . '</div>';
	}

	/**
	 * Composes bottom sharing blocks div
	 *
	 * @param string $buttons HTML code for the buttons, pre-generated by share_buttons().
	 * @param string $title   heading text for the bootm buttons area.
	 */
	private function bottom_share_block( $buttons, $title = '' ) {

		$classes = array( 'mct-social-share' );

		if ( ! in_array( 'after', $this->settings['positions'], true ) ) {
			$classes[] = 'machete-hide-desktop';
		}
		if ( ! in_array( 'footer', $this->settings['positions'], true ) ) {
			$classes[] = 'machete-hide-mobile';
		}

		$rt = '<div id="mct-bottom-share" class="' . join( ' ', $classes ) . '">';

		if ( ! empty( $title ) ) {
			$rt .= '<h2>' . esc_html( $title ) . '</h2>';
		}
		return $rt . $buttons . '</div>';
	}





	/**
	 * Gets the list of post types where sharing buttons can be shown
	 */
	protected function get_valid_post_types() {
		$post_types = get_post_types(
			array(
				'public'             => true,
				'publicly_queryable' => true,
			),
			'objects',
			'or'
		);

		$valid_post_types = array();

		foreach ( $post_types as $post_type => $attrs ) {
			if ( 'attachment' === $post_type ) {
				continue;
			}
			$valid_post_types[ $post_type ] = $attrs->label;
		}
		return $valid_post_types;
	}

	/**
	 * Saves options to database
	 *
	 * @param array $options options array, normally $_POST.
	 * @param bool  $silent  prevent the function from generating admin notices.
	 */
	protected function save_settings( $options = array(), $silent = false ) {

		// $options : values from _POST or import script
		// $settings : values to save
		$settings = $this->read_settings();

		if ( empty( $options['social_status'] ) || ( 'disabled' === $options['social_status'] ) ) {
			$settings['status'] = 'disabled';
		} else {
			$settings['status'] = 'enabled';
		}

		if (
			array_key_exists( 'social_title', $options ) &&
			( ! empty( $options['social_title'] ) )
		) {
			$options['title']  = esc_html( trim( $options['social_title'] ) );
			$settings['title'] = $options['title'];
		} else {
			$settings['title'] = '';
		}

		if (
			array_key_exists( 'networkEnabled', $options ) &&
			( count( $options['networkEnabled'] ) > 0 )
		) {
			$settings['networks'] = $options['networkEnabled'];
		} else {
			$settings['networks'] = array();
		}

		if (
			array_key_exists( 'positionEnabled', $options ) &&
			( count( $options['positionEnabled'] ) > 0 )
		) {
			$settings['positions'] = $options['positionEnabled'];
		} else {
			$settings['positions'] = array();
		}

		if (
			array_key_exists( 'postTypeEnabled', $options ) &&
			( count( $options['postTypeEnabled'] ) > 0 )
		) {
			$settings['post_types'] = $options['postTypeEnabled'];
		} else {
			$settings['post_types'] = array();
		}

		if (
			array_key_exists( 'force_styles', $options ) &&
			( 'enabled' === $options['force_styles'] )
		) {
			$settings['force_styles'] = 'enabled';
		} else {
			$settings['force_styles'] = 'disabled';
		}

		if ( $this->is_equal_array( $this->settings, $settings ) ) {
			if ( ! $silent ) {
				$this->save_no_changes_notice();
			}
			return true;
		}

		// Option saved WITHOUT autoload.
		if ( update_option( 'machete_social_settings', $settings, 'no' ) ) {
			$this->settings = $settings;
			if ( ! $silent ) {
				$this->save_success_notice();
			}
			return true;
		} else {
			if ( ! $silent ) {
				$this->save_error_notice();
			}
			return false;
		}
	}
}
$machete->modules['social'] = new MACHETE_SOCIAL_MODULE();
