<?php
/**
 * Style functions.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

/**
 * Register admin styles.
 *
 * @since 1.0.0
 */
function register_admin_styles() {
	wp_register_style( PLUGIN_HYPHEN . '-admin-styles',     esc_url_raw( plugins_url( '../assets/css/admin.css',            __FILE__ ) ), array(), '1.0.0' );
	wp_register_style( 'azrcrv-admin-standard-styles',      esc_url_raw( plugins_url( '../assets/css/admin-standard.css',   __FILE__ ) ), array(), '1.0.0' );
	wp_register_style( 'azrcrv-pluginmenu-admin-styles',    esc_url_raw( plugins_url( '../assets/css/admin-pluginmenu.css', __FILE__ ) ), array(), '1.0.0' );
}

/**
 * Enqueue admin styles.
 *
 * @since 1.0.0
 */
function enqueue_admin_styles() {
	global $pagenow;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['page'] ) && ( $_GET['page'] == PLUGIN_HYPHEN || $_GET['page'] == 'azrcrv-plugin-menu' ) || $pagenow == 'profile.php' || $pagenow == 'edit-user.php' ) {
		wp_enqueue_style( PLUGIN_HYPHEN . '-admin-styles' );
		wp_enqueue_style( 'azrcrv-admin-standard-styles' );
		wp_enqueue_style( 'azrcrv-pluginmenu-admin-styles' );
	}
}

/**
 * Enqueue front-end assets (only on pages that use the shortcode).
 *
 * @since 1.0.0
 */
function enqueue_frontend_assets() {
	wp_register_style(
		PLUGIN_HYPHEN . '-frontend',
		plugins_url( '../assets/css/string-inspector.css', __FILE__ ),
		array(),
		'1.1.0'
	);

	wp_register_script(
		PLUGIN_HYPHEN . '-frontend',
		plugins_url( '../assets/jquery/string-inspector.js', __FILE__ ),
		array( 'jquery' ),
		'1.1.0',
		true
	);

	// Pass the nonce to JS.
	wp_localize_script(
		PLUGIN_HYPHEN . '-frontend',
		'azrcrv_stri',
		array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'error' => __( 'Inspection failed. Please try again or refresh the page.', 'azrcrv-stri' ),
			'nonce'    => wp_create_nonce( PLUGIN_HYPHEN . '-inspect' ),
		)
	);
}
