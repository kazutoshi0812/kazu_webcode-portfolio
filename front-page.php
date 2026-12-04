<?php
/**
 * トップページ。
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
        <main>
            <?php
            get_template_part('template-parts/front/about');
            get_template_part('template-parts/front/concept');
            get_template_part('template-parts/front/skill');
            get_template_part('template-parts/front/works');
            get_template_part('template-parts/front/faq');
            get_template_part('template-parts/contact');
            ?>
        </main>
<?php
get_footer();
