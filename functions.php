<?php
/**
 * テーマの初期設定、資産の読み込み、固定ページ、お問い合わせ送信。
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * テーマ内ファイルのURL。
 *
 * @param string $path テーマルートからの相対パス。
 * @return string
 */
function kazu_uri($path = '') {
    return get_template_directory_uri() . '/' . ltrim($path, '/');
}

/**
 * ファイルの更新時刻をキャッシュ避けに使う。
 *
 * @param string $path テーマルートからの相対パス。
 * @return string
 */
function kazu_asset_version($path) {
    $file = get_template_directory() . '/' . ltrim($path, '/');

    if (file_exists($file)) {
        return (string) filemtime($file);
    }

    return '1.0.0';
}

/**
 * ページ内リンク。トップ以外ではトップの該当箇所へ戻す。
 *
 * @param string $id セクションID。
 * @return string
 */
function kazu_home_section_url($id) {
    $id = rawurlencode($id);

    if (is_front_page()) {
        return '#' . $id;
    }

    return home_url('/#' . $id);
}

/**
 * ハッシュだけのリンクは esc_url を通さず、それ以外はURLとして出す。
 *
 * @param string $url リンク先。
 * @return string
 */
function kazu_esc_href($url) {
    if (preg_match('/^#[A-Za-z0-9_-]+$/', $url)) {
        return esc_attr($url);
    }

    return esc_url($url);
}

/**
 * スラッグから固定ページのURLを返す。未作成のあいだは想定パスを返す。
 *
 * @param string $slug 固定ページのスラッグ。
 * @return string
 */
function kazu_page_url($slug) {
    $page = get_page_by_path($slug);

    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return home_url('/' . $slug . '/');
}

/**
 * プライバシーポリシーページのURL。未設定のあいだは想定パスを返す。
 *
 * @return string
 */
function kazu_privacy_policy_url() {
    $url = get_privacy_policy_url();

    if ($url !== '') {
        return $url;
    }

    return home_url('/privacy-policy/');
}

/**
 * WordPressのプライバシーポリシーを公開ページとして用意する。
 */
function kazu_ensure_privacy_policy() {
    $policy_page_id = (int) get_option('wp_page_for_privacy_policy');
    $post = $policy_page_id > 0 ? get_post($policy_page_id) : null;

    if (!$post instanceof WP_Post || $post->post_type !== 'page' || $post->post_status === 'trash') {
        $post = get_page_by_path('privacy-policy');
    }

    if (!$post instanceof WP_Post) {
        if (!class_exists('WP_Privacy_Policy_Content')) {
            require_once ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php';
        }

        $page_id = wp_insert_post(
            array(
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_title' => 'プライバシーポリシー',
                'post_name' => 'privacy-policy',
                'post_content' => WP_Privacy_Policy_Content::get_default_content(),
            ),
            true
        );

        if (is_wp_error($page_id)) {
            return;
        }

        update_post_meta($page_id, '_wp_page_template', 'page-privacy-policy.php');
        update_option('wp_page_for_privacy_policy', (int) $page_id);
        return;
    }

    $update = array('ID' => $post->ID);

    if ($post->post_status !== 'publish') {
        $update['post_status'] = 'publish';
    }

    if ($post->post_title === 'Privacy Policy') {
        $update['post_title'] = 'プライバシーポリシー';
    }

    if (count($update) > 1) {
        wp_update_post($update);
    }

    if (get_page_template_slug($post->ID) !== 'page-privacy-policy.php') {
        update_post_meta($post->ID, '_wp_page_template', 'page-privacy-policy.php');
    }

    if ((int) get_option('wp_page_for_privacy_policy') !== (int) $post->ID) {
        update_option('wp_page_for_privacy_policy', (int) $post->ID);
    }
}
add_action('init', 'kazu_ensure_privacy_policy', 5);

/**
 * 連番を 01 形式にする。
 *
 * @param int $index 0始まり。
 * @return string
 */
function kazu_index_label($index) {
    return sprintf('%02d', (int) $index + 1);
}

/**
 * data-aos-delay 属性。0のときは空文字。
 *
 * @param int $index 0始まり。
 * @param int $step  遅延の間隔。
 * @param int $cycle 0より大きいときはこの件数で折り返す。
 * @return string
 */
function kazu_aos_delay_attr($index, $step = 120, $cycle = 0) {
    $position = (int) $cycle > 0 ? (int) $index % (int) $cycle : (int) $index;
    $delay = $position * (int) $step;

    if ($delay <= 0) {
        return '';
    }

    return ' data-aos-delay="' . esc_attr((string) $delay) . '"';
}

/**
 * SNSのリンク一覧。
 *
 * @return array<int, array<string, string>>
 */
function kazu_sns_items() {
    return array(
        array(
            'label' => 'LINE',
            'url' => 'https://lin.ee/WsiatqJ',
            'icon' => 'assets/image/icons/line.svg',
        ),
        array(
            'label' => 'Instagram',
            'url' => 'https://www.instagram.com/kazutoshi_ohashi?mdxt=MXhjc2tnOXgydHd3bQ%3D%3D&utm_source=qr',
            'icon' => 'assets/image/icons/instagram.svg',
        ),
        array(
            'label' => 'X',
            'url' => 'https://x.com/kazumk?s=11&t=M8LSpk_vyGkLbbvRt_O8XA',
            'icon' => 'assets/image/icons/twitter.svg',
        ),
        array(
            'label' => 'Threads',
            'url' => 'https://www.threads.com/@kazutoshi_ohashi?igshid=NTc4MTIwNjQ2YQ==',
            'icon' => 'assets/image/icons/threads.svg',
        ),
    );
}

/**
 * お問い合わせの選択肢。
 *
 * @return string[]
 */
function kazu_contact_categories() {
    return array(
        'お見積もり',
        'コーディング',
        'ホームページ新規作成',
        'ホームページリニューアル',
        'メニュー',
        'メニュー',
    );
}

/**
 * 受信先。Aboutページのメールアドレスに送る。
 *
 * @return string
 */
function kazu_contact_email() {
    return apply_filters('kazu_contact_email', 'kazu.webcode@gmail.com');
}

/**
 * Contact Form 7 のフォーム本文。項目は kazu_contact_categories() と揃える。
 *
 * @return string
 */
function kazu_contact_form_template() {
    $categories = array_values(array_unique(kazu_contact_categories()));
    $options = '';
    $items = '';

    foreach ($categories as $category) {
        $options .= ' "' . $category . '"';
        $items .= '<li class="c-select__item" role="none">'
            . '<button class="c-select__option js-select-option" type="button" role="option" data-value="' . esc_attr($category) . '" aria-selected="false">'
            . esc_html($category)
            . '</button></li>';
    }

    return '<div class="p-contact__field">'
        . '<p class="p-contact__label"><span id="contact-category-label">お問い合わせ項目</span><span class="p-contact__required">必須</span></p>'
        . '<div class="c-select js-select" data-placeholder="お問い合わせ項目">'
        . '<button class="c-select__button js-select-button" type="button" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="contact-category-list" aria-labelledby="contact-category-label contact-category-value" aria-required="true">'
        . '<span class="c-select__text js-select-label" id="contact-category-value">お問い合わせ項目</span>'
        . '<span class="c-select__caret" aria-hidden="true"></span>'
        . '</button>'
        . '<ul class="c-select__list js-select-list" id="contact-category-list" role="listbox" aria-labelledby="contact-category-label" hidden>'
        . $items
        . '</ul>'
        . '[select* category class:c-select__value class:js-select-value include_blank' . $options . ']'
        . '<p class="c-select__error">お問い合わせ項目を選択してください。</p>'
        . '</div>'
        . '</div>'
        . '<div class="p-contact__field">'
        . '<label class="p-contact__label" for="contact-name"><span>お名前</span><span class="p-contact__required">必須</span></label>'
        . '[text* your-name id:contact-name class:p-contact__input autocomplete:name placeholder "例）山田　太郎"]'
        . '</div>'
        . '<div class="p-contact__field">'
        . '<label class="p-contact__label" for="contact-tel"><span>お電話番号</span><span class="p-contact__required">必須</span></label>'
        . '[tel* your-tel id:contact-tel class:p-contact__input autocomplete:tel placeholder "例）09012345678"]'
        . '</div>'
        . '<div class="p-contact__field">'
        . '<label class="p-contact__label" for="contact-email"><span>メールアドレス</span><span class="p-contact__required">必須</span></label>'
        . '[email* your-email id:contact-email class:p-contact__input autocomplete:email placeholder "例）example@email.com"]'
        . '</div>'
        . '<div class="p-contact__field">'
        . '<label class="p-contact__label" for="contact-message"><span>お問い合わせ内容</span><span class="p-contact__required">必須</span></label>'
        . '[textarea* your-message id:contact-message class:p-contact__input class:p-contact__input--area placeholder "お問い合わせ内容をご記入ください"]'
        . '</div>'
        . '<div class="p-contact__agree js-contact-agree-wrap">'
        . '<div class="p-contact__agree-row">'
        . '[acceptance privacy id:contact-privacy class:p-contact__check class:js-contact-agree]'
        . '<a class="p-contact__policy" id="contact-privacy-link" href="#kazu-privacy">プライバシーポリシーを確認</a>'
        . '</div>'
        . '<p class="p-contact__agree-error js-contact-agree-error" id="contact-privacy-error" role="alert">チェックボックスにチェックがありません</p>'
        . '</div>'
        . '[submit class:p-contact__submit class:js-contact-submit "送信する"]';
}

/**
 * 保存済みの Contact Form 7 の ID。未作成なら 0。
 *
 * @return int
 */
function kazu_contact_form_id() {
    return (int) get_option('kazu_cf7_form_id');
}

/**
 * Contact Form 7 のフォームを用意し、項目やメール文面をテーマ側と揃える。
 */
function kazu_ensure_contact_form() {
    if (!class_exists('WPCF7_ContactForm') || !class_exists('WPCF7_ContactFormTemplate')) {
        return;
    }

    $version = '4';
    $form_id = kazu_contact_form_id();
    $form = $form_id ? WPCF7_ContactForm::get_instance($form_id) : null;

    if ($form instanceof WPCF7_ContactForm && get_option('kazu_cf7_form_version') === $version) {
        return;
    }

    if (!$form instanceof WPCF7_ContactForm) {
        $form = WPCF7_ContactForm::get_template(array(
            'title' => 'お問い合わせ',
        ));
    }

    $form->set_title('お問い合わせ');

    $from = sprintf('%s <%s>', '[_site_title]', kazu_contact_email());

    $mail = WPCF7_ContactFormTemplate::get_default('mail');
    $mail['subject'] = '【kazu web_code】お問い合わせ（[category]）';
    $mail['sender'] = $from;
    $mail['recipient'] = kazu_contact_email();
    $mail['body'] = "お問い合わせ項目: [category]\n"
        . "お名前: [your-name]\n"
        . "お電話番号: [your-tel]\n"
        . "メールアドレス: [your-email]\n\n"
        . "お問い合わせ内容:\n[your-message]\n";
    $mail['additional_headers'] = 'Reply-To: [your-name] <[your-email]>';

    $mail_2 = WPCF7_ContactFormTemplate::get_default('mail_2');
    $mail_2['active'] = true;
    $mail_2['subject'] = '【kazu web_code】お問い合わせを受け付けました';
    $mail_2['sender'] = $from;
    $mail_2['recipient'] = '[your-email]';
    $mail_2['body'] = "[your-name] 様\n\n"
        . "お問い合わせありがとうございます。\n"
        . "以下の内容で受け付けました。確認のうえ、ご連絡します。\n\n"
        . "お問い合わせ項目: [category]\n"
        . "お名前: [your-name]\n"
        . "お電話番号: [your-tel]\n"
        . "メールアドレス: [your-email]\n\n"
        . "お問い合わせ内容:\n[your-message]\n\n"
        . "--\n"
        . "[_site_title]\n"
        . "[_site_url]\n";
    $mail_2['additional_headers'] = 'Reply-To: ' . kazu_contact_email();

    $messages = WPCF7_ContactFormTemplate::get_default('messages');

    if (!is_array($messages)) {
        $messages = array();
    }

    $messages['mail_sent_ok'] = '送信しました。内容を確認のうえ、ご連絡します。';
    $messages['mail_sent_ng'] = '送信できませんでした。時間をおいて再度お試しください。';
    $messages['validation_error'] = '送信できませんでした。入力内容をご確認ください。';
    $messages['spam'] = '送信できませんでした。時間をおいて再度お試しください。';
    $messages['invalid_required'] = 'この項目は必須です。';
    $messages['invalid_tel'] = '電話番号は数字で入力してください（ハイフンなしでも可）。';
    $messages['accept_terms'] = 'チェックボックスにチェックがありません';

    $form->set_properties(array(
        'form' => kazu_contact_form_template(),
        'mail' => $mail,
        'mail_2' => $mail_2,
        'messages' => $messages,
        'additional_settings' => "acceptance_as_validation: on\n",
    ));

    $saved = $form->save();

    if ($saved) {
        update_option('kazu_cf7_form_id', (int) $saved);
        update_option('kazu_cf7_form_version', $version);
    }
}
add_action('init', 'kazu_ensure_contact_form');

/**
 * 電話番号を半角数字ベースに揃え、ハイフンあり・なしどちらでも判定できるようにする。
 *
 * @param string $tel 入力値。
 * @return string
 */
function kazu_normalize_contact_tel($tel) {
    if (!is_string($tel) || $tel === '') {
        return $tel;
    }

    if (function_exists('mb_convert_kana')) {
        $tel = mb_convert_kana($tel, 'as', 'UTF-8');
    }

    $tel = preg_replace('/[\x{2010}-\x{2015}\x{2212}\x{30FC}\x{FF70}\x{FE63}\x{FF0D}]/u', '-', $tel);

    return trim($tel);
}

/**
 * Contact Form 7 の電話番号を検証前に正規化する。
 *
 * @param mixed $value 投稿値。
 * @return mixed
 */
function kazu_normalize_posted_tel($value) {
    if (is_string($value)) {
        return kazu_normalize_contact_tel($value);
    }

    return $value;
}
add_filter('wpcf7_posted_data_tel', 'kazu_normalize_posted_tel');
add_filter('wpcf7_posted_data_tel*', 'kazu_normalize_posted_tel');

/**
 * フォーム内のHTMLを改行で分割しない。
 *
 * @return bool
 */
function kazu_contact_form_autop() {
    return false;
}
add_filter('wpcf7_autop_or_not', 'kazu_contact_form_autop');

/**
 * フォーム内の確認リンクを、公開中のプライバシーポリシーへ向ける。
 *
 * @param string $form フォームHTML。
 * @return string
 */
function kazu_contact_policy_link($form) {
    if (!is_string($form) || strpos($form, '#kazu-privacy') === false) {
        return $form;
    }

    return str_replace('#kazu-privacy', esc_url(kazu_privacy_policy_url()), $form);
}
add_filter('wpcf7_form_elements', 'kazu_contact_policy_link');

/**
 * テーマ機能。
 */
function kazu_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );
}
add_action('after_setup_theme', 'kazu_setup');

/**
 * Aboutページだけ、静的HTMLと同じ body クラスを足す。
 *
 * @param string[] $classes 既存のクラス。
 * @return string[]
 */
function kazu_body_class($classes) {
    if (is_page('about') || is_page_template('page-about.php')) {
        $classes[] = 'l-about-page';
    }

    return $classes;
}
add_filter('body_class', 'kazu_body_class');

/**
 * タイトルの区切りを静的ページに合わせる。
 *
 * @return string
 */
function kazu_title_separator() {
    return '|';
}
add_filter('document_title_separator', 'kazu_title_separator');

/**
 * トップのタイトルはサイト名だけにする。
 *
 * @param array<string, string> $parts タイトルの部品。
 * @return array<string, string>
 */
function kazu_document_title($parts) {
    $site_name = get_bloginfo('name');

    if ($site_name === '') {
        $site_name = 'kazu web_code';
    }

    $parts['site'] = $site_name;

    if (is_front_page()) {
        $parts['title'] = $site_name;
        unset($parts['tagline'], $parts['site']);
    }

    if (is_404()) {
        $parts['title'] = 'ページが見つかりません';
    }

    return $parts;
}
add_filter('document_title_parts', 'kazu_document_title');

/**
 * CSS と jQuery、自作スクリプトを読み込む。
 */
function kazu_enqueue_assets() {
    wp_enqueue_style(
        'kazu-theme',
        get_stylesheet_uri(),
        array(),
        kazu_asset_version('style.css')
    );

    wp_enqueue_style(
        'kazu-main',
        kazu_uri('css/style.css'),
        array('kazu-theme'),
        kazu_asset_version('css/style.css')
    );

    wp_deregister_script('jquery');
    wp_register_script(
        'jquery',
        'https://code.jquery.com/jquery-3.7.1.min.js',
        array(),
        '3.7.1',
        true
    );
    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'kazu-main',
        kazu_uri('js/main.js'),
        array('jquery'),
        kazu_asset_version('js/main.js'),
        true
    );

    wp_localize_script(
        'kazu-main',
        'kazuContact',
        array(
            'thanksUrl' => kazu_page_url('thanks'),
        )
    );
}
add_action('wp_enqueue_scripts', 'kazu_enqueue_assets');

/**
 * main.js は ES Modules なので type="module" で出す。
 *
 * @param string $tag    出力されるscriptタグ。
 * @param string $handle 登録名。
 * @param string $src    スクリプトURL。
 * @return string
 */
function kazu_script_module($tag, $handle, $src) {
    if ($handle !== 'kazu-main') {
        return $tag;
    }

    return '<script type="module" src="' . esc_url($src) . '" id="kazu-main-js"></script>' . "\n";
}
add_filter('script_loader_tag', 'kazu_script_module', 10, 3);

/**
 * 送信完了ページを用意し、テンプレートを割り当てる。
 */
function kazu_ensure_thanks_page() {
    $existing = get_page_by_path('thanks');

    if ($existing instanceof WP_Post) {
        if (get_page_template_slug($existing->ID) !== 'page-thanks.php') {
            update_post_meta($existing->ID, '_wp_page_template', 'page-thanks.php');
        }

        return;
    }

    $page_id = wp_insert_post(
        array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => '送信しました',
            'post_name' => 'thanks',
            'post_content' => '',
        ),
        true
    );

    if (is_wp_error($page_id)) {
        return;
    }

    update_post_meta($page_id, '_wp_page_template', 'page-thanks.php');
}
add_action('init', 'kazu_ensure_thanks_page');

/**
 * About と Works の固定ページを用意し、テンプレートを割り当てる。
 */
function kazu_ensure_pages() {
    if (get_option('kazu_theme_pages_ready')) {
        return;
    }

    $pages = array(
        'about' => array(
            'title' => 'About me',
            'template' => 'page-about.php',
        ),
        'works' => array(
            'title' => 'Works',
            'template' => 'page-works.php',
        ),
    );

    $ready = true;

    foreach ($pages as $slug => $page) {
        $existing = get_page_by_path($slug);

        if ($existing instanceof WP_Post) {
            update_post_meta($existing->ID, '_wp_page_template', $page['template']);
            continue;
        }

        $page_id = wp_insert_post(
            array(
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_title' => $page['title'],
                'post_name' => $slug,
                'post_content' => '',
            ),
            true
        );

        if (is_wp_error($page_id)) {
            $ready = false;
            continue;
        }

        update_post_meta($page_id, '_wp_page_template', $page['template']);
    }

    if ($ready) {
        update_option('kazu_theme_pages_ready', '1');
    }
}
add_action('init', 'kazu_ensure_pages');

/**
 * 有効化時に固定ページを作り、パーマリンクが未設定なら投稿名にする。
 */
function kazu_theme_activation() {
    kazu_ensure_pages();

    if (get_option('permalink_structure') === '') {
        update_option('permalink_structure', '/%postname%/');
    }

    flush_rewrite_rules();
}
add_action('after_switch_theme', 'kazu_theme_activation');

/**
 * 送信後に元のページのお問い合わせ欄へ戻す。
 *
 * @param string $result sent / invalid / failed。
 */
function kazu_contact_redirect($result) {
    $allowed = array('sent', 'invalid', 'failed');

    if (!in_array($result, $allowed, true)) {
        $result = 'failed';
    }

    $redirect = '';

    if (isset($_POST['redirect_to']) && is_string($_POST['redirect_to'])) {
        $redirect = wp_validate_redirect(wp_unslash($_POST['redirect_to']), '');
    }

    if ($redirect === '') {
        $redirect = wp_get_referer();
    }

    if (!$redirect) {
        $redirect = home_url('/');
    }

    $redirect = remove_query_arg('contact', $redirect);
    $hash_pos = strpos($redirect, '#');

    if (false !== $hash_pos) {
        $redirect = substr($redirect, 0, $hash_pos);
    }

    wp_safe_redirect(add_query_arg('contact', $result, $redirect) . '#contact');
    exit;
}

/**
 * お問い合わせをメールで送る。
 */
function kazu_handle_contact() {
    $nonce = isset($_POST['kazu_contact_nonce']) ? wp_unslash($_POST['kazu_contact_nonce']) : '';

    if (!is_string($nonce) || !wp_verify_nonce($nonce, 'kazu_contact')) {
        kazu_contact_redirect('invalid');
    }

    if (!empty($_POST['company'])) {
        kazu_contact_redirect('sent');
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $limit_key = 'kazu_contact_' . md5($ip);

    if (get_transient($limit_key)) {
        kazu_contact_redirect('failed');
    }

    $category = isset($_POST['category']) ? sanitize_text_field(wp_unslash($_POST['category'])) : '';
    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $tel = isset($_POST['tel']) ? sanitize_text_field(wp_unslash($_POST['tel'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    $name = str_replace(array("\r", "\n", '<', '>'), '', $name);
    $tel = str_replace(array("\r", "\n"), '', $tel);

    if (
        !in_array($category, kazu_contact_categories(), true) ||
        $name === '' ||
        $tel === '' ||
        !is_email($email) ||
        $message === ''
    ) {
        kazu_contact_redirect('invalid');
    }

    $subject = '【kazu web_code】お問い合わせ';
    $body = "お問い合わせ項目: {$category}\n"
        . "お名前: {$name}\n"
        . "お電話番号: {$tel}\n"
        . "メールアドレス: {$email}\n\n"
        . "お問い合わせ内容:\n{$message}\n";
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email,
    );

    $sent = wp_mail(kazu_contact_email(), $subject, $body, $headers);

    if (!$sent) {
        kazu_contact_redirect('failed');
    }

    set_transient($limit_key, '1', MINUTE_IN_SECONDS);
    kazu_contact_redirect('sent');
}
add_action('admin_post_nopriv_kazu_contact', 'kazu_handle_contact');
add_action('admin_post_kazu_contact', 'kazu_handle_contact');
