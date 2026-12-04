<?php
/**
 * パンくず。
 *
 * @var array $args {
 *     @type string $modifier ページ別のクラス。
 *     @type string $current  現在のページ名。
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!isset($args) || !is_array($args)) {
    $args = array();
}

$class = 'c-breadcrumb';

if (!empty($args['modifier'])) {
    $class .= ' ' . $args['modifier'];
}

$current = isset($args['current']) ? $args['current'] : '';
$current_url = get_queried_object_id() ? get_permalink(get_queried_object_id()) : home_url('/');
?>
<section class="<?php echo esc_attr($class); ?>">
    <ol class="c-breadcrumb__list">
        <li class="c-breadcrumb__item">
            <a class="c-breadcrumb__link" href="<?php echo esc_url(home_url('/')); ?>">Top</a>
        </li>
        <li class="c-breadcrumb__item">
            <a class="c-breadcrumb__link" href="<?php echo esc_url($current_url); ?>" aria-current="page"><?php echo esc_html($current); ?></a>
        </li>
    </ol>
</section>
