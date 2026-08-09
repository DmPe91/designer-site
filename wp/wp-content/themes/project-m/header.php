<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">

    <!-- ВЕРХНЯЯ ПОЛОСКА (телефон + соцсети, скрыта на мобильных) -->
    <div class="site-header__top hidden-mobile">
        <div class="container">
          <?php 
           $phone = get_settings_field('phone');
           if ($phone): ?>
            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>">
             <?php echo esc_html($phone); ?>
            </a>
          <?php endif; ?>

            <div class="site-header__socials">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'social-menu',
                    'container'      => false,
                    'menu_class'     => 'social-menu',
                    'walker'         => new Project_M_Social_Walker(),
                    'fallback_cb'    => false,
                ));
                ?>
            </div>
        </div>
    </div>

    <!-- ОСНОВНОЙ ХЕДЕР -->
    <div class="site-header__main">
        <div class="container">
            <div class="site-header__logo">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>

            <!-- Десктопное меню -->
            <nav class="site-header__nav hidden-mobile">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container'      => false,
                    'menu_class'     => 'site-nav',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>

            <button class="btn btn--primary js-open-modal" 
               data-modal="callback" 
               data-modal-type="general"
               data-modal-title="Обсудить проект"
               data-modal-subtitle="Оставьте заявку, и я свяжусь с вами">
                Обсудить проект
            </button>

            <button class="burger visible-mobile" aria-label="Открыть меню" aria-expanded="false">
                <span class="burger__line"></span>
                <span class="burger__line"></span>
                <span class="burger__line"></span>
            </button>
        </div>
    </div>

    <!-- OFFCANVAS (мобильное меню) -->
    <div class="offcanvas" id="offcanvas-menu" aria-hidden="true">
        <div class="offcanvas__header">
            <button class="offcanvas__close" aria-label="Закрыть меню">&times;</button>
        </div>
        <nav class="offcanvas__nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container'      => false,
                'menu_class'     => 'offcanvas-menu',
                'fallback_cb'    => false,
            ));
            ?>
        </nav>
        <div class="offcanvas__contacts">
            <?php 
              $phone = get_settings_field('phone');
              if ($phone): ?>
              <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>">
               <?php echo esc_html($phone); ?>
              </a>
            <?php endif; ?>

            <div class="offcanvas__socials">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'social-menu',
                    'container'      => false,
                    'menu_class'     => 'offcanvas-socials',
                    'walker'         => new Project_M_Social_Walker(),
                    'fallback_cb'    => false,
                ));
                ?>
            </div>
        </div>
        <button class="btn btn--primary js-open-modal" 
          data-modal="callback" 
          data-modal-type="general"
          data-modal-title="Обсудить проект"
          data-modal-subtitle="Оставьте заявку, и я свяжусь с вами">
          Обсудить проект
        </button>
    </div>

    <!-- Оверлей (затемнение фона при открытом offcanvas) -->
    <div class="offcanvas-overlay"></div>

</header>

<main class="site-main">