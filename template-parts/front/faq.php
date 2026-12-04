<?php
/**
 * トップのFAQ。
 */

if (!defined('ABSPATH')) {
    exit;
}

$faqs = array(
    array(
        'question' => '見積もり・構成段階から相談できますか？',
        'answer' => 'はい。実装前の構成・仕様確認や、コーディング工数のご相談から対応します。',
    ),
    array(
        'question' => 'コーディングのみの依頼は可能ですか？',
        'answer' => '可能です。デザインデータをご共有いただき、HTML / CSS / JavaScript等の実装を担当できます。',
    ),
    array(
        'question' => 'レスポンシブ対応は可能ですか？',
        'answer' => '可能です。PC・タブレット・スマートフォンの画面幅に合わせて実装します。',
    ),
    array(
        'question' => '使用するコミュニケーションツールは指定できますか？',
        'answer' => '対応可能です。表記のないツールにも対応しています。ご指定があれば対応いたします。',
    ),
    array(
        'question' => 'WordPressの実装も可能ですか？',
        'answer' => 'はい。実装前の構成・仕様確認や、コーディング工数のご相談から対応します。',
    ),
    array(
        'question' => '短納期・急ぎの案件にも対応できますか？',
        'answer' => 'スケジュールを確認したうえで、可能な範囲で柔軟に対応します。まずは納期をご相談ください。',
    ),
    array(
        'question' => 'デザインデータは何に対応していますか？',
        'answer' => 'Figma・XDをメインに対応しています。その他、ご指定がありましたら対応いたします。',
    ),
);
?>
<section class="p-faq" id="faq">
    <div class="p-faq__inner">
        <div class="c-section-title" data-aos="fade-right">
            <h2 class="c-section-title__heading">ご依頼前に多いご質問</h2>
            <p class="c-section-title__label">FAQ</p>
        </div>
        <div class="p-faq__list">
            <?php foreach ($faqs as $index => $faq) : ?>
                <?php $faq_id = 'faq-' . (string) ($index + 1); ?>
                <div class="c-faq js-faq-item" data-aos="fade-up">
                    <h3 class="c-faq__heading">
                        <button class="c-faq__button js-faq-button" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($faq_id); ?>">
                            <span class="c-faq__mark">Q</span>
                            <span class="c-faq__question"><?php echo esc_html($faq['question']); ?></span>
                            <span class="c-faq__icon" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div class="c-faq__panel js-faq-panel" id="<?php echo esc_attr($faq_id); ?>" aria-hidden="true">
                        <div class="c-faq__panel-inner">
                            <p class="c-faq__answer">
                                <span class="c-faq__mark c-faq__mark--answer">A</span>
                                <span class="c-faq__text"><?php echo esc_html($faq['answer']); ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="p-faq__note" data-aos="fade-up">上記にない内容もお気軽にご相談ください。</p>
    </div>
</section>
