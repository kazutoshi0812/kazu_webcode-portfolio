<?php
/**
 * 文書の先頭とヘッダー。
 */

if (!defined('ABSPATH')) {
    exit;
}

$kazu_is_about = is_page('about') || is_page_template('page-about.php');

if ($kazu_is_about) {
    $kazu_nav = array(
        array(
            'label' => 'About me',
            'url' => '#about',
            'current' => false,
        ),
        array(
            'label' => 'Policy',
            'url' => '#policy',
            'current' => false,
        ),
        array(
            'label' => 'Skills',
            'url' => '#skill',
            'current' => false,
        ),
        array(
            'label' => 'Tools',
            'url' => '#tool',
            'current' => false,
        ),
    );
    $kazu_contact_url = '#contact';
} else {
    $kazu_nav = array(
        array(
            'label' => 'About me',
            'url' => is_front_page() ? '#about' : kazu_page_url('about'),
            'current' => false,
        ),
        array(
            'label' => 'Concept',
            'url' => kazu_home_section_url('concept'),
            'current' => false,
        ),
        array(
            'label' => 'Skill',
            'url' => kazu_home_section_url('skill'),
            'current' => false,
        ),
        array(
            'label' => 'Works',
            'url' => kazu_home_section_url('works'),
            'current' => false,
        ),
        array(
            'label' => 'FAQ',
            'url' => kazu_home_section_url('faq'),
            'current' => false,
        ),
    );
    $kazu_contact_url = kazu_home_section_url('contact');
}

$kazu_description = '忙しい制作現場に、止めないコーディングを。Webサイト・LP・WordPressの実装を担当します。';
$kazu_og_url = is_singular() ? get_permalink() : home_url('/');
?><!doctype html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>" />
        <meta name="viewport" content="width=device-width,initial-scale=1.0" />
        <meta name="format-detection" content="telephone=no" />
        <meta name="description" content="<?php echo esc_attr($kazu_description); ?>" />
        <meta name="keywords" content="kazu web_code" />
        <meta property="og:title" content="<?php echo esc_attr(wp_get_document_title()); ?>" />
        <meta property="og:type" content="website" />
        <meta property="og:url" content="<?php echo esc_url($kazu_og_url); ?>" />
        <meta property="og:image" content="<?php echo esc_url(kazu_uri('assets/image/Profile/profile.jpg')); ?>" />
        <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name') !== '' ? get_bloginfo('name') : 'kazu web_code'); ?>" />
        <meta property="og:description" content="<?php echo esc_attr($kazu_description); ?>" />
        <meta name="robots" content="noindex, nofollow" />
        <meta name="googlebot" content="noindex, nofollow" />
        <meta name="msnbot" content="noindex, nofollow" />
        <meta name="slurp" content="noindex, nofollow" />
        <link rel="icon" href="<?php echo esc_url(kazu_uri('assets/image/favicon_io/favicon.ico')); ?>" sizes="any" />
        <link rel="icon" type="image/png" href="<?php echo esc_url(kazu_uri('assets/image/favicon_io/favicon/favicon-96x96.png')); ?>" sizes="96x96" />
        <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(kazu_uri('assets/image/favicon_io/favicon/apple-touch-icon.png')); ?>" />
        <link rel="manifest" href="<?php echo esc_url(kazu_uri('assets/image/favicon_io/favicon/site.webmanifest')); ?>" />
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
        <?php wp_body_open(); ?>
        <header class="l-header js-header">
            <div class="l-header__overlay js-drawer-overlay"></div>
            <div class="l-header__inner">
                <h1 class="l-header__title">
                    <a class="c-logo" href="<?php echo esc_url(home_url('/')); ?>">
                        <img class="c-logo__image" src="<?php echo esc_url(kazu_uri('assets/image/logo/logo.svg')); ?>" alt="kazu_web code logo" width="260" height="36" />
                    </a>
                </h1>
                <button class="hamburger-menu js-drawer-button" type="button" aria-expanded="false" aria-controls="drawer-menu" aria-label="メニューを開く">
                    <span class="hamburger-menu__line"></span>
                </button>
            </div>
            <div class="l-header__content js-drawer" id="drawer-menu">
                <nav class="l-header__nav" aria-label="メインメニュー">
                    <ul class="l-header__list">
                        <?php foreach ($kazu_nav as $item) : ?>
                            <li class="l-header__item">
                                <a class="l-header__link" href="<?php echo kazu_esc_href($item['url']); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($item['label']); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <a class="c-button c-button--header" href="<?php echo kazu_esc_href($kazu_contact_url); ?>">
                    お問い合わせ・ご相談はこちら
                    <span class="c-button__icon" aria-hidden="true"></span>
                </a>
                <?php if (is_front_page()) : ?>
                    <div class="l-header__sns">
                        <?php get_template_part('template-parts/sns'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </header>
