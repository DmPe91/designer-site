<?php
// Запрашиваем все этапы работы
$faq_query = new WP_Query(array(
    'post_type'      => 'faq',
    'posts_per_page' => -1, // Выводим все созданные этапы
    'post_status'    => 'publish',
    'orderby'        => 'menu_order', // Сортировка по порядку (можно менять плагином Post Types Order)
    'order'          => 'ASC',
));
?>

<?php if ($faq_query->have_posts()): ?>
<section class="faq">
    <div class="container">
        <div class="faq__header">
            <h2 class="faq__title h2">Часто задаваемые вопросы</h2>
        </div>

        <div class="faq__container">
            <?php 
            $step_counter = 1; // Инициализируем счетчик с 1
            
            while ($faq_query->have_posts()): $faq_query->the_post(); 
                $question = get_field('faq_question');
                $answer = get_field('faq_answer'); // Твое имя поля
            ?>
            
            <article class="faq-card">
                <div class="faq-card__question text-26"> <?php echo wpautop(esc_html($question)); ?></div>
                <div class="faq-card__answer text-base">  <?php echo wpautop(esc_html($answer)); ?> </div>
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