  <?php
// Данные со страницы "Обо мне"
$about_page = get_page_by_path('about/');
if ($about_page):
    $about_title = get_field('about_title', $about_page->ID);
    $about_text  = get_field('about_text_main_page', $about_page->ID);
    $about_photo = get_field('about_photo', $about_page->ID);
    $about_url   = get_permalink($about_page);
?>
    <?php if ($about_title || $about_text): ?>
    <section class="about">
        <div class="container about__container">
           <?php if ($about_photo): ?>
              <div class="about__photo">
               <?php echo wp_get_attachment_image(
               $about_photo['ID'],  // ← ДОБАВЬ ['ID']
               'medium', 
               false, 
               array('class' => 'about__img', 'loading' => 'lazy')
              ); ?>
               </div>
           <?php endif; ?>

            <div class="about__content">
                <?php if ($about_title): ?>
                    <h2 class="about__title h2"><?php echo esc_html($about_title); ?></h2>
                <?php endif; ?>

                <?php if ($about_text): ?>
                    <div class="about__text text-base">
                        <?php echo esc_html(wp_trim_words($about_text, 30, '...')); ?>
                    </div>
                <?php endif; ?>

                <a href="<?php echo esc_url($about_url); ?>" class="btn btn--primary about__btn">
                    Подробнее обо мне
                </a>
            </div>
        </div>
    </section>
    <?php wp_reset_postdata();?>
       <?php endif; // ← закрывает if ($about_title || $about_text) ?>

<?php endif; // ← закрывает if ($about_page) ?>