<?php
/**
 * Plugin Name: WP Persian Toolkit
 * Description: Opt-in Persian typography, digit formatting and WooCommerce UI helpers.
 * Version: 0.1.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-persian-toolkit
 * Domain Path: /languages
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
require_once __DIR__ . '/includes/formatting.php';
require_once __DIR__ . '/includes/settings.php';

function wptk_is_persian_locale() {
    return 1 === preg_match( '/^fa(?:[_-]|$)/i', determine_locale() );
}

function wptk_digits_shortcode( $atts, $content = '' ) {
    $atts = shortcode_atts( array( 'to' => 'fa' ), $atts, 'wptk_digits' );
    return esc_html( wptk_convert_digits( (string) $content, $atts['to'] === 'en' ? 'en' : 'fa' ) );
}
add_shortcode( 'wptk_digits', 'wptk_digits_shortcode' );

function wptk_woocommerce_strings( $translation, $text, $domain ) {
    if ( 'woocommerce' !== $domain || ! wptk_is_persian_locale() || ! wptk_options()['woocommerce'] ) {
        return $translation;
    }
    // Preserve translations supplied by WordPress or another localization plugin.
    if ( $translation !== $text ) {
        return $translation;
    }
    $strings = wptk_woocommerce_dictionary();
    return $strings[$text] ?? $translation;
}
add_filter( 'gettext', 'wptk_woocommerce_strings', 20, 3 );

function wptk_add_styles( $admin = false ) {
    if ( ! wptk_is_persian_locale() ) {
        return;
    }
    $settings = wptk_options();
    $rules = '';
    if ( $settings['font'] !== 'none' && ( $admin ? $settings['admin_font'] : $settings['frontend_font'] ) ) {
        $families = wptk_font_stacks();
        $family = $families[$settings['font']];
        $selector = $admin ? 'body.wp-admin, .wp-admin input, .wp-admin select, .wp-admin textarea' : 'body, input, select, textarea';
        $rules .= $selector . '{font-family:' . $family . ';}';
    }
    if ( ! $admin && $settings['rtl_helpers'] ) {
        $rules .= '.wptk-rtl{direction:rtl;text-align:start;}.wptk-ltr{direction:ltr;text-align:start;}.wptk-isolate{unicode-bidi:isolate;}';
    }
    if ( '' !== $rules ) {
        wp_register_style( 'wptk-local-style', false, array(), '0.1.0' );
        wp_enqueue_style( 'wptk-local-style' );
        wp_add_inline_style( 'wptk-local-style', $rules );
    }
}
add_action( 'wp_enqueue_scripts', static function () { wptk_add_styles(); } );
add_action( 'admin_enqueue_scripts', static function () { wptk_add_styles( true ); } );
