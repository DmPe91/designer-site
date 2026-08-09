<?php
require_once get_template_directory() . '/inc/class-walker-social-menu.php';
// ============================================
// 1. ПОДДЕРЖКА ТЕМЫ
// ============================================
function project_m_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'project_m_setup');

// ============================================
// 2. МЕНЮ
// ============================================
function project_m_menus() {
    register_nav_menus(array(
        'main-menu'   => 'Главное меню в шапке',
        'social-menu' => 'Соцсети',
    ));
}
add_action('init', 'project_m_menus');


// ============================================
// 4. ACF: СОХРАНЕНИЕ И ЗАГРУЗКА ПОЛЕЙ ИЗ JSON
// ============================================
add_filter('acf/settings/save_json', 'project_m_acf_json_save');
function project_m_acf_json_save($path) {
    return get_template_directory() . '/acf-json';
}

add_filter('acf/settings/load_json', 'project_m_acf_json_load');
function project_m_acf_json_load($paths) {
    unset($paths[0]);
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
}

// ============================================
// 5. ФУНКЦИЯ-ПОМОЩНИК (поля со страницы настроек)
// ============================================
/**
 * Получить ACF-поле со страницы настроек
 */
function get_settings_field($field_name, $default = '') {
    // Находим страницу настроек по slug
    static $settings_page_id = null;
    
    if ($settings_page_id === null) {
        $settings_page = get_page_by_path('nastrojki-sajta'); // Замени на slug
        $settings_page_id = $settings_page ? $settings_page->ID : false;
    }
    
    if (!$settings_page_id) {
        return $default;
    }
    
    $value = get_field($field_name, $settings_page_id);
    return $value ?: $default;
}

// ============================================
// 6. СТИЛИ И СКРИПТЫ
// ============================================
function project_m_scripts() {
    // 1. ПОДКЛЮЧАЕМ CSS SWIPER ПРЯМО ИЗ CDN (или из node_modules, если настроено)
    // Это гарантирует, что стили загрузятся на 100%
    ///wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');

    // 2. Твои основные стили
    wp_enqueue_style('project-m-style', get_template_directory_uri() . '/dist/css/style.css', array(), '1.0.0');
    
    // 3. Твой JS (с type="module")
    wp_enqueue_script('project-m-script', get_template_directory_uri() . '/dist/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'project_m_scripts');

// Подключаем main.js как модуль (твой существующий код)
add_filter('script_loader_tag', function($tag, $handle) {
    if ($handle === 'project-m-script') {
        return str_replace('<script ', '<script type="module" ', $tag);
    }
    return $tag;
}, 10, 2);

function project_m_post_types() {
    // ============================================
    // УСЛУГИ (публичный, с архивом)
    // ============================================
    register_post_type('service', array(
        'label'       => 'Услуги',
        'labels'      => array(
            'name'          => 'Услуги',
            'singular_name' => 'Услуга',
            'add_new'       => 'Добавить услугу',
            'add_new_item'  => 'Добавить новую услугу',
            'edit_item'     => 'Редактировать услугу',
        ),
        'public'      => true,
        'supports'    => array('title'),
        'menu_icon'   => 'dashicons-hammer',
        'has_archive' => true,
        'rewrite'     => array('slug' => 'services'),
    ));

    // ============================================
    // ПРОЕКТЫ (публичный, с архивом)
    // ============================================
    register_post_type('project', array(
        'label'       => 'Проекты',
        'labels'      => array(
            'name'          => 'Проекты',
            'singular_name' => 'Проект',
            'add_new'       => 'Добавить проект',
            'add_new_item'  => 'Добавить новый проект',
            'edit_item'     => 'Редактировать проект',
        ),
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'   => 'dashicons-portfolio',
        'has_archive' => true,
        'rewrite'     => array('slug' => 'portfolio'),
    ));

    // ============================================
    // FAQ (публичный, с архивом — будет страница /faq/)
    // ============================================
    register_post_type('faq', array(
        'label'       => 'FAQ',
        'labels'      => array(
            'name'          => 'FAQ',
            'singular_name' => 'Вопрос',
            'add_new'       => 'Добавить вопрос',
            'add_new_item'  => 'Добавить новый вопрос',
            'edit_item'     => 'Редактировать вопрос',
        ),
        'public'      => true,          // ← ПУБЛИЧНЫЙ
        'supports'    => array('title'),
        'menu_icon'   => 'dashicons-editor-help',
        'has_archive' => true,          // ← ЕСТЬ АРХИВ /faq/
        'rewrite'     => array('slug' => 'faq'),
    ));

    // ============================================
    // ЭТАПЫ РАБОТЫ (непубличный — выводится внутри FAQ)
    // ============================================
    register_post_type('step', array(
        'label'               => 'Этапы работы',
        'labels'              => array(
            'name'          => 'Этапы работы',
            'singular_name' => 'Этап',
            'add_new'       => 'Добавить этап',
            'add_new_item'  => 'Добавить новый этап',
            'edit_item'     => 'Редактировать этап',
        ),
        'public'              => false,     // ← НЕПУБЛИЧНЫЙ
        'show_ui'             => true,
        'show_in_menu'        => true,
        'supports'            => array('title'),
        'menu_icon'           => 'dashicons-list-view',
        'has_archive'         => false,     // ← НЕТ АРХИВА
        'exclude_from_search' => true,
        'publicly_queryable'  => false,
    ));

    // ============================================
// СЛАЙДЫ ГЛАВНОГО БАННЕРА
// ============================================
    register_post_type('slide', array(
    'label'               => 'Слайды',
    'labels'              => array(
        'name'          => 'Слайды',
        'singular_name' => 'Слайд',
        'add_new'       => 'Добавить слайд',
        'add_new_item'  => 'Добавить новый слайд',
        'edit_item'     => 'Редактировать слайд',
    ),
    'public'              => false,     // Не публичный (нет отдельных страниц)
    'show_ui'             => true,      // Виден в админке
    'show_in_menu'        => true,
    'menu_position'       => 5,         // Высоко в меню
    'menu_icon'           => 'dashicons-images-alt2',
    'supports'            => array('title', 'thumbnail'),
    'has_archive'         => false,
    'exclude_from_search' => true,
    'publicly_queryable'  => false,
));
}
add_action('init', 'project_m_post_types');

// ============================================
// ОБРАБОТКА ФОРМЫ ЗАКАЗА УСЛУГИ (AJAX)
// ============================================

// 1. Регистрируем обработчики для авторизованных и неавторизованных пользователей
add_action('wp_ajax_submit_service_order', 'handle_service_order_form');
add_action('wp_ajax_nopriv_submit_service_order', 'handle_service_order_form');

function handle_service_order_form() {
    // 2. Проверка nonce (защита от CSRF-атак)
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'service_order_nonce')) {
        wp_send_json_error([
            'message' => 'Ошибка безопасности. Обновите страницу и попробуйте снова.'
        ]);
    }

    // 3. Honeypot-защита от ботов (скрытое поле должно быть пустым)
    if (!empty($_POST['website_url'])) {
        wp_send_json_error([
            'message' => 'Обнаружена подозрительная активность.'
        ]);
    }

    // 4. Получаем и очищаем данные
    $name = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $contact = isset($_POST['contact']) ? sanitize_text_field($_POST['contact']) : '';
    $service = isset($_POST['service']) ? sanitize_text_field($_POST['service']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';

    // 5. Валидация обязательных полей
    if (empty($name) || empty($contact)) {
        wp_send_json_error([
            'message' => 'Пожалуйста, заполните все обязательные поля.'
        ]);
    }

    // 6. Валидация формата контакта (телефон или Telegram)
    if (!preg_match('/^[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,4}[-\s\.]?[0-9]{1,9}$/', $contact) 
        && !preg_match('/^@?[a-zA-Z0-9_]{5,32}$/', $contact)) {
        wp_send_json_error([
            'message' => 'Пожалуйста, укажите корректный телефон или Telegram.'
        ]);
    }

    // 7. Формируем письмо
    $to = get_option('admin_email'); // Или укажи свой email: 'your@email.com'
    $subject = 'Новая заявка на услугу: ' . $service;
    
    $body = "Получена новая заявка с сайта:\n\n";
    $body .= "Имя: $name\n";
    $body .= "Контакт: $contact\n";
    $body .= "Услуга: $service\n";
    if (!empty($message)) {
        $body .= "Комментарий: $message\n";
    }
    $body .= "\n---\n";
    $body .= "Дата: " . current_time('mysql') . "\n";
    $body .= "IP: " . $_SERVER['REMOTE_ADDR'];

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <noreply@' . $_SERVER['HTTP_HOST'] . '>'
    );

    // 8. Отправляем письмо
    $mail_sent = wp_mail($to, $subject, $body, $headers);

    if ($mail_sent) {
        wp_send_json_success([
            'message' => 'Спасибо! Ваша заявка отправлена. Мы свяжемся с вами в ближайшее время.'
        ]);
    } else {
        wp_send_json_error([
            'message' => 'Произошла ошибка при отправке. Пожалуйста, попробуйте позже или свяжитесь с нами напрямую.'
        ]);
    }
}

// 9. Локализация JS (передаём ajaxurl и nonce в JavaScript)
add_action('wp_enqueue_scripts', 'localize_service_form_script');
function localize_service_form_script() {
    wp_localize_script('project-m-script', 'serviceFormAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('service_order_nonce')
    ));
}

// ============================================
// ОБРАБОТКА БОЛЬШОЙ ФОРМЫ ОБРАТНОЙ СВЯЗИ (AJAX)
// ============================================
add_action('wp_ajax_submit_contact_form', 'handle_contact_form');
add_action('wp_ajax_nopriv_submit_contact_form', 'handle_contact_form');

function handle_contact_form() {
    // 1. Проверка nonce (используем тот же, что и для модалки)
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'service_order_nonce')) {
        wp_send_json_error(['message' => 'Ошибка безопасности. Обновите страницу.']);
    }

    // 2. Honeypot-защита
    if (!empty($_POST['website_url'])) {
        wp_send_json_error(['message' => 'Обнаружена подозрительная активность.']);
    }

    // 3. Получаем и очищаем данные (используем ?? '' для защиты от undefined)
    $name = sanitize_text_field($_POST['name'] ?? '');
    $contact = sanitize_text_field($_POST['contact'] ?? '');
    $service = sanitize_text_field($_POST['service'] ?? 'Не указана');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    // 4. Валидация (для большой формы проверяем все 4 поля)
    if (empty($name) || empty($contact) || empty($message)) {
        wp_send_json_error(['message' => 'Пожалуйста, заполните все обязательные поля.']);
    }

    // 5. Формируем письмо
    $to = get_option('admin_email'); 
    $subject = 'Новая заявка с формы обратной связи: ' . $service;
    
    $body = "Получена новая развернутая заявка с сайта:\n\n";
    $body .= "Имя: $name\n";
    $body .= "Контакт: $contact\n";
    $body .= "Интересующая услуга: $service\n";
    $body .= "Сообщение: $message\n\n";
    $body .= "---\n";
    $body .= "Дата: " . current_time('mysql') . "\n";
    $body .= "IP: " . $_SERVER['REMOTE_ADDR'];

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <noreply@' . $_SERVER['HTTP_HOST'] . '>'
    );

    // 6. Отправляем письмо
    if (wp_mail($to, $subject, $body, $headers)) {
        wp_send_json_success([
            'message' => 'Спасибо! Ваша заявка отправлена. Мы свяжемся с вами в течение часа.'
        ]);
    } else {
        wp_send_json_error([
            'message' => 'Произошла ошибка при отправке. Пожалуйста, попробуйте позже.'
        ]);
    }
}