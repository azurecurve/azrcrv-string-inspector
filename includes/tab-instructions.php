<?php
/**
 * Admin tab: Instructions.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

$tab_instructions_label = esc_html__( 'Instructions', 'azrcrv-stri' );

ob_start();
?>

<table class="azrcrv-settings">
	<tbody>
		<tr>
			<td>
				<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'How to use String Inspector', 'azrcrv-stri' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'Add the shortcode [azrcrv_string_inspector] to any page or post.', 'azrcrv-stri' ); ?></li>
					<li><?php esc_html_e( 'On the front end, paste the text you wish to examine — an email address, username, product code, or any value causing import or processing problems.', 'azrcrv-stri' ); ?></li>
					<li><?php esc_html_e( 'Click the Inspect button.', 'azrcrv-stri' ); ?></li>
					<li><?php esc_html_e( 'A table lists every character with:', 'azrcrv-stri' ); ?>
						<ul style="list-style: disc; padding-left: 1.5em; margin-top: 0.4em;">
							<li><?php esc_html_e( 'Position — 1-based index in the string.', 'azrcrv-stri' ); ?></li>
							<li><?php esc_html_e( 'Glyph — rendered preview ([invis] for invisible characters).', 'azrcrv-stri' ); ?></li>
							<li><?php esc_html_e( 'Unicode — U+ code point notation.', 'azrcrv-stri' ); ?></li>
							<li><?php esc_html_e( 'Hex — hexadecimal value.', 'azrcrv-stri' ); ?></li>
							<li><?php esc_html_e( 'Dec — decimal value.', 'azrcrv-stri' ); ?></li>
							<li><?php esc_html_e( 'Category — Unicode general category.', 'azrcrv-stri' ); ?></li>
							<li><?php esc_html_e( 'Note — plain-English description of notable characters.', 'azrcrv-stri' ); ?></li>
						</ul>
					</li>
					<li><?php esc_html_e( 'Rows highlighted in red flag invisible or problem characters — trailing spaces, non-breaking spaces, zero-width spaces, byte-order marks, and control characters.', 'azrcrv-stri' ); ?></li>
				</ol>

				<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Common problem characters', 'azrcrv-stri' ); ?></h2>
				<table class="widefat striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Character', 'azrcrv-stri' ); ?></th>
							<th><?php esc_html_e( 'Code point', 'azrcrv-stri' ); ?></th>
							<th><?php esc_html_e( 'Why it causes problems', 'azrcrv-stri' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr><td><?php esc_html_e( 'Trailing space', 'azrcrv-stri' ); ?></td><td><code>U+0020</code></td><td><?php esc_html_e( 'Email addresses with trailing spaces fail lookups and authentication.', 'azrcrv-stri' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Non-breaking space', 'azrcrv-stri' ); ?></td><td><code>U+00A0</code></td><td><?php esc_html_e( 'Looks identical to a space but is a different character; breaks string comparisons.', 'azrcrv-stri' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Zero-width space', 'azrcrv-stri' ); ?></td><td><code>U+200B</code></td><td><?php esc_html_e( 'Completely invisible; commonly introduced by copy-pasting from web pages or PDFs.', 'azrcrv-stri' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Byte-order mark (BOM)', 'azrcrv-stri' ); ?></td><td><code>U+FEFF</code></td><td><?php esc_html_e( 'Added by some editors at the start of a file; causes silent corruption in CSV imports.', 'azrcrv-stri' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Curly quotes', 'azrcrv-stri' ); ?></td><td><code>U+2018–U+201D</code></td><td><?php esc_html_e( 'Word processors replace straight quotes with typographic equivalents that are not ASCII.', 'azrcrv-stri' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Soft hyphen', 'azrcrv-stri' ); ?></td><td><code>U+00AD</code></td><td><?php esc_html_e( 'Invisible in most contexts but present in the string; breaks exact-match comparisons.', 'azrcrv-stri' ); ?></td></tr>
					</tbody>
				</table>
			</td>
		</tr>
	</tbody>
</table>

<?php
$tab_instructions = ob_get_clean();
