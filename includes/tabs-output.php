<?php
/**
 * Admin tabs output — renders tabbed settings page.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;
?>

<form method="post" action="admin-post.php">

	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_save_options" />

	<?php wp_nonce_field( PLUGIN_HYPHEN, PLUGIN_HYPHEN . '-nonce' ); ?>

	<div id="tabs" class="azrcrv-ui-tabs">
		<ul class="azrcrv-ui-tabs-nav azrcrv-ui-widget-header" role="tablist">
			<li class="azrcrv-ui-state-default azrcrv-ui-state-active" aria-controls="tab-panel-settings" aria-labelledby="tab-settings" aria-selected="true" aria-expanded="true" role="tab">
				<a id="tab-settings" class="azrcrv-ui-tabs-anchor" href="#tab-panel-settings"><?php echo $tab_settings_label; // phpcs:ignore ?></a>
			</li>
			<li class="azrcrv-ui-state-default" aria-controls="tab-panel-instructions" aria-labelledby="tab-instructions" aria-selected="false" aria-expanded="false" role="tab">
				<a id="tab-instructions" class="azrcrv-ui-tabs-anchor" href="#tab-panel-instructions"><?php echo $tab_instructions_label; // phpcs:ignore ?></a>
			</li>
			<li class="azrcrv-ui-state-default" aria-controls="tab-panel-plugins" aria-labelledby="tab-plugins" aria-selected="false" aria-expanded="false" role="tab">
				<a id="tab-plugins" class="azrcrv-ui-tabs-anchor" href="#tab-panel-plugins"><?php echo $tab_plugins_label; // phpcs:ignore ?></a>
			</li>
		</ul>

		<div id="tab-panel-settings" class="azrcrv-ui-tabs-scroll" role="tabpanel" aria-hidden="false">
			<fieldset>
				<legend class="screen-reader-text"><?php echo $tab_settings_label; // phpcs:ignore ?></legend>
				<?php echo $tab_settings; // phpcs:ignore ?>
			</fieldset>
		</div>

		<div id="tab-panel-instructions" class="azrcrv-ui-tabs-scroll azrcrv-ui-tabs-hidden" role="tabpanel" aria-hidden="true">
			<fieldset>
				<legend class="screen-reader-text"><?php echo $tab_instructions_label; // phpcs:ignore ?></legend>
				<?php echo $tab_instructions; // phpcs:ignore ?>
			</fieldset>
		</div>

		<div id="tab-panel-plugins" class="azrcrv-ui-tabs-scroll azrcrv-ui-tabs-hidden" role="tabpanel" aria-hidden="true">
			<fieldset>
				<legend class="screen-reader-text"><?php echo $tab_plugins_label; // phpcs:ignore ?></legend>
				<?php echo $tab_plugins; // phpcs:ignore ?>
			</fieldset>
		</div>
	</div>

	<input type="submit" name="btn_save" value="<?php esc_attr_e( 'Save Settings', 'azrcrv-stri' ); ?>" class="button-primary" />

</form>

<div class="azrcrv-donate">
	<?php printf( esc_html__( 'Support %s', 'azrcrv-stri' ), esc_html( DEVELOPER_NAME ) ); ?>
	<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
		<input type="hidden" name="cmd" value="_s-xclick">
		<input type="hidden" name="hosted_button_id" value="MCJQN9SJZYLWJ">
		<input type="image" src="https://www.paypalobjects.com/en_US/GB/i/btn/btn_donateCC_LG.gif" border="0" name="submit" alt="PayPal – The safer, easier way to pay online.">
		<img alt="" border="0" src="https://www.paypalobjects.com/en_GB/i/scr/pixel.gif" width="1" height="1">
	</form>
	<span><?php esc_html_e( 'You can help support the development of our free plugins by donating a small amount of money.', 'azrcrv-stri' ); ?></span>
</div>
