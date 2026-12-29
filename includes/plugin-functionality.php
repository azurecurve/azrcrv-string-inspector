<?php
/**
 * Plugin functionality — shortcode, AJAX handler, character analysis.
 *
 * @since 1.0.0
 */
namespace azurecurve\StringInspector;

// AJAX handlers (logged-in and non-logged-in users).
add_action( 'wp_ajax_azrcrv_stri_inspect',        __NAMESPACE__ . '\\ajax_inspect' );
add_action( 'wp_ajax_nopriv_azrcrv_stri_inspect', __NAMESPACE__ . '\\ajax_inspect' );

/**
 * Render the [azrcrv_string_inspector] shortcode.
 *
 * Shortcode attributes:
 *   placeholder  – textarea placeholder text (overrides setting).
 *   button_text  – button label (overrides setting).
 *   rows         – textarea rows (default 4).
 *
 * @since 1.0.0
 *
 * @param array $atts Shortcode attributes.
 * @return string HTML output.
 */
function shortcode_string_inspector( $atts ) {

	// Enqueue assets when shortcode is actually used.
	wp_enqueue_style( PLUGIN_HYPHEN . '-frontend' );
	wp_enqueue_script( PLUGIN_HYPHEN . '-frontend' );

	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	$atts = shortcode_atts(
		array(
			'placeholder' => $options['placeholder'],
			'button_text' => $options['button_text'],
			'rows'        => 4,
		),
		$atts,
		'azrcrv_string_inspector'
	);

	static $instance = 0;
	$input_id = 'azrcrv-stri-input-' . ++$instance;
	$rows = min( 50, max( 2, (int) $atts['rows'] ) );
	$placeholder = esc_attr( $atts['placeholder'] );
	$button_text = esc_html( $atts['button_text'] );

	ob_start();
	?>
	<div class="azrcrv-stri-wrap">

		<div class="azrcrv-stri-form">
			<label for="<?php echo esc_attr( $input_id ); ?>" class="azrcrv-stri-label">
				<?php esc_html_e( 'Paste text to inspect:', 'azrcrv-stri' ); ?>
			</label>
			<textarea
				id="<?php echo esc_attr( $input_id ); ?>"
				class="azrcrv-stri-textarea"
				rows="<?php echo esc_attr( $rows ); ?>"
				placeholder="<?php echo $placeholder; ?>"
				spellcheck="false"
				autocomplete="off"
			></textarea>
			<button type="button" class="azrcrv-stri-button">
				<?php echo $button_text; ?>
			</button>
			<span class="azrcrv-stri-spinner" aria-hidden="true"></span>
		</div>

		<div class="azrcrv-stri-results" aria-live="polite"></div>

	</div>
	<?php
	return ob_get_clean();
}

/**
 * Handle the AJAX inspection request.
 *
 * @since 1.0.0
 */
function ajax_inspect() {
	check_ajax_referer( PLUGIN_HYPHEN . '-inspect', 'nonce' );

	// Deliberately not sanitising — we need the raw text including any odd characters.
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( ! isset( $_POST['text'] ) || ! is_string( $_POST['text'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid text input.', 'azrcrv-stri' ) ), 400 );
	}
	$text = wp_unslash( $_POST['text'] );
	if ( strlen( $text ) > 20000 || preg_match( '//u', $text ) !== 1 ) {
		wp_send_json_error( array( 'message' => __( 'Enter valid UTF-8 text within 20,000 bytes.', 'azrcrv-stri' ) ), 400 );
	}
	if ( preg_match_all( '/./us', $text ) > 5000 ) {
		wp_send_json_error( array( 'message' => __( 'Enter no more than 5,000 Unicode code points.', 'azrcrv-stri' ) ), 400 );
	}

	$html = build_results_html( $text );

	wp_send_json_success( array( 'html' => $html ) );
}

/**
 * Build the full results HTML for a given input string.
 *
 * @since 1.0.0
 *
 * @param string $text Raw UTF-8 input.
 * @return string Safe HTML ready to inject into the page.
 */
function build_results_html( $text ) {

	if ( $text === '' ) {
		return '<p class="azrcrv-stri-empty">' . esc_html__( 'Please enter some text to inspect.', 'azrcrv-stri' ) . '</p>';
	}

	// Split into UTF-8 code-points.
	$chars = preg_split( '//u', $text, -1, PREG_SPLIT_NO_EMPTY );
	if ( $chars === false ) {
		return '<p>' . esc_html__( 'Invalid UTF-8 text.', 'azrcrv-stri' ) . '</p>';
	}

	$total         = count( $chars );
	$special_count = 0;

	// Pre-scan for special character count.
	
	$first = strspn( $text, " " );
	$last = $total - strspn( strrev( $text ), " " );
	foreach ( $chars as $index => $char ) {
		$cp = code_point( $char );
		if ( ( is_special_character( $cp ) || ( $cp === 32 && ( $index < $first || $index >= $last ) ) ) ) {
			$special_count++;
		}
	}

	// Summary bar.
	$html = '<div class="azrcrv-stri-summary">';
	$html .= '<span class="azrcrv-stri-total">';
	$html .= sprintf(
		/* translators: %d = total character count */
		esc_html__( '%d character(s)', 'azrcrv-stri' ),
		$total
	);
	$html .= '</span>';

	if ( $special_count > 0 ) {
		$html .= '<span class="azrcrv-stri-special-count azrcrv-stri-has-special">';
		$html .= sprintf(
			/* translators: %d = number of flagged characters */
			esc_html__( '%d special/invisible character(s) flagged', 'azrcrv-stri' ),
			$special_count
		);
		$html .= '</span>';
	} else {
		$html .= '<span class="azrcrv-stri-special-count azrcrv-stri-all-clear">';
		$html .= esc_html__( 'No special characters found', 'azrcrv-stri' );
		$html .= '</span>';
	}
	$html .= '</div>';

	// Character table.
	$html .= '<div class="azrcrv-stri-table-wrap">';
	$html .= '<table class="azrcrv-stri-table">';
	$html .= '<thead><tr>';
	$html .= '<th class="azrcrv-stri-col-pos">'      . esc_html__( 'Pos',        'azrcrv-stri' ) . '</th>';
	$html .= '<th class="azrcrv-stri-col-glyph">'    . esc_html__( 'Glyph',      'azrcrv-stri' ) . '</th>';
	$html .= '<th class="azrcrv-stri-col-unicode">'  . esc_html__( 'Unicode',    'azrcrv-stri' ) . '</th>';
	$html .= '<th class="azrcrv-stri-col-hex">'      . esc_html__( 'Hex',        'azrcrv-stri' ) . '</th>';
	$html .= '<th class="azrcrv-stri-col-dec">'      . esc_html__( 'Dec',        'azrcrv-stri' ) . '</th>';
	$html .= '<th class="azrcrv-stri-col-category">' . esc_html__( 'Category',   'azrcrv-stri' ) . '</th>';
	$html .= '<th class="azrcrv-stri-col-note">'     . esc_html__( 'Note',       'azrcrv-stri' ) . '</th>';
	$html .= '</tr></thead>';
	$html .= '<tbody>';

	foreach ( $chars as $index => $char ) {
		$pos       = $index + 1;
		$cp        = code_point( $char );
		$unicode   = 'U+' . strtoupper( sprintf( '%04X', $cp ) );
		$hex       = '0x' . strtoupper( sprintf( '%02X', $cp ) );
		$dec       = $cp;
		$category  = get_unicode_category( $cp, $char );
		$note      = get_character_note( $cp );
		$is_special = ( is_special_character( $cp ) || ( $cp === 32 && ( $index < $first || $index >= $last ) ) );

		$row_class = $is_special ? ' class="azrcrv-stri-row-special"' : '';

		// Glyph display: render invisible/control characters as a visible placeholder.
		if ( $cp < 32 || ( $cp >= 127 && $cp < 160 ) ) {
			// Control character — show the Unicode control picture (U+2400+).
			$control_picture = ( $cp <= 0x1F ) ? '&#x' . strtoupper( sprintf( '%04X', 0x2400 + $cp ) ) . ';' : '&#xFFFD;';
			$glyph           = '<span class="azrcrv-stri-glyph azrcrv-stri-glyph-ctrl" title="' . esc_attr( $note ) . '">' . $control_picture . '</span>';
		} elseif ( $cp === 32 || preg_match( '/[\p{Z}\p{Cf}]/u', $char ) ) {
			// Invisible Unicode characters — show a placeholder.
			$glyph = '<span class="azrcrv-stri-glyph azrcrv-stri-glyph-invis" title="' . esc_attr( $note ) . '">' . esc_html( $cp === 32 ? '[space]' : '[invis]' ) . '</span>';
		} else {
			$glyph = '<span class="azrcrv-stri-glyph" lang="">' . esc_html( $char ) . '</span>';
		}

		$html .= '<tr' . $row_class . '>';
		$html .= '<td class="azrcrv-stri-col-pos">'      . esc_html( (string) $pos ) . '</td>';
		$html .= '<td class="azrcrv-stri-col-glyph">'    . $glyph . '</td>';
		$html .= '<td class="azrcrv-stri-col-unicode"><code>' . esc_html( $unicode ) . '</code></td>';
		$html .= '<td class="azrcrv-stri-col-hex"><code>'     . esc_html( $hex )     . '</code></td>';
		$html .= '<td class="azrcrv-stri-col-dec"><code>'     . esc_html( $dec )     . '</code></td>';
		$html .= '<td class="azrcrv-stri-col-category">'  . esc_html( $category )   . '</td>';
		$html .= '<td class="azrcrv-stri-col-note">'      . esc_html( $note )       . '</td>';
		$html .= '</tr>';
	}

	$html .= '</tbody></table>';
	$html .= '</div>';

	return $html;
}

/**
 * Return a human-readable Unicode general category for a code point.
 *
 * @since 1.0.0
 *
 * @param int $cp Unicode code point.
 * @return string Category label.
 */
function code_point( string $char ): int {
	$bytes = array_values( unpack( 'C*', $char ) );
	$n = count( $bytes );
	if ( $n === 1 ) { return $bytes[0]; }
	$cp = $bytes[0] & ( 0x7F >> $n );
	for ( $i = 1; $i < $n; $i++ ) { $cp = ( $cp << 6 ) | ( $bytes[$i] & 0x3F ); }
	return $cp;
}

function get_unicode_category( int $cp, string $char ): string {
	$categories = array(
		'Lu' => __( 'Uppercase letter', 'azrcrv-stri' ),
		'Ll' => __( 'Lowercase letter', 'azrcrv-stri' ),
		'L' => __( 'Letter', 'azrcrv-stri' ),
		'M' => __( 'Combining mark', 'azrcrv-stri' ),
		'N' => __( 'Number', 'azrcrv-stri' ),
		'Z' => __( 'Space/separator', 'azrcrv-stri' ),
		'Cc' => __( 'Control character', 'azrcrv-stri' ),
		'Cf' => __( 'Format character', 'azrcrv-stri' ),
		'P' => __( 'Punctuation', 'azrcrv-stri' ),
		'S' => __( 'Symbol', 'azrcrv-stri' ),
	);
	foreach ( $categories as $property => $label ) {
		if ( preg_match( '/\p{' . $property . '}/u', $char ) ) { return $label; }
	}
	return __( 'Other Unicode character', 'azrcrv-stri' );
}

/**
 * Return a plain-English note for notable code points.
 *
 * @since 1.0.0
 *
 * @param int $cp Unicode code point.
 * @return string Human-readable note, or empty string.
 */
function get_character_note( int $cp ): string {
	$notes = array(
		0x0000 => __( 'Null',                                                               'azrcrv-stri' ),
		0x0008 => __( 'Backspace',                                                          'azrcrv-stri' ),
		0x0009 => __( 'Horizontal tab',                                                     'azrcrv-stri' ),
		0x000A => __( 'Line feed (newline)',                                                 'azrcrv-stri' ),
		0x000B => __( 'Vertical tab',                                                       'azrcrv-stri' ),
		0x000C => __( 'Form feed',                                                          'azrcrv-stri' ),
		0x000D => __( 'Carriage return',                                                    'azrcrv-stri' ),
		0x001B => __( 'Escape',                                                             'azrcrv-stri' ),
		0x0020 => __( 'Space — check for unwanted leading/trailing spaces',                 'azrcrv-stri' ),
		0x00A0 => __( 'Non-breaking space — looks like a space but is a different character; common import problem', 'azrcrv-stri' ),
		0x00AD => __( 'Soft hyphen — invisible in most contexts; breaks exact-match comparisons', 'azrcrv-stri' ),
		0x200B => __( 'Zero-width space — completely invisible; often introduced by copy-paste from web pages', 'azrcrv-stri' ),
		0x200C => __( 'Zero-width non-joiner',                                              'azrcrv-stri' ),
		0x200D => __( 'Zero-width joiner',                                                  'azrcrv-stri' ),
		0x200E => __( 'Left-to-right mark',                                                 'azrcrv-stri' ),
		0x200F => __( 'Right-to-left mark',                                                 'azrcrv-stri' ),
		0x2013 => __( 'En dash — not an ASCII hyphen',                                      'azrcrv-stri' ),
		0x2014 => __( 'Em dash — not an ASCII hyphen',                                      'azrcrv-stri' ),
		0x2018 => __( 'Left single quotation mark — not an ASCII apostrophe',               'azrcrv-stri' ),
		0x2019 => __( 'Right single quotation mark — not an ASCII apostrophe',              'azrcrv-stri' ),
		0x201C => __( 'Left double quotation mark — not an ASCII quote',                    'azrcrv-stri' ),
		0x201D => __( 'Right double quotation mark — not an ASCII quote',                   'azrcrv-stri' ),
		0x2026 => __( 'Horizontal ellipsis — single character, not three dots',            'azrcrv-stri' ),
		0x202A => __( 'Left-to-right embedding — invisible directional control',            'azrcrv-stri' ),
		0x202B => __( 'Right-to-left embedding — invisible directional control',            'azrcrv-stri' ),
		0x202C => __( 'Pop directional formatting — invisible directional control',         'azrcrv-stri' ),
		0x202F => __( 'Narrow no-break space',                                              'azrcrv-stri' ),
		0x2060 => __( 'Word joiner — invisible',                                            'azrcrv-stri' ),
		0xFEFF => __( 'Byte-order mark (BOM) — often at the start of a CSV/text file; causes silent import corruption', 'azrcrv-stri' ),
		0xFFFD => __( 'Replacement character — indicates a character encoding error',       'azrcrv-stri' ),
	);

	return $notes[ $cp ] ?? '';
}

/**
 * Decide whether a code point should be flagged as special/problematic.
 *
 * @since 1.0.0
 *
 * @param int $cp Unicode code point.
 * @return bool True if the character warrants a highlighted row.
 */
function is_special_character( int $cp ): bool {
	// Control characters — except tab, LF, CR which are expected in multi-line text.
	if ( $cp < 32 && ! in_array( $cp, array( 0x09, 0x0A, 0x0D ), true ) ) {
		return true;
	}
	// DEL and C1 controls (127–159).
	if ( $cp >= 127 && $cp < 160 ) {
		return true;
	}
	// Specific known-problematic characters.
	$flagged = array(
		0x00A0, // Non-breaking space.
		0x00AD, // Soft hyphen.
		0x200B, // Zero-width space.
		0x200C, // Zero-width non-joiner.
		0x200D, // Zero-width joiner.
		0x200E, // LTR mark.
		0x200F, // RTL mark.
		0x202A, // LTR embedding.
		0x202B, // RTL embedding.
		0x202C, // Pop directional formatting.
		0x202F, // Narrow no-break space.
		0x2060, // Word joiner.
		0xFEFF, // BOM.
		0xFFFD, // Replacement character.
	);
	return in_array( $cp, $flagged, true ) || ( $cp >= 0x2000 && $cp <= 0x200A ) || ( $cp >= 0x2028 && $cp <= 0x202E ) || ( $cp >= 0x2061 && $cp <= 0x206F ) || in_array( $cp, array( 0x061C, 0x1680, 0x180E, 0x205F, 0x3000 ), true );
}
