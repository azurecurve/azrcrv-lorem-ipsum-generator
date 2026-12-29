<?php

// Check that code was called from ClassicPress with uninstallation constant declared.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Options to remove.
// Hard-coded rather than using the PLUGIN_HYPHEN constant: WordPress/ClassicPress
// calls uninstall.php standalone, without loading the main plugin file first, so
// that constant is never defined here.
$options = array(
	'azrcrv-lig',
);

/**
 * Delete the plugin's own options for the current site.
 */
function azrcrv_lig_uninstall_delete_options( $options ) {
	foreach ( $options as $option ) {
		delete_option( $option );
	}
}

// Remove from single site.
if ( ! is_multisite() ) {

	azrcrv_lig_uninstall_delete_options( $options );

	// Remove from multisite.
} else {
	$offset = 0;
	do {
		$site_ids = get_sites( array( 'fields' => 'ids', 'number' => 100, 'offset' => $offset, 'orderby' => 'id', 'order' => 'ASC' ) );
		foreach ( $site_ids as $site_id ) {
			switch_to_blog( $site_id );
			try { azrcrv_lig_uninstall_delete_options( $options ); }
			finally { restore_current_blog(); }
		}
		$offset += count( $site_ids );
	} while ( count( $site_ids ) === 100 );
	foreach ( $options as $option ) { delete_site_option( $option ); }
}
