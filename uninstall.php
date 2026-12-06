<?php
/**
 * Removes everything the plugin stored.
 *
 * @package EK_Maintenance
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    die;
}

delete_option( 'ek_maintenance_active' );
