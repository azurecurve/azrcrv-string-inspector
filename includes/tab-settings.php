<?php
/**
 * Admin tab: Settings.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

$tab_settings_label = esc_html__( 'Settings', 'azrcrv-stri' );

ob_start();
?>

<table class="azrcrv-settings">
	<tbody>
		<tr>
			<th scope="row" colspan="2">
				<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Shortcode', 'azrcrv-stri' ); ?></h2>
			</th>
		</tr>
		<tr>
			<td colspan="2">
				<p><?php esc_html_e( 'Add the following shortcode to any page or post to embed the String Inspector tool:', 'azrcrv-stri' ); ?></p>
				<p><code>[azrcrv_string_inspector]</code></p>
				<p><?php esc_html_e( 'Optional attributes:', 'azrcrv-stri' ); ?></p>
				<ul style="list-style: disc; padding-left: 1.5em;">
					<li><code>placeholder</code> &mdash; <?php esc_html_e( 'Custom textarea placeholder text.', 'azrcrv-stri' ); ?></li>
					<li><code>button_text</code> &mdash; <?php esc_html_e( 'Custom label for the Inspect button.', 'azrcrv-stri' ); ?></li>
					<li><code>rows</code> &mdash; <?php esc_html_e( 'Number of textarea rows (default: 4).', 'azrcrv-stri' ); ?></li>
				</ul>
				<p><?php esc_html_e( 'Example:', 'azrcrv-stri' ); ?> <code>[azrcrv_string_inspector placeholder="Paste email address here" button_text="Check" rows="2"]</code></p>
			</td>
		</tr>
		<tr>
			<th scope="row" colspan="2">
				<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Defaults', 'azrcrv-stri' ); ?></h2>
			</th>
		</tr>
		<tr>
			<th scope="row">
				<label for="placeholder"><?php esc_html_e( 'Textarea placeholder', 'azrcrv-stri' ); ?></label>
			</th>
			<td>
				<input type="text" id="placeholder" name="placeholder"
					value="<?php echo esc_attr( $options['placeholder'] ); ?>"
					class="regular-text" />
				<p class="description"><?php esc_html_e( 'Default placeholder text shown inside the textarea.', 'azrcrv-stri' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="button_text"><?php esc_html_e( 'Button label', 'azrcrv-stri' ); ?></label>
			</th>
			<td>
				<input type="text" id="button_text" name="button_text"
					value="<?php echo esc_attr( $options['button_text'] ); ?>"
					class="regular-text" />
				<p class="description"><?php esc_html_e( 'Default label for the Inspect button.', 'azrcrv-stri' ); ?></p>
			</td>
		</tr>
	</tbody>
</table>

<?php
$tab_settings = ob_get_clean();
