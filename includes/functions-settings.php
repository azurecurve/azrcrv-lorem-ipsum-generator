<?php
/**
 * Settings functions.
 */

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoremIpsumGenerator;

/**
 * Get options including defaults.
 *
 * @since 1.0.0
 */
function get_option_with_defaults( $option_name ) {

	$defaults = array(
		'text'        => array(
			'before' => esc_html__( 'To generate lorem ipsum text, set your options and click the generate button.', 'azrcrv-lig' ),
			'after'  => '',
		),
		'labels'      => array(
			'word-count'      => esc_html__( 'Number of Words', 'azrcrv-lig' ),
			'paragraph-count' => esc_html__( 'Number of Paragraphs', 'azrcrv-lig' ),
		),
		'lorem-ipsum' => array(
			'start-with-lorem'        => 1,
			'word-count'              => 50,
			'paragraph-count'         => 3,
			'maximum-word-count'      => 500,
			'maximum-paragraph-count' => 20,
		),
	);

	$options = get_option( $option_name, $defaults );

	$options = recursive_parse_args( $options, $defaults );
	$options['lorem-ipsum'] = validate_counts( $options['lorem-ipsum'] ) ?? $defaults['lorem-ipsum'];
	$options['lorem-ipsum']['start-with-lorem'] = in_array( $options['lorem-ipsum']['start-with-lorem'], array( 1, '1' ), true ) ? 1 : 0;

	return $options;
}

/**
 * Recursively parse options to merge with defaults.
 *
 * @since 1.0.0
 */
function recursive_parse_args( $args, $defaults ) {
	$new_args = (array) $defaults;

	foreach ( $new_args as $key => $default ) {
		if ( ! is_array( $args ) || ! isset( $args[$key] ) ) { continue; }
		$value = $args[$key];
		if ( is_array( $default ) ) {
			$new_args[$key] = recursive_parse_args( $value, $default );
		} elseif ( is_string( $value ) || is_int( $value ) ) {
			$new_args[$key] = is_string( $default ) ? (string) $value : $value;
		}
	}

	return $new_args;
}

/**
 * Display Settings page.
 *
 * @since 1.0.0
 */
function display_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-lig' ) );
	}

	// Retrieve plugin configuration options from database.
	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	echo '<div id="' . esc_attr( PLUGIN_HYPHEN ) . '-general" class="wrap">';

		echo '<h1>';
			echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK . PLUGIN_SHORT_SLUG . '/' ) . '"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="azurecurve" /></a>';
			echo esc_html( get_admin_page_title() );
		echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['settings-updated'] ) ) {
		echo '<div class="notice notice-success is-dismissible">
				<p><strong>' . esc_html__( 'Settings have been saved.', 'azrcrv-lig' ) . '</strong></p>
			</div>';
	}

		require_once 'tab-settings.php';
		require_once 'tab-text-settings.php';
		require_once 'tab-instructions.php';
		require_once 'tab-other-plugins.php';
		require_once 'tabs-output.php';
	?>

	</div>
	<?php
}

/**
 * Save settings.
 *
 * @since 1.0.0
 */
function save_options() {
	// Check that user has proper security level.
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action', 'azrcrv-lig' ) );
	}

	if ( request_string( PLUGIN_HYPHEN . '-nonce' ) === null ) {
		wp_die( esc_html__( 'Invalid settings request.', 'azrcrv-lig' ) );
	}
	if ( check_admin_referer( PLUGIN_HYPHEN, PLUGIN_HYPHEN . '-nonce' ) ) {
		$options = get_option_with_defaults( PLUGIN_HYPHEN );
		$counts = array();
		foreach ( array( 'word-count', 'maximum-word-count', 'paragraph-count', 'maximum-paragraph-count' ) as $key ) {
			$counts[$key] = request_string( $key );
		}
		$counts = validate_counts( $counts );
		if ( ! $counts || ( isset( $_POST['start-with-lorem'] ) && request_string( 'start-with-lorem' ) !== '1' ) ) {
			wp_die( esc_html__( 'Enter valid default and maximum counts. Limits are 5000 words and 100 paragraphs; paragraphs cannot exceed words.', 'azrcrv-lig' ), '', array( 'back_link' => true ) );
		}
		$counts['start-with-lorem'] = request_string( 'start-with-lorem' ) === '1' ? 1 : 0;
		$options['lorem-ipsum'] = $counts;
		foreach ( array( 'word-count', 'paragraph-count' ) as $key ) {
			$value = request_string( 'label-' . $key );
			if ( $value === null ) { wp_die( esc_html__( 'Invalid settings request.', 'azrcrv-lig' ) ); }
			$options['labels'][$key] = sanitize_text_field( $value );
		}
		foreach ( array( 'before', 'after' ) as $key ) {
			$value = request_string( 'text-' . $key );
			if ( $value === null ) { wp_die( esc_html__( 'Invalid settings request.', 'azrcrv-lig' ) ); }
			$options['text'][$key] = wp_kses_post( $value );
		}

		// Store updated options array to database.
		update_option( PLUGIN_HYPHEN, $options );

		// Redirect the page to the configuration form that was processed.
		wp_safe_redirect( add_query_arg( array( 'page' => PLUGIN_HYPHEN, 'settings-updated' => 'true' ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
