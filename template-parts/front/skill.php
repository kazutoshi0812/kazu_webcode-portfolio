<?php
/**
 * トップの対応スキル。ボタンでカードを切り替える。
 */

if (!defined('ABSPATH')) {
    exit;
}

$skills = array(
    array(
        'id' => 'html',
        'name' => 'HTML',
        'icon' => 'assets/image/icons/html5-fill.svg',
        'summary' => 'セマンティックなマークアップ',
        'points' => array(
            'ページ構造やコンテンツの意味に合わせた適切なタグ選定',
            '保守性・可読性を意識したHTML構造の設計',
            'SEOやアクセシビリティに配慮したマークアップ',
        ),
    ),
    array(
        'id' => 'css',
        'name' => 'CSS',
        'icon' => 'assets/image/icons/css3-fill.svg',
        'summary' => '意図が伝わるスタイリング',
        'points' => array(
            'デザインカンプに沿った余白・文字・色の再現',
            '画面幅に合わせて崩れないレスポンシブ対応',
            '保守しやすい命名とスタイルの整理',
        ),
    ),
    array(
        'id' => 'scss',
        'name' => 'SCSS',
        'icon' => 'assets/image/icons/sass.svg',
        'summary' => '再利用できるスタイル設計',
        'points' => array(
            '変数やミックスインで色・余白を共通化',
            'コンポーネント単位で分けたスタイル管理',
            '変更に強い、見通しのよい記述',
        ),
    ),
    array(
        'id' => 'javascript',
        'name' => 'JavaScript',
        'icon' => 'assets/image/icons/javascript-fill.svg',
        'summary' => '動きと操作の実装',
        'points' => array(
            'クリックやスクロールに合わせたインタラクション',
            '表示の切り替えをクラスで制御',
            '意図が読み取れる処理の分割',
        ),
    ),
    array(
        'id' => 'jquery',
        'name' => 'jQuery',
        'icon' => 'assets/image/icons/jquery.svg',
        'summary' => 'DOM操作の実装',
        'points' => array(
            '要素の取得とイベント処理を簡潔に記述',
            'クラスの付け外しで見た目を切り替え',
            '初期化を一箇所にまとめた構成',
        ),
    ),
    array(
        'id' => 'wordpress',
        'name' => 'WordPress',
        'icon' => 'assets/image/icons/wordpress-fill.svg',
        'summary' => '更新しやすいテーマ実装',
        'points' => array(
            '管理画面から更新できるテンプレート設計',
            '既存テーマのカスタマイズと不具合修正',
            'ブロックや投稿タイプに合わせたマークアップ',
        ),
    ),
    array(
        'id' => 'php',
        'name' => 'PHP',
        'icon' => 'assets/image/icons/php-fill.svg',
        'summary' => 'サーバー側の処理',
        'points' => array(
            'テンプレートへのデータの受け渡し',
            'フォームや条件分岐を含んだページ実装',
            'WordPressのテンプレート階層に沿った記述',
        ),
    ),
    array(
        'id' => 'gulp',
        'name' => 'Gulp',
        'icon' => 'assets/image/icons/gulp.svg',
        'summary' => '制作を支えるタスク自動化',
        'points' => array(
            'Sassのコンパイルとブラウザ確認の効率化',
            '画像やファイルの書き出し作業を自動化',
            '繰り返し作業を減らす開発環境の整備',
        ),
    ),
    array(
        'id' => 'ai',
        'name' => 'AI',
        'icon' => 'assets/image/icons/ai.svg',
        'summary' => '実装を助ける補助',
        'points' => array(
            'コーディングや文章の下書きにAIを活用',
            '生成結果は確認してから実装に反映',
            '調査や仕様整理の時間を短縮',
        ),
    ),
);
?>
<section class="p-skill" id="skill">
    <div class="p-skill__inner">
        <div class="c-section-title" data-aos="fade-right">
            <h2 class="c-section-title__heading">対応スキル</h2>
            <p class="c-section-title__label">SKILL</p>
        </div>
        <div class="p-skill__body">
            <div class="p-skill__board" data-aos="fade-up">
                <ul class="p-skill__list">
                    <?php foreach ($skills as $index => $skill) : ?>
                        <?php
                        $is_active = 0 === $index;
                        $button_class = 'p-skill__button js-skill-button';

                        if ($is_active) {
                            $button_class .= ' is-active';
                        }
                        ?>
                        <li class="p-skill__item">
                            <button class="<?php echo esc_attr($button_class); ?>" type="button" data-skill="<?php echo esc_attr($skill['id']); ?>" aria-controls="skill-card-<?php echo esc_attr($skill['id']); ?>" aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>">
                                <span class="p-skill__name"><?php echo esc_html($skill['name']); ?></span>
                                <img class="p-skill__icon" src="<?php echo esc_url(kazu_uri($skill['icon'])); ?>" alt="" width="72" height="72" />
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="p-skill__viewer js-skill-viewer" data-aos="fade-up" data-aos-delay="120">
                <div class="p-skill__flip js-skill-flip">
                    <?php foreach ($skills as $index => $skill) : ?>
                        <?php
                        $card_class = 'c-skill-card js-skill-card';

                        if (0 === $index) {
                            $card_class .= ' is-active';
                        }
                        ?>
                        <article class="<?php echo esc_attr($card_class); ?>" id="skill-card-<?php echo esc_attr($skill['id']); ?>" data-skill="<?php echo esc_attr($skill['id']); ?>">
                            <div class="c-skill-card__visual">
                                <p class="c-skill-card__index"><?php echo esc_html(kazu_index_label($index)); ?></p>
                                <img class="c-skill-card__icon" src="<?php echo esc_url(kazu_uri($skill['icon'])); ?>" alt="" width="104" height="104" />
                            </div>
                            <div class="c-skill-card__body">
                                <h3 class="c-skill-card__name"><?php echo esc_html($skill['name']); ?></h3>
                                <p class="c-skill-card__summary"><?php echo esc_html($skill['summary']); ?></p>
                                <ul class="c-skill-card__points">
                                    <?php foreach ($skill['points'] as $point) : ?>
                                        <li class="c-skill-card__point"><?php echo esc_html($point); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
