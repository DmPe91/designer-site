<?php
/**
 * Шаблон архива услуг
 * 
 * @package Project_M
 */
get_header(); ?>

<main class="site-main">
    <div class="container">
        <h1 class="services-archive__title h1">Услуги</h1>
        
        <?php if (have_posts()): ?>
            <div class="services-grid">
                <?php while (have_posts()): the_post(); 
                    // ACF-поля
                    $image = get_field('service_image');
                    $short_desc = get_field('service_short_description');
                    $title = get_the_title();
                    $price = get_field('цена');
                ?>
                      <article class="service-card">
                        <?php if ($image): ?>
                            <div class="service-card__image">
                                <?php echo wp_get_attachment_image($image['ID'], 'medium', false, array('loading' => 'lazy')); ?>
                            </div>
                        <?php endif; ?>

                        <h3 class="service-card__title s1"><?php echo esc_html($title); ?></h3>

                        <?php if ($short_desc): ?>
                            <div class="service-card__desc text-sm">
                                <?php echo esc_html($short_desc); ?>
                            </div>
                        <?php endif; ?>
                        
                           <?php if ($price): ?>
                               <div class="service-card__price text-base">
                                от <?php echo esc_html($price); ?> ₽
                               </div>
                            <?php endif; ?>

                                       <div class="service-card__footer">
                    <!-- Кнопка 1: Заказать (основная, занимает всё доступное место) -->
                    
                    <!-- Кнопка 2: Подробнее (только иконка-стрелка) -->
                    <a href="<?php the_permalink(); ?>" class="btn btn--primary service-card__btn" aria-label="Подробнее об услуге <?php echo esc_attr($title); ?>">
                       Подробнее
                    </a>
                    <a href="#" class="btn btn--primary js-open-modal service-card__btn" 
                       data-modal="callback" 
                       data-modal-type="service"
                       data-service="<?php echo esc_attr($title); ?>">
                        Заказать услугу
                    </a>
                </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <?php the_posts_pagination(); ?>
            
        <?php else: ?>
            <p>Услуги пока не добавлены.</p>
        <?php endif; ?>
        
        <!-- Контактная форма -->
        <?php get_template_part('template-parts/contact-form'); ?>
        
    </div>
</main>

<?php get_footer(); ?>