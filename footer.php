<?php
/**
 * フッターとスクリプトの出力位置。
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
        <footer class="l-footer">
            <div class="l-footer__inner">
                <a class="c-logo" href="<?php echo esc_url(home_url('/')); ?>">
                    <img class="c-logo__image" src="<?php echo esc_url(kazu_uri('assets/image/logo/logo.svg')); ?>" alt="kazu_web code logo" width="260" height="36" />
                </a>
                <?php get_template_part('template-parts/sns', null, array('modifier' => 'c-sns--footer')); ?>
                <p class="l-footer__copy">&copy; kazu_web code<?php echo is_front_page() ? '' : ' / Ohashi Kazutoshi'; ?></p>
            </div>
        </footer>
        <?php wp_footer(); ?>
    </body>
</html>
