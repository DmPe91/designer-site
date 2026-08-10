<?php
/**
 * Шаблон страницы "Контакты"
 * 
 * @package Project_M
 */
get_header(); ?>

<main class="site-main">
    <section class="contacts-page">
        <div class="container">
            <h1 class="contacts-page__title h1"><?php the_title(); ?></h1>
    
                <!-- Форма обратной связи -->
            </div>
        </div>
        <div class="contacts-page__form">
                    <?php get_template_part('template-parts/contact-form'); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>