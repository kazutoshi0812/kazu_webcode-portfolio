<?php
/**
 * お問い合わせ。見た目はこのテーマ、送信は Contact Form 7。
 */

if (!defined('ABSPATH')) {
    exit;
}

$form_id = kazu_contact_form_id();
?>
<section class="p-contact" id="contact">
    <div class="p-contact__inner">
        <div class="c-section-title" data-aos="fade-right">
            <h2 class="c-section-title__heading">お問い合わせ</h2>
            <p class="c-section-title__label">CONTACT</p>
        </div>
        <div class="p-contact__card" data-aos="fade-up">
            <p class="p-contact__lead">コーディングのご相談・お見積もりなど、お気軽にお問い合わせください。</p>
            <?php if ($form_id && shortcode_exists('contact-form-7')) : ?>
                <?php
                echo do_shortcode(
                    sprintf(
                        '[contact-form-7 id="%d" title="お問い合わせ" html_class="p-contact__form js-contact-form"]',
                        $form_id
                    )
                );
                ?>
            <?php else : ?>
                <p class="p-contact__lead">Contact Form 7 を有効にすると、ここから送信できます。</p>
            <?php endif; ?>
        </div>
    </div>
</section>
