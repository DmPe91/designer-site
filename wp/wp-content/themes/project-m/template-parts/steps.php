<?php
// Запрашиваем все этапы работы
$steps_query = new WP_Query(array(
    'post_type'      => 'step',
    'posts_per_page' => -1, // Выводим все созданные этапы
    'post_status'    => 'publish',
    'orderby'        => 'menu_order', // Сортировка по порядку (можно менять плагином Post Types Order)
    'order'          => 'ASC',
));
?>

<?php if ($steps_query->have_posts()): ?>
<section class="steps">
    <div class="container">
        <div class="steps__header">
            <h2 class="steps__title h2">Как я работаю</h2>
            <p class="steps__subtitle text-base">Прозрачный процесс от заявки до готового результата</p>
        </div>

        <div class="steps__grid">
            <?php 
            $step_counter = 1; // Инициализируем счетчик с 1
            
            while ($steps_query->have_posts()): $steps_query->the_post(); 
                $icon = get_field('step_icon');
                $desc = get_field('step_desc'); // Твое имя поля
                $title = get_the_title();       // Стандартный заголовок записи WordPress
            ?>
            
            <article class="step-card">
                   <!-- Автоматический номер этапа (01, 02, 03...) -->
                <div class="step-card__header">
                 
                    <?php if ($icon): ?>
                      <div class="step-card__icon">
                        <?php echo wp_get_attachment_image(
                            $icon['ID'], 
                            'full', 
                            false, 
                            array(
                                'loading' => 'lazy',
                                'class'   => 'step-icon-img'
                            )
                        ); ?>
                      </div>
                    <?php endif; ?>

                    <div class="step-card__number">
                      <?php echo str_pad($step_counter, 2, '0', STR_PAD_LEFT); ?>
                    </div>
                </div>
                <h3 class="step-card__title text-xl"><?php echo esc_html($title); ?></h3>
                
                <?php if ($desc): ?>
                    <div class="step-card__desc text-base">
                        <?php echo wpautop(esc_html($desc)); ?>
                    </div>
                <?php endif; ?>
            </article>

            <?php 
            $step_counter++; // Увеличиваем счетчик на 1 для следующего этапа
            endwhile; 
            
            wp_reset_postdata(); 
            ?>
        </div>
    </div>
</section>
<?php wp_reset_postdata();?>
<?php endif; ?>