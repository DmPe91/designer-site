<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="container">
        <!-- ЛОГОТИП -->
        <div class="site-header__logo">
            <?php if (has_custom_logo()): ?>
                <?php the_custom_logo(); ?>
            <?php else: ?>
                <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
            <?php endif; ?>
        </div>

        <!-- МЕНЮ -->
        <nav class="site-header__nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container'      => false,
                'menu_class'     => 'site-nav',
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

        <!-- КОНТАКТЫ -->
        <div class="site-header__contacts">
            <?php if ($phone = get_field_safe('phone')): ?>
                <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>" class="contact-link">
                    <?php echo esc_html($phone); ?>
                </a>
            <?php endif; ?>
            <?php if ($email = get_field_safe('email')): ?>
                <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-link">
                    <?php echo esc_html($email); ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- СОЦСЕТИ -->
        <div class="site-header__socials">
            <?php if ($tg = get_field_safe('telegram')): ?>
                <a href="<?php echo esc_url($tg); ?>" target="_blank" rel="noopener" class="social-icon social-icon--tg">TG</a>
            <?php endif; ?>
            <?php if ($wa = get_field_safe('whatsapp')): ?>
                <a href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener" class="social-icon social-icon--wa">WA</a>
            <?php endif; ?>
            <?php if ($vk = get_field_safe('vkontakte')): ?>
                <a href="<?php echo esc_url($vk); ?>" target="_blank" rel="noopener" class="social-icon social-icon--vk">VK</a>
            <?php endif; ?>
        </div>

        <!-- КНОПКА ФОС (заглушка) -->
        <button class="btn btn--callback" data-modal="callback">Заказать звонок</button>
    </div>
</header>

<main class="site-main"></main>