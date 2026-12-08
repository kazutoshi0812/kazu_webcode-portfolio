<?php
/**
 * Template Name: Privacy Policy
 * Template Post Type: page
 *
 * プライバシーポリシー。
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
                            'modifier' => 'c-breadcrumb--privacy',
                            'current' => get_the_title(),
                        )
                    );
                    ?>
                    <section class="p-privacy">
                        <div class="p-privacy__inner">
                            <div class="c-section-title">
                                <h1 class="c-section-title__heading"><?php the_title(); ?></h1>
                                <p class="c-section-title__label">PRIVACY POLICY</p>
                            </div>
                            <div class="p-privacy__body">
                                <?php the_content(); ?>
                            </div>
                        </div>
                    </section>
                <?php endwhile; ?>
            <?php endif; ?>
        </main>
<?php
get_footer();
