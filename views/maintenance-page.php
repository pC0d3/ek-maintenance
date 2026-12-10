<?php
/**
 * The holding page shown to visitors while maintenance mode is on.
 *
 * Deliberately a complete, self-contained document: it never calls get_header()
 * or enqueues anything, because the whole point is to keep serving something
 * sane while the theme and plugins are mid-update.
 *
 * It is dressed to match the EK Jewelry theme, but borrows nothing from it at
 * runtime. The colours, type scale and tracking below are copied from the
 * theme's assets/css/tokens.css, and the webfonts are the plugin's own copies in
 * assets/fonts, so the page looks the same whichever theme is active -- or
 * while the theme folder itself is being replaced. If a token changes in the
 * theme, mirror it here by hand.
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
$ek_maintenance_fonts = EK_MAINTENANCE_URL . 'assets/fonts/';

?><!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html( $ek_maintenance_name ); ?> &ndash; Επιστρέφουμε σύντομα</title>
    <?php // Greek subsets only, as the theme does: Greek is the primary language. ?>
    <link rel="preload" href="<?php echo esc_url( $ek_maintenance_fonts . 'gfs-didot-400-greek.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo esc_url( $ek_maintenance_fonts . 'commissioner-greek.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
    <style>
        /*
         * Webfonts -- GFS Didot (display) and Commissioner (UI), greek + latin.
         * Commissioner is a variable font, so one file per subset carries every
         * weight the page uses.
         */
        @font-face {
            font-family: "Commissioner";
            font-style: normal;
            font-weight: 300 600;
            font-display: swap;
            src: url("<?php echo esc_url( $ek_maintenance_fonts . 'commissioner-greek.woff2' ); ?>") format("woff2");
            unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
        }
        @font-face {
            font-family: "Commissioner";
            font-style: normal;
            font-weight: 300 600;
            font-display: swap;
            src: url("<?php echo esc_url( $ek_maintenance_fonts . 'commissioner-latin.woff2' ); ?>") format("woff2");
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        @font-face {
            font-family: "GFS Didot";
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url("<?php echo esc_url( $ek_maintenance_fonts . 'gfs-didot-400-greek.woff2' ); ?>") format("woff2");
            unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
        }
        @font-face {
            font-family: "GFS Didot";
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url("<?php echo esc_url( $ek_maintenance_fonts . 'gfs-didot-400-latin.woff2' ); ?>") format("woff2");
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        /* Design tokens -- the subset of the theme's tokens.css this page uses. */
        :root {
            --ek-surf: #fff;
            --ek-ink: #211d17;
            --ek-body: #6d6558;
            --ek-mut: #8a8071;
            --ek-gold: #a5824b;
            --ek-ln-12: rgba(33, 29, 23, 0.12);
            --ek-font-display: "GFS Didot", "Didot", "Times New Roman", serif;
            --ek-font-ui: "Commissioner", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --ek-ls-eyebrow: 0.34em;
            --ek-ls-logo: 0.22em;
            --ek-ls-tagline: 0.42em;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }
        html {
            -webkit-text-size-adjust: 100%;
        }
        body, h1, h2, p {
            margin: 0;
        }
        body {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 64px;
            background: var(--ek-surf);
            color: var(--ek-ink);
            font-family: var(--ek-font-ui);
            font-size: 13.5px;
            font-weight: 400;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        img {
            display: block;
            max-width: 100%;
            height: auto;
        }
        h1, h2 {
            font-family: var(--ek-font-display);
            font-weight: 400;
            line-height: 1.25;
        }

        .ek-page {
            width: 100%;
            max-width: 520px;
            text-align: center;
        }

        /* Brand lockup -- the theme header's mark, wordmark and tagline. */
        .ek-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-bottom: 56px;
        }
        .ek-brand__mark {
            height: 42px;
            width: auto;
        }
        .ek-brand__name {
            display: block;
            font-family: var(--ek-font-display);
            font-size: 24px;
            letter-spacing: var(--ek-ls-logo);
            text-transform: uppercase;
            line-height: 1.1;
        }
        .ek-brand__tagline {
            display: block;
            font-size: 8.5px;
            letter-spacing: var(--ek-ls-tagline);
            text-transform: uppercase;
            color: var(--ek-mut);
            /* Wide tracking leaves a phantom space on the right; pull it back
               so the tagline centres under the wordmark. */
            text-indent: var(--ek-ls-tagline);
        }

        .ek-eyebrow {
            font-size: 10.5px;
            letter-spacing: var(--ek-ls-eyebrow);
            text-indent: var(--ek-ls-eyebrow);
            text-transform: uppercase;
            color: var(--ek-gold);
        }
        .ek-eyebrow--mut {
            color: var(--ek-mut);
        }
        .ek-lede {
            max-width: 420px;
            margin-inline: auto;
            font-weight: 300;
            color: var(--ek-body);
        }

        .ek-primary h1 {
            margin: 18px 0 14px;
            font-size: 40px;
        }
        .ek-secondary {
            margin-top: 40px;
            padding-top: 40px;
            border-top: 1px solid var(--ek-ln-12);
        }
        .ek-secondary h2 {
            margin: 14px 0 10px;
            font-size: 22px;
        }

        /* The theme's breakpoints: tablet below 1200px, mobile below 768px. */
        @media (max-width: 1199px) {
            body {
                padding: 48px 40px;
            }
        }
        @media (max-width: 767px) {
            body {
                padding: 32px 16px;
            }
            .ek-brand {
                margin-bottom: 40px;
            }
            .ek-primary h1 {
                font-size: 25px;
            }
            .ek-secondary h2 {
                font-size: 18px;
            }
            .ek-secondary {
                margin-top: 32px;
                padding-top: 32px;
            }
        }
    </style>
</head>
<body>
    <main class="ek-page">
        <div class="ek-brand">
            <?php if ( $ek_maintenance_logo ) : ?>
                <img class="ek-brand__mark" src="<?php echo esc_url( $ek_maintenance_logo ); ?>" alt="">
            <?php endif; ?>
            <div class="ek-brand__type">
                <span class="ek-brand__name"><?php echo esc_html( $ek_maintenance_name ); ?></span>
                <span class="ek-brand__tagline" lang="en">Luxury &amp; Fashion</span>
            </div>
        </div>

        <div class="ek-primary">
            <p class="ek-eyebrow">Συντήρηση</p>
            <h1>Επιστρέφουμε σύντομα</h1>
            <p class="ek-lede">Ο ιστότοπος ενημερώνεται αυτή τη στιγμή. Θα είμαστε ξανά κοντά σας σε λίγο &mdash; ευχαριστούμε για την υπομονή σας.</p>
        </div>

        <div class="ek-secondary" lang="en">
            <p class="ek-eyebrow ek-eyebrow--mut">Maintenance</p>
            <h2>We&rsquo;ll be back shortly</h2>
            <p class="ek-lede">The site is being updated right now. Please check back in a little while &mdash; thank you for your patience.</p>
        </div>
    </main>
</body>
</html>
