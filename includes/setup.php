<?php
/**
 * Setup registration of actions, filters and shortcodes.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

// Actions.
add_action( 'plugins_loaded',        __NAMESPACE__ . '\\load_languages' );
add_action( 'admin_menu',            __NAMESPACE__ . '\\create_admin_menu' );
add_action( 'admin_init',            __NAMESPACE__ . '\\register_admin_styles' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_styles' );
add_action( 'admin_init',            __NAMESPACE__ . '\\register_admin_scripts' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_scripts' );
add_action( 'wp_enqueue_scripts',    __NAMESPACE__ . '\\enqueue_frontend_assets' );
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_options', __NAMESPACE__ . '\\save_options' );

// Filters.
add_filter( 'plugin_action_links', __NAMESPACE__ . '\\add_plugin_action_link', 10, 2 );

$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url',  __NAMESPACE__ . '\\custom_image_url' );

// Shortcode.
add_shortcode( 'azrcrv_string_inspector', __NAMESPACE__ . '\\shortcode_string_inspector' );
