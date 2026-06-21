<?php
// Подключаем стили и скрипты
function project_m_scripts() {
    wp_enqueue_style('project-m-style', get_template_directory_uri() . '/dist/css/style.css', array(), '1.0.0');
    wp_enqueue_script('project-m-script', get_template_directory_uri() . '/dist/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'project_m_scripts');