<?php get_header(); ?>

<main class="site-main">
    <?php while (have_posts()): the_post();
        // ТВОИ имена полей
        $image = get_field('service_image');
        $short_desc = get_field('service_short_description');
        $full_desc = get_field('service_description');
        $price = get_field('цена');
        $title = get_the_title();
    ?>
    
    <article class="service-single">
        
        <!-- Шапка услуги -->
        <section class="service-single__header">
            <div class="container">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="back-link">
                    ← На главную
                </a>
                
                <div class="service-single__header-content">
                    <?php if ($image): ?>
                        <div class="service-single__image">
                            <?php echo wp_get_attachment_image(
                                $image['ID'], 
                                'large', 
                                false, 
                                array('loading' => 'lazy')
                            ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="service-single__header-text">
                        <h1 class="service-single__title h1"><?php echo esc_html($title); ?></h1>
                        
                        <?php if ($short_desc): ?>
                            <p class="service-single__subtitle text-base">
                                <?php echo esc_html($short_desc); ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if ($price): ?>
                            <div class="service-single__price">
                                <?php echo esc_html($price); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Полное описание (WYSIWYG) -->
        <?php if ($full_desc): ?>
            <section class="service-single__description">
                <div class="container">
                    <h2 class="h2">О услуге</h2>
                    <div class="service-single__content text-base">
                        <?php echo wpautop($full_desc); ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        
        <!-- CTA блок с кнопкой "Заказать" -->
        <section class="service-single__cta">
            <div class="container">
                <h2 class="h2">Готовы заказать?</h2>
                <p class="text-base">Свяжитесь с нами, чтобы обсудить ваш проект</p>
                <a href="#" class="btn btn--primary btn--large js-open-modal" data-service="<?php echo esc_attr($title); ?>">
                    Заказать услугу
                </a>
            </div>
        </section>
        
    </article>
    
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>