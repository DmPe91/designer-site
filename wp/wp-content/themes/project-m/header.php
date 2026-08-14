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

            <button class="burger visible-mobile" aria-label="Открыть меню" aria-expanded="false">
                <span class="burger__line"></span>
                <span class="burger__line"></span>
                <span class="burger__line"></span>
            </button>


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

            <button class="mob-btn js-open-modal" 
               data-modal="callback" 
               data-modal-type="general"
               data-modal-title="Обсудить проект"
               data-modal-subtitle="Оставьте заявку, и я свяжусь с вами">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
            </button>

        </div>
    </div>

    <!-- OFFCANVAS (мобильное меню) -->
    <div class="offcanvas" id="offcanvas-menu" aria-hidden="true">
        <div class="offcanvas__header">
             <div class="site-header__logo">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>
            <button class="offcanvas__close" aria-label="Закрыть меню">&times;</button>
        </div>
        <button class="btn btn--primary js-open-modal" 
          data-modal="callback" 
          data-modal-type="general"
          data-modal-title="Обсудить проект"
          data-modal-subtitle="Оставьте заявку, и я свяжусь с вами">
          Обсудить проект
        </button>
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

            <?php 
              $phone2 = get_settings_field('phone_2');
              if ($phone2): ?>
              <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone2); ?>">
                <?php echo esc_html($phone2); ?>
              </a>
            <?php endif; ?>

             <?php 
              $mail = get_settings_field('email');
              if ($mail): ?>
                <a href="mailto:<?php echo esc_attr( $mail ); ?>">
                  <?php echo esc_html($mail); ?>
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
    </div>

    <!-- Оверлей (затемнение фона при открытом offcanvas) -->
    <div class="offcanvas-overlay"></div>

</header>

<main class="site-main">