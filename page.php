<?php
/**
 * 専用テンプレートを持たない固定ページ。
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
        <main>
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : ?>
                    <?php the_post(); ?>
                    <?php
                    get_template_part(
                        'template-parts/breadcrumb',
                        null,
                        array(
                            'modifier' => 'c-breadcrumb--works',
                            'current' => get_the_title(),
                        )
                    );
                    ?>
                    <section class="p-concept">
                        <div class="p-concept__inner">
                            <div class="c-section-title">
                                <h1 class="c-section-title__heading"><?php the_title(); ?></h1>
                            </div>
                            <?php the_content(); ?>
                        </div>
                    </section>
                <?php endwhile; ?>
            <?php endif; ?>
        </main>
<?php
get_footer();
