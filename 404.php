<?php
/**
 * 404ページ。
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
        <main>
            <section class="p-works-page">
                <div class="p-works-page__inner">
                    <div class="p-works-page__content">
                        <h2 class="p-works-page__title">ページが見つかりません。</h2>
                        <a class="c-button c-button--works" href="<?php echo esc_url(home_url('/')); ?>">
                            トップへ戻る
                            <span class="c-button__icon" aria-hidden="true"></span>
                        </a>
                    </div>
                </div>
            </section>
        </main>
<?php
get_footer();
