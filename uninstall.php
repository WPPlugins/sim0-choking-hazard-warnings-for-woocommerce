<?php
/**
 * Uninstall: removes data only when the store owner opted in under Settings.
 *
 * @package Sim0_Choking_Hazard_Warnings
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( 'yes' !== get_option( 'sim0chw_remove_data', 'no' ) ) {
	return;
}

$sim0chw_meta_keys = array( 'small_parts', 'balloon', 'ball', 'marble' );
foreach ( $sim0chw_meta_keys as $sim0chw_key ) {
	delete_post_meta_by_key( '_sim0chw_' . $sim0chw_key );
}

$sim0chw_options = array( 'signal', 'location', 'remove_data' );
foreach ( $sim0chw_options as $sim0chw_key ) {
	delete_option( 'sim0chw_' . $sim0chw_key );
}

// Per-user dismissal of the setup notice.
delete_metadata( 'user', 0, 'sim0chw_dismissed_setup', '', true );
