</main><!-- .site-main -->

<footer class="site-footer">
    <div class="container">
        <div class="footer__container">
            <div class="site-footer__logo">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>
            <nav class="site-footer__nav hidden-mobile">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container'      => false,
                    'menu_class'     => 'site-nav',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>
            <div class="site-footer__contacts">
              <?php 
                 $phone = get_settings_field('phone');
                   if ($phone): ?>
                     <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>">
                      <?php echo esc_html($phone); ?>
                    </a>
              <?php endif; ?>
              <div class="site-footer__socials">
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
                    <button class="btn btn--primary offcanvas__cta" data-modal="callback">Обсудить проект</button>
        </div>
        <div class="site-footer__copyright">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>
        </div>
    </div>
</footer>
<!-- Модальное окно заказа -->
<div class="modal-overlay" id="orderModal" aria-hidden="true">
    <div class="modal-container">
        <button class="modal-close" aria-label="Закрыть окно">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
        
        <div class="modal-content">
            <h3 class="modal-title">Заказать услугу</h3>
            <p class="modal-subtitle">Вы выбрали: <strong id="modal-service-name">...</strong></p>
            
            <form id="serviceOrderForm" class="service-form" novalidate>
                <!-- Honeypot (скрытое поле для защиты от ботов) -->
                <div style="position: absolute; left: -9999px;">
                    <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-group">
                    <input type="text" name="name" placeholder="Ваше имя *" required>
                    <span class="form-error"></span>
                </div>

                <div class="form-group">
                    <input type="text" name="contact" placeholder="Telegram или телефон *" required>
                    <span class="form-error"></span>
                </div>

                <div class="form-group">
                    <textarea name="message" placeholder="Комментарий (необязательно)" rows="3"></textarea>
                </div>

                <!-- Скрытое поле для названия услуги -->
                <input type="hidden" name="service" id="form-service-name">

                <button type="submit" class="btn btn--primary btn--full" id="submitBtn">
                    <span class="btn-text">Отправить заявку</span>
                    <span class="btn-loader" style="display: none;">Отправка...</span>
                </button>

                <div class="form-status" id="formStatus"></div>
            </form>
        </div>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>