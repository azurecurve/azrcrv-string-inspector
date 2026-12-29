<?php
/**
 * Settings functions — admin options page.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

/**
 * Return plugin options, merged with defaults.
 *
 * @since 1.0.0
 */
function get_option_with_defaults( $option_name ) {
	$defaults = array(
		'placeholder' => __( 'Paste text here to inspect it…', 'azrcrv-stri' ),
		'button_text' => __( 'Inspect', 'azrcrv-stri' ),
	);

	$options = get_option( $option_name, $defaults );
	$options = recursive_parse_args( $options, $defaults );

	return $options;
}

/**
 * Recursively merge options with defaults.
 *
 * @since 1.0.0
 */
function recursive_parse_args( $args, $defaults ) {
	$new_args = (array) $defaults;

	foreach ( $args as $key => $value ) {
		if ( is_array( $value ) && isset( $new_args[ $key ] ) ) {
			$new_args[ $key ] = recursive_parse_args( $value, $new_args[ $key ] );
		} else {
			$new_args[ $key ] = $value;
		}
	}

	return $new_args;
}

/**
 * Display admin options page.
 *
 * @since 1.0.0
 */
function display_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-stri' ) );
	}

	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	echo '<div id="' . esc_attr( PLUGIN_HYPHEN ) . '-general" class="wrap">';

		echo '<h1>' . esc_html( get_admin_page_title() ) . '</h1>';

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['settings-updated'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Settings have been saved.', 'azrcrv-stri' ) . '</strong></p></div>';
		}

		require_once 'tab-settings.php';
		require_once 'tab-instructions.php';
		require_once 'tab-other-plugins.php';
		require_once 'tabs-output.php';

	echo '</div>';
}

/**
 * Save admin options.
 *
 * @since 1.0.0
 */
function save_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action', 'azrcrv-stri' ) );
	}

	if ( ! empty( $_POST ) && check_admin_referer( PLUGIN_HYPHEN, PLUGIN_HYPHEN . '-nonce' ) ) {
		$options = get_option_with_defaults( PLUGIN_HYPHEN );

		$options['placeholder'] = isset( $_POST['placeholder'] ) && is_string( $_POST['placeholder'] ) ? sanitize_text_field( wp_unslash( $_POST['placeholder'] ) ) : $options['placeholder'];
		$options['button_text'] = isset( $_POST['button_text'] ) && is_string( $_POST['button_text'] ) ? sanitize_text_field( wp_unslash( $_POST['button_text'] ) ) : $options['button_text'];

		update_option( PLUGIN_HYPHEN, $options );

		wp_safe_redirect( add_query_arg( 'page', PLUGIN_HYPHEN . '&settings-updated', admin_url( 'admin.php' ) ) );
		exit;
	}
}
