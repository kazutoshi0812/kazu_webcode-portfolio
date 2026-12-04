<?php
/**
 * Template Name: About me
 * Template Post Type: page
 *
 * About me ページ。
 */

if (!defined('ABSPATH')) {
    exit;
}

$profile = kazu_uri('assets/image/Profile/profile.png');
$profile_small = kazu_uri('assets/image/Profile/profile-480.png');

$skills = array(
    array(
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
        'name' => 'CSS',
        'icon' => 'assets/image/icons/css3-fill.svg',
        'summary' => 'デザイン再現・レスポンシブ対応',
        'points' => array(
            'デザインカンプを忠実に再現するスタイリング',
            'PC、タブレット・スマートフォンに対応したレスポンシブ実装',
            'レイアウト崩れを防ぎ、表示品質を意識した調整',
        ),
    ),
    array(
        'name' => 'SCSS',
        'icon' => 'assets/image/icons/sass.svg',
        'summary' => '保守性・拡張性を意識した設計',
        'points' => array(
            'BEM・FLOCSSなどの設計思想に基づくCSS設計',
            '共通スタイルや命名規則を意識した管理しやすいコード',
            '変更・追加に対応しやすい、再利用性の高いスタイリング',
        ),
    ),
    array(
        'name' => 'JavaScript',
        'icon' => 'assets/image/icons/javascript-fill.svg',
        'summary' => '動的機能・アニメーション実装',
        'points' => array(
            'スクロール連動アニメーションや動的コンテンツの実装',
            'モーダル・タブなど、ユーザー操作に応じた機能の実装',
            '操作性とコードの保守性を意識したJavaScript開発',
        ),
    ),
    array(
        'name' => 'jQuery',
        'icon' => 'assets/image/icons/jquery.svg',
        'summary' => '既存案件・UI実装への柔軟な対応',
        'points' => array(
            'ハンバーガーメニューやスライダーなどのUI実装',
            'イベント処理やDOM操作によるインタラクションの実装',
            '既存サイトの構成や使用ライブラリに合わせた改修対応',
        ),
    ),
    array(
        'name' => 'Gulp',
        'icon' => 'assets/image/icons/gulp.svg',
        'summary' => '開発環境の効率化',
        'points' => array(
            'Sassのコンパイルやファイル監視などのタスク自動化',
            '開発・更新作業を効率化するビルド環境への対応',
            '案件ごとの既存タスクランナーや開発ルールに合わせた作業',
        ),
    ),
    array(
        'name' => 'WordPress',
        'icon' => 'assets/image/icons/wordpress-fill.svg',
        'summary' => '更新・運用を考慮したサイト構築',
        'points' => array(
            '静的HTMLサイトのWordPress化',
            'テーマ構造を踏まえたテンプレートの実装・カスタマイズ',
            'お知らせなど、運用担当者が更新しやすい仕組みの構築',
        ),
    ),
    array(
        'name' => 'PHP',
        'icon' => 'assets/image/icons/php-fill.svg',
        'summary' => 'WordPressの機能カスタマイズ',
        'points' => array(
            'WordPressのテンプレートや機能に関するPHP実装',
            'カスタム投稿タイプ・カスタムフィールドの設定',
            'サイトの仕様に合わせた動的コンテンツの出力',
        ),
    ),
    array(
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

$tools = array(
    array(
        'name' => 'Zoom',
        'text' => 'オンラインでの打ち合わせや画面共有に使います。実装の確認をその場で共有し、認識のずれを減らします。',
        'icons' => array(
            array(
                'src' => 'assets/image/icons/zoom.svg',
                'alt' => 'zoom logo',
            ),
        ),
    ),
    array(
        'name' => 'Google Meet',
        'text' => '遠隔での顔合わせや仕様確認に使います。画面を見ながら、その場で内容をすり合わせます。',
        'icons' => array(
            array(
                'src' => 'assets/image/icons/google-meet.svg',
                'alt' => 'google meet logo',
            ),
        ),
    ),
    array(
        'name' => 'Slack',
        'text' => '連絡やファイル共有、進捗のやり取りに使います。確認事項を残し、抜け漏れを防ぎます。',
        'icons' => array(
            array(
                'src' => 'assets/image/icons/slack.svg',
                'alt' => 'slack logo',
            ),
        ),
    ),
    array(
        'name' => 'Git・GitHub',
        'text' => '変更履歴を残し、ブランチを分けてコードを管理します。レビューしやすい単位でコミットします。',
        'icons' => array(
            array(
                'src' => 'assets/image/icons/git.svg',
                'alt' => 'git logo',
            ),
            array(
                'src' => 'assets/image/icons/github.svg',
                'alt' => 'github logo',
            ),
        ),
    ),
);

$profile_rows = array(
    '役割' => 'コーダー',
    '出身地' => '神奈川県',
    '性格' => '探究心が強く、向上心がある',
    '趣味' => '釣り・コーディング',
    '特技' => 'Webサイト制作',
    '座右の銘' => '仕事は遊び',
);

get_header();
?>
        <?php
        get_template_part(
            'template-parts/breadcrumb',
            null,
            array(
                'modifier' => 'c-breadcrumb--about',
                'current' => 'About me',
            )
        );
        ?>
        <main>
            <section class="p-profile" id="about">
                <div class="p-profile__inner">
                    <div class="p-profile__layout">
                        <header class="p-profile__heading" data-aos="fade-right">
                            <h2 class="p-profile__title">About me</h2>
                            <p class="p-profile__label">私について</p>
                        </header>
                        <div class="p-profile__photo" aria-hidden="true" data-aos="fade-up">
                            <img src="<?php echo esc_url($profile); ?>" srcset="<?php echo esc_attr(esc_url($profile_small) . ' 480w, ' . esc_url($profile) . ' 960w'); ?>" sizes="(min-width: 768px) 16.5rem, 72vw" alt="大橋 和敏 (Ohashi Kazutoshi)" width="960" height="960" decoding="async" fetchpriority="high" />
                        </div>
                        <div class="p-profile__detail" data-aos="fade-up" data-aos-delay="120">
                            <h3 class="p-profile__name">大橋 和敏</h3>
                            <p class="p-profile__name-en">Kazutoshi Ohashi</p>
                            <table class="p-profile__table">
                                <tbody>
                                    <?php foreach ($profile_rows as $term => $desc) : ?>
                                        <tr>
                                            <th class="p-profile__term" scope="row"><?php echo esc_html($term); ?></th>
                                            <td class="p-profile__desc"><?php echo esc_html($desc); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div class="p-profile__contact">
                                <div class="p-profile__contact-body">
                                    <p class="p-profile__contact-title">Contact</p>
                                    <a class="p-profile__mail" href="<?php echo esc_url('mailto:' . kazu_contact_email()); ?>">メールを送る</a>
                                </div>
                                <ul class="p-profile__sns">
                                    <?php foreach (kazu_sns_items() as $item) : ?>
                                        <li class="p-profile__sns-item">
                                            <a class="p-profile__sns-link" href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($item['label']); ?>">
                                                <img src="<?php echo esc_url(kazu_uri($item['icon'])); ?>" alt="" width="28" height="28" />
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="p-policy" id="policy">
                <div class="p-policy__inner" data-aos="fade-up">
                    <h2 class="p-policy__title">Coding Policy | コーディングへのこだわり</h2>
                    <p class="p-policy__lead">コーダーにとって<strong class="p-policy__mark">「品質 × スピード」</strong>は重要だと考えています。</p>
                    <ul class="p-policy__list">
                        <li class="p-policy__item">デザインの忠実再現とコーディングとユーザビリティを意識した実装</li>
                        <li class="p-policy__item">見た目だけでなく、運用を見越して保守性や再現性に配慮のあるコーディング</li>
                        <li class="p-policy__item">細部までこだわり、独自のチェックシートを使用した品質維持</li>
                        <li class="p-policy__item">納期の3日前には初稿提出ができるようなスピード感のある制作</li>
                    </ul>
                    <p class="p-policy__note">を大切にしています。</p>
                    <p class="p-policy__text">コーディングだけでなく、任されたフェーズの進捗管理やコミュニケーション、確認不足によるエラーを防ぎ、上流工程の方たちの負担を減らせるような立ち回りを心がけて業務を行っています。</p>
                </div>
            </section>

            <section class="p-about-page__skill" id="skill">
                <div class="p-about-page__skill-inner">
                    <header class="p-about-page__skill-heading" data-aos="fade-right">
                        <h2 class="p-about-page__skill-title">対応スキル・制作環境</h2>
                        <p class="p-about-page__skill-label">SKILLS / ENVIRONMENT</p>
                    </header>
                    <ul class="p-about-page__skill-list">
                        <?php foreach ($skills as $index => $skill) : ?>
                            <li class="p-about-page__skill-item" data-aos="fade-up"<?php echo kazu_aos_delay_attr($index, 120, 4); ?>>
                                <article class="c-env-card">
                                    <div class="c-env-card__head">
                                        <p class="c-env-card__index"><?php echo esc_html(kazu_index_label($index)); ?></p>
                                        <img class="c-env-card__icon" src="<?php echo esc_url(kazu_uri($skill['icon'])); ?>" alt="" width="104" height="104" />
                                    </div>
                                    <div class="c-env-card__body">
                                        <h3 class="c-env-card__name"><?php echo esc_html($skill['name']); ?></h3>
                                        <p class="c-env-card__summary"><?php echo esc_html($skill['summary']); ?></p>
                                        <ul class="c-env-card__points">
                                            <?php foreach ($skill['points'] as $point) : ?>
                                                <li class="c-env-card__point"><?php echo esc_html($point); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>

            <section class="p-about-page__tool" id="tool">
                <div class="p-about-page__tool-inner">
                    <header class="p-about-page__tool-heading" data-aos="fade-right">
                        <h2 class="p-about-page__tool-title">ツール・バージョン管理</h2>
                        <p class="p-about-page__tool-label">Tools &amp; Version Control</p>
                    </header>
                    <ul class="p-about-page__tool-list">
                        <?php foreach ($tools as $index => $tool) : ?>
                            <li class="p-about-page__tool-item" data-aos="fade-up"<?php echo kazu_aos_delay_attr($index, 120, 4); ?>>
                                <article class="c-env-card">
                                    <div class="c-env-card__head">
                                        <p class="c-env-card__index"><?php echo esc_html(kazu_index_label($index)); ?></p>
                                        <?php foreach ($tool['icons'] as $icon) : ?>
                                            <img class="c-env-card__icon" src="<?php echo esc_url(kazu_uri($icon['src'])); ?>" alt="<?php echo esc_attr($icon['alt']); ?>" width="104" height="104" />
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="c-env-card__body">
                                        <h3 class="c-env-card__name"><?php echo esc_html($tool['name']); ?></h3>
                                        <p class="c-env-card__text"><?php echo esc_html($tool['text']); ?></p>
                                    </div>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="p-about-page__tool-text" data-aos="fade-up">表記のないツールにも対応いたします。ご相談ください。</p>
                </div>
            </section>

            <?php get_template_part('template-parts/contact'); ?>
        </main>
<?php
get_footer();
