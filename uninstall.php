<?php
/**
 * Uninstall String Inspector.
 *
 * Removes plugin options from the database when the plugin is deleted.
 *
 * @since 1.0.0
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	die();
}

delete_option( 'azrcrv-stri' );
