<?php
/**
 * Script functions.
 */

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoremIpsumGenerator;

/**
 * Register admin scripts.
 *
 * @since 1.0.0
 */
function register_admin_scripts() {
	wp_register_script( 'azrcrv-admin-standard-js', esc_url_raw( plugins_url( '../assets/js/admin-standard.js', __FILE__ ) ), array(), '26.6.8', true );
}

/**
 * Enqueue admin scripts.
 *
 * @since 1.0.0
 */
function enqueue_admin_scripts() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['page'] ) && ( $_GET['page'] == PLUGIN_HYPHEN || $_GET['page'] == 'azrcrv-plugin-menu' ) ) {
		wp_enqueue_script( 'azrcrv-admin-standard-js' );
	}
}

function register_frontend_scripts() {
	wp_register_script( PLUGIN_HYPHEN . '-frontend', plugins_url( '../assets/js/frontend.js', __FILE__ ), array(), '2.0.0', true );
	wp_localize_script( PLUGIN_HYPHEN . '-frontend', 'azrcrvLigStrings', array(
		'copied' => __( 'Copied!', 'azrcrv-lig' ),
		'failed' => __( 'Copy failed. Select and copy the text manually.', 'azrcrv-lig' ),
	) );
}
