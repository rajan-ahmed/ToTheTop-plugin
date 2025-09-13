<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}
// remove plugin options
delete_option( 'tothetop_options' );
