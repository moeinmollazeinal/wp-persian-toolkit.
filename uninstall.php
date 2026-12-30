<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}
$options = get_option( 'wptk_options', array() );
if ( is_array( $options ) && ! empty( $options['delete_on_uninstall'] ) ) {
    delete_option( 'wptk_options' );
}
// This intentionally does not iterate through multisite installations.
