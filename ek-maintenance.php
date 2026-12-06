<?php
/**
 * @since             1.0.0
 * @package           EK_Maintenance
 *
 * @wordpress-plugin
 * Plugin Name:       EK Maintenance
 * Description:       One-click maintenance mode. Adds a toggle to the admin bar; visitors get a branded holding page served with HTTP 503 while administrators keep browsing the live site.
 * Version:           1.0.0
 * Author:            Thanos Papakonstantinou
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ek-maintenance
 * Domain Path:       /languages
 * Requires at least: 6.5
 * Requires PHP:      8.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

define( 'EK_MAINTENANCE_PATH', plugin_dir_path( __FILE__ ) );
define( 'EK_MAINTENANCE_OPTION', 'ek_maintenance_active' );

// Same attachment ek-admin uses for the login logo. Media lives on production, so
// this resolves to a real image on the live host and to nothing locally.
define( 'EK_MAINTENANCE_LOGO_ID', 42672 );

// Shown on the holding page. The email defaults to the site admin address; set a
// public one here if that is not the address customers should write to. Leave the
// phone empty to hide that line entirely.
define( 'EK_MAINTENANCE_CONTACT_EMAIL', '' );
define( 'EK_MAINTENANCE_CONTACT_PHONE', '' );

function ek_maintenance_capability(): string
{
    return (string) apply_filters( 'ek_maintenance_capability', 'manage_options' );
}

function ek_maintenance_user_can_manage(): bool
{
    return current_user_can( ek_maintenance_capability() );
}

function ek_maintenance_is_active(): bool
{
    return '1' === get_option( EK_MAINTENANCE_OPTION, '' );
}

function ek_maintenance_toggle_url(): string
{
    return wp_nonce_url(
        admin_url( 'admin-post.php?action=ek_maintenance_toggle' ),
        'ek_maintenance_toggle'
    );
}

function ek_maintenance_contact_email(): string
{
    $email = EK_MAINTENANCE_CONTACT_EMAIL;

    if ( '' === $email ) {
        $email = (string) get_option( 'admin_email', '' );
    }

    return is_email( $email ) ? $email : '';
}

/**
 * Serves the holding page to everyone except administrators.
 *
 * Hooked to template_redirect on purpose: it only fires on front-end page
 * requests, so wp-admin, wp-login.php, AJAX, WP-Cron and the REST API stay
 * reachable without needing any extra guards here.
 */
function ek_maintenance_maybe_block(): void
{
    if ( ! ek_maintenance_is_active() || ek_maintenance_user_can_manage() ) {
        return;
    }

    // 503 rather than 200 tells search engines this is temporary, so the indexed
    // pages and their rankings survive an update window.
    status_header( 503 );
    header( 'Retry-After: 3600' );
    header( 'X-Robots-Tag: noindex' );
    nocache_headers();

    require EK_MAINTENANCE_PATH . 'views/maintenance-page.php';
    exit;
}

function ek_maintenance_admin_bar_toggle( WP_Admin_Bar $wp_admin_bar ): void
{
    if ( ! ek_maintenance_user_can_manage() ) {
        return;
    }

    $active = ek_maintenance_is_active();

    $title = sprintf(
        '<span style="color:%1$s;">&#9679;</span> %2$s',
        $active ? '#ff6b6b' : '#8c8f94',
        $active
            ? esc_html__( 'Maintenance ON', 'ek-maintenance' )
            : esc_html__( 'Maintenance OFF', 'ek-maintenance' )
    );

    $wp_admin_bar->add_node( array(
        'id'    => 'ek-maintenance',
        'title' => $title,
        'href'  => ek_maintenance_toggle_url(),
        'meta'  => array(
            'title' => $active
                ? esc_attr__( 'Turn maintenance mode off', 'ek-maintenance' )
                : esc_attr__( 'Turn maintenance mode on', 'ek-maintenance' ),
        ),
    ) );
}

function ek_maintenance_handle_toggle(): void
{
    check_admin_referer( 'ek_maintenance_toggle' );

    if ( ! ek_maintenance_user_can_manage() ) {
        wp_die(
            esc_html__( 'You do not have permission to change maintenance mode.', 'ek-maintenance' ),
            esc_html__( 'Access denied', 'ek-maintenance' ),
            array( 'response' => 403, 'back_link' => true )
        );
    }

    update_option( EK_MAINTENANCE_OPTION, ek_maintenance_is_active() ? '' : '1' );

    $redirect = wp_get_referer();

    wp_safe_redirect( $redirect ? $redirect : admin_url() );
    exit;
}

/**
 * Nags on every admin screen while the site is dark, so an update window cannot
 * quietly turn into an overnight outage.
 */
function ek_maintenance_admin_notice(): void
{
    if ( ! ek_maintenance_is_active() || ! ek_maintenance_user_can_manage() ) {
        return;
    }

    printf(
        '<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s <a href="%3$s">%4$s</a></p></div>',
        esc_html__( 'Maintenance mode is on.', 'ek-maintenance' ),
        esc_html__( 'Visitors see the holding page; only administrators can browse the site.', 'ek-maintenance' ),
        esc_url( ek_maintenance_toggle_url() ),
        esc_html__( 'Turn it off', 'ek-maintenance' )
    );
}

/**
 * Deactivating the plugin must never leave the site stranded behind the holding
 * page, so drop the flag rather than remembering it.
 */
function ek_maintenance_deactivate(): void
{
    delete_option( EK_MAINTENANCE_OPTION );
}

/* ---------------------------------------------------------------------------
 * Hook registrations
 * ------------------------------------------------------------------------ */

add_action( 'template_redirect', 'ek_maintenance_maybe_block' );
add_action( 'admin_bar_menu', 'ek_maintenance_admin_bar_toggle', 100 );
add_action( 'admin_post_ek_maintenance_toggle', 'ek_maintenance_handle_toggle' );
add_action( 'admin_notices', 'ek_maintenance_admin_notice' );

register_deactivation_hook( __FILE__, 'ek_maintenance_deactivate' );
