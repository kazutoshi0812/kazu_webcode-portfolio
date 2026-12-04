<?php
/**
 * Template Name: Works
 * Template Post Type: page
 *
 * 制作実績ページ。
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
                    'modifier' => 'c-breadcrumb--works',
                    'current' => 'Works Page',
                )
            );
            ?>
            <section class="p-works-page">
                <div class="p-works-page__inner">
                    <div class="p-works-page__content">
                        <img class="p-works-page__image" src="<?php echo esc_url(kazu_uri('assets/image/shazai-img.png')); ?>" alt="謝罪イラスト" width="550" height="850" decoding="async" />
                        <h2 class="p-works-page__title">現在、公開可能な実績はございません。</h2>
                    </div>
                </div>
            </section>
        </main>
<?php
get_footer();
