<?php
/**
 * トップの制作実績。
 */

if (!defined('ABSPATH')) {
    exit;
}

$works = array(
    array(
        'title' => 'anchor-construction',
        'category' => 'コーポレートサイト（架空サイト）',
        'image' => 'assets/image/works/anchor-construction.png',
        'alt' => 'anchor-constructionサイト画像',
        'url' => 'https://kazutoshi0812.github.io/Weblab-anchor_construction/',
        'point' => '建設会社のコーポレートサイトを制作しました。動画を切り替えるメインビジュアル、ニュース一覧、2列と3列の変則グリッドによるサービス紹介、ハンバーガーメニューなど、企業サイトに必要な要素をレスポンシブで実装しています。',
    ),
    array(
        'title' => 'engbody',
        'category' => 'ランディングページ（架空サイト）',
        'image' => 'assets/image/works/engbody.png',
        'alt' => 'engbodyサイト画像',
        'url' => 'https://kazutoshi0812.github.io/engbody/',
        'point' => '英会話×パーソナルトレーニングジムのLPを制作しました。SP/PC別のメインビジュアル、トレーナー紹介、料金プランの横スクロール表示、アコーディオン形式のFAQなど、LPに必要な要素をレスポンシブで実装しています。',
    ),
    array(
        'title' => 'ekimae-dc',
        'category' => 'クリニックサイト（架空サイト）',
        'image' => 'assets/image/works/ekimae-dc.png',
        'alt' => 'ekimae-dcサイト画像',
        'url' => 'https://kazutoshi0812.github.io/ekimae-dc/',
        'point' => '歯科クリニックのコーポレートサイトを制作しました。全6ページ構成で、診療時間表・Googleマップ埋め込み・電話発信リンク(tel:)など、来院に直結する情報を見つけやすく配置しています。',
    ),
);

$specs = array(
    '担当範囲 / デザインカンプからコーディング',
    '使用技術 / HTML / CSS / JavaScript (jQuery)',
    '制作期間 / 約25日',
);
?>
<section class="p-works" id="works">
    <div class="p-works__inner">
        <div class="c-section-title" data-aos="fade-right">
            <h2 class="c-section-title__heading">制作実績</h2>
            <p class="c-section-title__label">WORKS</p>
        </div>
        <ul class="p-works__list">
            <?php foreach ($works as $index => $work) : ?>
            <li class="p-works__item" data-aos="fade-up" <?php echo kazu_aos_delay_attr($index); ?>>
                <a class="c-works-card" href="<?php echo esc_url($work['url']); ?>" target="_blank"
                    rel="noopener noreferrer">
                    <div class="c-works-card__media">
                        <img class="c-works-card__image" src="<?php echo esc_url(kazu_uri($work['image'])); ?>"
                            alt="<?php echo esc_attr($work['alt']); ?>" width="800" height="600" />
                    </div>
                    <div class="c-works-card__body">
                        <p class="c-works-card__index"><?php echo esc_html(kazu_index_label($index)); ?></p>
                        <h3 class="c-works-card__title"><?php echo esc_html($work['title']); ?></h3>
                        <p class="c-works-card__category"><?php echo esc_html($work['category']); ?></p>
                        <ul class="c-works-card__specs">
                            <?php foreach ($specs as $spec) : ?>
                            <li class="c-works-card__spec"><?php echo esc_html($spec); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="c-works-card__caption">コーディングのポイント</p>
                        <ul class="c-works-card__points">
                            <li class="c-works-card__point"><?php echo esc_html($work['point']); ?></li>
                        </ul>
                    </div>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <div class="p-works__more" data-aos="fade-up">
            <a class="c-button c-button--works" href="<?php echo esc_url(kazu_page_url('works')); ?>">
                もっと見る
                <span class="c-button__icon" aria-hidden="true"></span>
            </a>
        </div>
    </div>
</section>
