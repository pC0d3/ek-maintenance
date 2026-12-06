<?php
/**
 * The holding page shown to visitors while maintenance mode is on.
 *
 * Deliberately a complete, self-contained document: it never calls get_header()
 * or enqueues anything, because the whole point is to keep serving something
 * sane while the theme and plugins are mid-update.
 *
 * The copy is written out in Greek and English at the same time rather than
 * being run through __() and WPML. Both audiences see the page at once, and the
 * page must not depend on language resolution that may itself be updating.
 *
 * @package EK_Maintenance
 */

if ( ! defined( 'WPINC' ) ) {
    die;
}

$ek_maintenance_logo  = wp_get_attachment_image_url( EK_MAINTENANCE_LOGO_ID, 'full' );
$ek_maintenance_name  = get_bloginfo( 'name' );
$ek_maintenance_email = ek_maintenance_contact_email();
$ek_maintenance_phone = EK_MAINTENANCE_CONTACT_PHONE;

?><!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html( $ek_maintenance_name ); ?> &ndash; Επιστρέφουμε σύντομα</title>
    <style>
        html {
            box-sizing: border-box;
        }
        *, *::before, *::after {
            box-sizing: inherit;
        }
        body {
            margin: 0;
            padding: 24px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #efefef;
            color: #23282d;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .ek-card {
            width: 100%;
            max-width: 460px;
            padding: 40px 32px;
            text-align: center;
            background: #fff;
            border-radius: 5px;
            box-shadow: rgba(50, 50, 93, 0.25) 0 6px 12px -2px, rgba(0, 0, 0, 0.3) 0 3px 7px -3px;
        }
        .ek-logo {
            width: 80px;
            height: auto;
            margin: 0 auto 24px;
            display: block;
        }
        .ek-site-name {
            margin: 0 0 24px;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .ek-primary h1 {
            margin: 0 0 8px;
            font-size: 22px;
            font-weight: 600;
        }
        .ek-primary p {
            margin: 0;
            font-size: 16px;
        }
        .ek-secondary {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e5e5e5;
            color: #6c7781;
            font-size: 14px;
        }
        .ek-secondary h2 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 600;
        }
        .ek-secondary p {
            margin: 0;
        }
        .ek-contact {
            margin-top: 24px;
            font-size: 14px;
            color: #6c7781;
        }
        .ek-contact a {
            color: #23282d;
            text-decoration: none;
            border-bottom: 1px solid #c3c4c7;
        }
        .ek-contact a:hover,
        .ek-contact a:focus {
            border-bottom-color: #23282d;
        }
        @media (max-width: 480px) {
            .ek-card {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>
    <main class="ek-card">
        <?php if ( $ek_maintenance_logo ) : ?>
            <img class="ek-logo" src="<?php echo esc_url( $ek_maintenance_logo ); ?>" alt="<?php echo esc_attr( $ek_maintenance_name ); ?>">
        <?php else : ?>
            <p class="ek-site-name"><?php echo esc_html( $ek_maintenance_name ); ?></p>
        <?php endif; ?>

        <div class="ek-primary">
            <h1>Επιστρέφουμε σύντομα</h1>
            <p>Ο ιστότοπος ενημερώνεται αυτή τη στιγμή. Θα είμαστε ξανά κοντά σας σε λίγο &mdash; ευχαριστούμε για την υπομονή σας.</p>
        </div>

        <div class="ek-secondary">
            <h2>We&rsquo;ll be back shortly</h2>
            <p>The site is being updated right now. Please check back in a little while &mdash; thank you for your patience.</p>
        </div>

        <?php if ( '' !== $ek_maintenance_email || '' !== $ek_maintenance_phone ) : ?>
            <p class="ek-contact">
                Επικοινωνία / Contact:
                <?php if ( '' !== $ek_maintenance_email ) : ?>
                    <a href="mailto:<?php echo esc_attr( $ek_maintenance_email ); ?>"><?php echo esc_html( $ek_maintenance_email ); ?></a>
                <?php endif; ?>
                <?php if ( '' !== $ek_maintenance_phone ) : ?>
                    <?php if ( '' !== $ek_maintenance_email ) : ?>&middot;<?php endif; ?>
                    <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $ek_maintenance_phone ) ); ?>"><?php echo esc_html( $ek_maintenance_phone ); ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </main>
</body>
</html>
