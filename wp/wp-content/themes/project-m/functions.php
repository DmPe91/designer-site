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
    wp_enqueue_style('project-m-style', get_template_directory_uri() . '/dist/css/style.css', array(), '1.0.0');
    wp_enqueue_script('project-m-script', get_template_directory_uri() . '/dist/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'project_m_scripts');
// Подключаем main.js как модуль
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
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt'),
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
        'supports'    => array('title', 'editor'),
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
        'supports'            => array('title', 'editor'),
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

