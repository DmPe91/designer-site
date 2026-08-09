<?php
// Получаем 6 последних проектов
$service_query = new WP_Query(array(
    'post_type'      => 'service',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
));
?>

<?php if ($service_query->have_posts()): ?>
<section class="services">
    <div class="container">
        <div class="services__header">
            <h2 class="services__title h2">Мои услуги</h2>
        </div>

        <div class="services__slider swiper">
            <!-- 1. Открываем wrapper ОДИН РАЗ перед циклом -->
            <div class="swiper-wrapper">
                
                <?php while ($service_query->have_posts()): $service_query->the_post(); 
                    $image = get_field('service_image');
                    $short_desc = get_field('service_short_description');
                    $title = get_the_title();
                    $price = get_field('цена');
                ?>
                
                <div class="swiper-slide">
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
                </div>

                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
                
            </div> <!-- 2. Закрываем wrapper ПОСЛЕ цикла! -->

            <!-- 3. Элементы управления (стрелки и точки) должны быть ЗДЕСЬ, внутри services__slider, но вне wrapper -->
            <div class="swiper-button-prev">
    <svg class="custom-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Вставь сюда path своего SVG для левой стрелки -->
        <path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</div>

<!-- Стрелка ВПРАВО -->
<div class="swiper-button-next">
    <svg class="custom-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Вставь сюда path своего SVG для правой стрелки -->
        <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</div>

        </div> <!-- Конец services__slider -->
    </div>
</section>
<?php wp_reset_postdata();?>
<?php endif; ?>