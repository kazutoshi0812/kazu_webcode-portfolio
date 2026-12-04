<?php
/**
 * トップの自己紹介。
 */

if (!defined('ABSPATH')) {
    exit;
}

$profile = kazu_uri('assets/image/Profile/profile.png');
$profile_small = kazu_uri('assets/image/Profile/profile-480.png');
?>
<section class="p-about" id="about">
    <div class="p-about__inner">
        <div class="p-about__content">
            <p class="p-about__role">Web coder</p>
            <p class="p-about__brand">kazu_web code</p>
            <p class="p-about__person">大橋 和敏 (Ohashi Kazutoshi)</p>
            <h2 class="p-about__title">コーディングの「もうひと手間」を支える<br />制作パートナー。</h2>
            <p class="p-about__lead">忙しい制作現場に、止めないコーディングを。<br />制作の最前線に、頼れる実装力を。</p>
        </div>
        <div class="p-about__photo" aria-hidden="true">
            <img src="<?php echo esc_url($profile); ?>" srcset="<?php echo esc_attr(esc_url($profile_small) . ' 480w, ' . esc_url($profile) . ' 960w'); ?>" sizes="(min-width: 768px) 18.75rem, 72vw" alt="大橋 和敏 (Ohashi Kazutoshi)" width="960" height="960" decoding="async" fetchpriority="low" />
        </div>
        <div class="p-about__sns">
            <?php get_template_part('template-parts/sns'); ?>
        </div>
        <a class="c-button c-button--about" href="<?php echo esc_url(kazu_page_url('about')); ?>">
            詳しくはこちら
            <span class="c-button__icon" aria-hidden="true"></span>
        </a>
    </div>
</section>
