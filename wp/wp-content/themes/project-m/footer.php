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
                
                <button class="btn btn--primary js-open-modal" 
                   data-modal="callback" 
                   data-modal-type="general"
                   data-modal-title="Обсудить проект"
                   data-modal-subtitle="Оставьте заявку, и я свяжусь с вами">
                     Обсудить проект
                </button>
            </div>
            <nav class="site-footer__nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container'      => false,
                    'menu_class'     => 'site-nav',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>
             <div class="site-footer__services">
               <?php

                $footer_services = get_posts(array(
                   'post_type'      => 'service',
                   'posts_per_page' => -1,
                   'post_status'    => 'publish',
                   'orderby'        => 'menu_order',
                   'order'          => 'ASC',
                ));

                if (!empty($footer_services)): ?>
                  <ul class="site-footer__list">
                   <?php foreach ($footer_services as $post): 
                     setup_postdata($post); ?>
                    <li>
                      <a href="<?php the_permalink(); ?>">
                       <?php the_title(); ?>
                      </a>
                    </li>
                   <?php endforeach; ?>
                  </ul>
                 <?php wp_reset_postdata(); ?>
                  <?php endif; ?>

             </div>
            <div class="site-footer__contacts">
              <?php 
                 $phone = get_settings_field('phone');
                   if ($phone): ?>
                     <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>" class="tel">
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
        </div>
        <div class="site-footer__copyright">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>
            <div class="pk">
             <a href="/privacy-policy/">Политика конфедициальности</a>
             <a href="/consent/">Cогласие на обработку персональных данных</a>
            </div>
        </div>
    </div>
</footer>
<!-- Модальное окно заказа -->
<div class="modal-overlay" id="orderModal" aria-hidden="true">
    <div class="modal-container">
       
        
        <div class="modal-content">
            <button class="modal-close" aria-label="Закрыть окно">
               <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M18 6L6 18M6 6l12 12"/>
               </svg>
            </button>
            <h3 class="modal-title" id="modalTitle">Заказать услугу</h3>
            <p class="modal-subtitle" id="modalSubtitle">Вы выбрали: <strong id="modal-service-name">...</strong></p>
            
            <form id="serviceOrderForm" class="service-form js-ajax-form" action="#" novalidate>
                <!-- Honeypot (скрытое поле для защиты от ботов) -->

                <input type="hidden" name="action" value="submit_service_order">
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


                <!-- Чекбокс согласия -->
                <div class="form-group form-group--checkbox">
                    <label class="checkbox-label">
                        <input type="checkbox" name="agreement" required>
                        <span class="checkbox-text">
                            Я согласен(а) на 
                            <a href="/privacy-policy/" target="_blank">обработку персональных данных</a>
                            и принимаю условия 
                            <a href="/consent/" target="_blank">пользовательского соглашения</a>
                        </span>
                    </label>
                    <span class="form-error"></span>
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