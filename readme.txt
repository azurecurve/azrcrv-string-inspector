== String Inspector ==

Contributors:      azurecurve
Tags:              string, character, inspector, import, debug
Requires at least: 4.6
Tested up to:      2.3
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Embed a character inspector on any page via the [azrcrv_string_inspector] shortcode to spot invisible or special characters that cause import problems.

== Description ==

String Inspector adds a front-end tool via shortcode that lets you paste any text — an email address, username, product code, or imported value — and instantly see every character it contains.

This is particularly useful when an import is failing for no obvious reason: the original motivation was an email address with a trailing space that looked perfectly normal but was causing authentication lookups to fail.

**Features:**

* Shortcode `[azrcrv_string_inspector]` embeds the tool on any page or post
* Shows every character with its position, glyph, Unicode code point, hex value, decimal value, category, and a plain-English note
* Flags invisible and problematic characters in red — including trailing spaces, non-breaking spaces, zero-width spaces, byte-order marks, soft hyphens, and directional control characters
* Works via AJAX — no page reload required
* Supports Ctrl+Enter / Cmd+Enter in the textarea as a keyboard shortcut
* Customisable placeholder text, button label, and textarea height via shortcode attributes or admin settings

== Installation ==

1. Upload the `azrcrv-string-inspector` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu
3. Add `[azrcrv_string_inspector]` to any page or post

== Shortcode ==

    [azrcrv_string_inspector]

Optional attributes:

* `placeholder` — custom textarea placeholder text
* `button_text` — custom label for the Inspect button
* `rows` — number of textarea rows (default: 4)

Example:

    [azrcrv_string_inspector placeholder="Paste email address here" button_text="Check" rows="2"]

== Frequently Asked Questions ==

= Why are rows highlighted in red? =

Red rows indicate characters that are invisible or are known to cause problems in imports, databases, and email systems — such as non-breaking spaces (U+00A0), zero-width spaces (U+200B), byte-order marks (U+FEFF), and C0/C1 control characters.

= A space at the end of my string isn't flagged red — why? =

Regular spaces (U+0020) are valid characters and are not highlighted by default, but they are listed in the table so you can see them. Their position number and the note "check for unwanted leading/trailing spaces" make them easy to spot.

= Does this work for logged-out visitors? =

Yes — the AJAX handler is registered for both `wp_ajax` and `wp_ajax_nopriv`, so the tool works for all visitors.

== Changelog ==

= 1.0.0 =
* Initial release.
