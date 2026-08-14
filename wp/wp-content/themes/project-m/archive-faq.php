<?php
/**
 * Шаблон архива FAQ (Часто задаваемые вопросы)
 * 
 * @package Project_M
 */
get_header(); ?>

<main class="site-main">
    <section class="faq-page">
        <div class="container">
            <h1 class="faq-page__title h1">Часто задаваемые вопросы</h1>
            
            <?php if (have_posts()): ?>
                <div class="faq__container">
                    <?php while (have_posts()): the_post(); 
                         $question = get_field('faq_question');
                         $answer = get_field('faq_answer'); // Твое имя поля
                    ?>
                    
                    <article class="faq-card">
                      <div class="faq-card__question text-26"> <?php echo wpautop(esc_html($question)); ?></div>
                      <div class="faq-card__answer text-base">  <?php echo wpautop(esc_html($answer)); ?> </div>
                    </article>
                    
                    <?php endwhile; ?>
                </div>
                
                <?php the_posts_pagination(); ?>
                
            <?php else: ?>
                <p>Вопросы пока не добавлены.</p>
            <?php endif; ?>
            
            <!-- Контактная форма -->
            <?php get_template_part('template-parts/contact-form'); ?>
            
        </div>
    </section>
</main>

<?php get_footer(); ?>