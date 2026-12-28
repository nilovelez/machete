<?php
/**
 * Card of the Machete Social Share Block plugin in the modules panel.
 *
 * It is another plugin, not a module: the card shows its real state and links to
 * the "Add Plugins" screen, where it is installed and activated.
 *
 * @package WordPress
 * @subpackage Machete
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$machete_social      = $machete->modules['social'];
$machete_share_block = $machete_social->share_block_state();

$machete_note = '';
if ( ! $machete_share_block['active'] ) {
	if ( ! $machete_share_block['supported'] ) {
		$machete_note = __( 'Requires WordPress 6.6 or later.', 'machete' );
	} elseif ( ! $machete_share_block['can'] ) {
		$machete_note = $machete_share_block['installed']
			? __( 'Ask an administrator to activate this plugin.', 'machete' )
			: __( 'Ask an administrator to install this plugin.', 'machete' );
	}
}
?>
<div class="machete-module-wrap"><div class="machete-module share-block-module module-is-<?php echo $machete_share_block['active'] ? 'active' : 'inactive'; ?>">

	<span class="machete-module-image" title="Social Share Block">
		<img src="<?php echo esc_url( MACHETE_BASE_URL . 'inc/social/share-block.svg' ); ?>" alt="">
	</span>

	<div class="machete-module-text">
		<h3>Social Share Block</h3>

		<div class="machete-module-description"><?php esc_html_e( 'A separate plugin and the advanced alternative to the social sharing module: a block you place wherever you want, with your choice of networks, order and colors.', 'machete' ); ?></div>

		<?php if ( $machete_note ) { ?>
		<p class="machete-module-note"><?php echo esc_html( $machete_note ); ?></p>
		<?php } ?>

		<?php if ( $machete_share_block['active'] ) { ?>
		<div class="machete-module-active-indicator"><?php esc_html_e( 'Active', 'machete' ); ?></div>
		<?php } ?>
	</div>

	<div class="machete-module-bottom">
		<div class="machete-module-toggle-active">
		<?php
		if ( ! $machete_share_block['active'] && $machete_share_block['can'] ) {
			$machete_label = $machete_share_block['installed'] ? __( 'Activate', 'machete' ) : __( 'Install', 'machete' );
			if ( $machete_share_block['supported'] ) {
				?>
				<a class="button-primary" href="<?php echo esc_url( $machete_social->share_block_url() ); ?>"><?php echo esc_html( $machete_label ); ?></a>
			<?php } else { ?>
				<span class="button-secondary button-disabled"><?php echo esc_html( $machete_label ); ?></span>
				<?php
			}
		}
		?>
		</div>
	</div>

</div></div>
