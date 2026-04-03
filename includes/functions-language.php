<?php
/**
 * Language functions.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

/**
 * Load language files.
 *
 * @since 1.0.0
 */
function load_languages() {
	$plugin_rel_path = basename( dirname( __FILE__ ) ) . '../assets/languages';
	load_plugin_textdomain( 'azrcrv-stri', false, $plugin_rel_path );
}
