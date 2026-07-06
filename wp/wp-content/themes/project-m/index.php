<?php
/**
 * Главный шаблон (fallback)
 */
get_header(); ?>

<main class="site-main">
    <div class="container">
        <h1><?php bloginfo('name'); ?></h1>
        
        <?php if (have_posts()): ?>
            <?php while (have_posts()): the_post(); ?>
                <article>
                    <h2><?php the_title(); ?></h2>
                    <?php the_content(); ?>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>