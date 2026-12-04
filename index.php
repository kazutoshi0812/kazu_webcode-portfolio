<?php
/**
 * 固定ページ以外の表示。投稿一覧や投稿詳細の予備。
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
        <main>
            <section class="p-concept">
                <div class="p-concept__inner">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : ?>
                            <?php the_post(); ?>
                            <div class="c-section-title">
                                <h1 class="c-section-title__heading"><?php the_title(); ?></h1>
                            </div>
                            <?php the_content(); ?>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <div class="c-section-title">
                            <h1 class="c-section-title__heading">ページが見つかりません</h1>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
<?php
get_footer();
