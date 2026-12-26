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
				'url'  => 'https://x.com/intent/post?url=%1$s&text=%2$s',
				'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
			),
			'facebook'  => array(
				'url'  => 'https://facebook.com/sharer/sharer.php?u=%s',
				'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>',
			),
			'linkedin'  => array(
				'url'  => 'https://www.linkedin.com/shareArticle?mini=true&url=%s',
				'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
			),
			'whatsapp'  => array(
				'url'  => 'https://api.whatsapp.com/send?text=%2$s%%20%1$s',
				'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
			),
			'pinterest' => array(
				'url'  => 'https://www.pinterest.com/pin/create/button/?url=%1$s&description=%2$s',
				'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641 0 12.017 0z"/></svg>',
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
				'<li class="mct-ico-%s"><a href="%s" title="%s" aria-label="%s" data-network="%s" target="_blank" rel="nofollow noopener noreferrer"><span class="mct-icon" aria-hidden="true">%s</span><span class="mct-label">%s</span></a></li>',
				esc_attr( $network_slug ),
				esc_url( $url ),
				esc_attr( $alt ),
				esc_attr( $alt ),
				esc_attr( $network_slug ),
				$network['icon'], // Static SVG from the constructor.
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
	 * State of the Machete Social Share Block plugin, for the admin pages.
	 *
	 * @return array installed, active, supported (by this WordPress version) and can (the user
	 *               can take the next step: install it or activate it).
	 */
	public function share_block_state() {
		$plugin    = 'machete-share-block/machete-share-block.php';
		$installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin );

		return array(
			'installed' => $installed,
			'active'    => is_plugin_active( $plugin ),
			'supported' => is_wp_version_compatible( '6.6' ),
			'can'       => current_user_can( $installed ? 'activate_plugins' : 'install_plugins' ),
		);
	}

	/**
	 * URL of the "Add Plugins" screen showing Machete Social Share Block.
	 */
	public function share_block_url() {
		return network_admin_url( 'plugin-install.php?s=machete-share-block&tab=search&type=term' );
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
