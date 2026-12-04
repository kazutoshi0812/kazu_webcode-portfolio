<?php
/**
 * SNSアイコンの並び。
 *
 * @var array $args {
 *     @type string $modifier c-sns に追加するクラス。
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!isset($args) || !is_array($args)) {
    $args = array();
}

$class = 'c-sns';

if (!empty($args['modifier'])) {
    $class .= ' ' . $args['modifier'];
}
?>
<ul class="<?php echo esc_attr($class); ?>">
    <?php foreach (kazu_sns_items() as $item) : ?>
        <li class="c-sns__item">
            <a class="c-sns__link" href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($item['label']); ?>">
                <img class="c-sns__icon" src="<?php echo esc_url(kazu_uri($item['icon'])); ?>" alt="<?php echo esc_attr($item['label']); ?>" width="40" height="40" />
            </a>
        </li>
    <?php endforeach; ?>
</ul>
