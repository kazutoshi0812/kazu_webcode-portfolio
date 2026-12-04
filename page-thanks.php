<?php
/**
 * Template Name: Thanks
 * Template Post Type: page
 *
 * お問い合わせ送信後のページ。
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
        <main>
            <?php
            get_template_part(
                'template-parts/breadcrumb',
                null,
                array(
                    'modifier' => 'c-breadcrumb--thanks',
                    'current' => '送信完了',
                )
            );
            ?>
            <section class="p-thanks">
                <div class="p-thanks__inner">
                    <div class="c-section-title">
                        <h1 class="c-section-title__heading">送信しました</h1>
                        <p class="c-section-title__label">THANK YOU</p>
                    </div>
                    <div class="p-thanks__card">
                        <p class="p-thanks__lead">お問い合わせありがとうございます。内容を確認のうえ、ご連絡します。</p>
                        <a class="c-button p-thanks__button" href="<?php echo esc_url(home_url('/')); ?>">トップへ戻る</a>
                    </div>
                </div>
            </section>
        </main>
<?php
get_footer();
