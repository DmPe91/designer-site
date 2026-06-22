<?php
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
// 3. ACF: OPTIONS PAGE
// ============================================
function project_m_options_page() {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(array(
            'page_title' => 'Настройки сайта',
            'menu_title' => 'Настройки сайта',
            'menu_slug'  => 'site-settings',
            'capability' => 'edit_posts',
            'redirect'   => false,
        ));
    }
}
add_action('init', 'project_m_options_page', 20);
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
// 5. ФУНКЦИЯ-ПОМОЩНИК
// ============================================
function get_field_safe($name, $default = '') {
    $value = get_field($name, 'option');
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