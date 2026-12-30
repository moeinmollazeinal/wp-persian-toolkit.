<?php
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
require_once __DIR__ . '/../includes/formatting.php';
require_once __DIR__ . '/../includes/settings.php';
function expect( $actual, $expected, $name ) {
    if ( $actual !== $expected ) {
        fwrite( STDERR, 'FAIL: ' . $name . PHP_EOL );
        exit( 1 );
    }
    echo 'PASS: ' . $name . PHP_EOL;
}
expect( wptk_convert_digits( 'Price 123.45' ), 'Price ۱۲۳.۴۵', 'Latin digits' );
expect( wptk_convert_digits( '٠١٢۳۴' ), '۰۱۲۳۴', 'Mixed Arabic and Persian digits' );
expect( wptk_convert_digits( '۱۲٣٤', 'en' ), '1234', 'ASCII digits' );
expect( wptk_convert_digits( 'سلام + ()' ), 'سلام + ()', 'Preserve non-digit characters' );
expect( wptk_convert_digits( '' ), '', 'Empty string' );
expect( wptk_sanitize_options( array( 'font' => 'bad;css:1', 'frontend_font' => '1', 'admin_font' => array( 1 ), 'woocommerce' => 1 ) ),
    array( 'font' => 'none', 'frontend_font' => 1, 'admin_font' => 0, 'rtl_helpers' => 0, 'woocommerce' => 1, 'delete_on_uninstall' => 0 ),
    'Reject unapproved fonts and invalid options' );
expect( wptk_sanitize_options( false ), wptk_defaults(), 'Safe default options' );
