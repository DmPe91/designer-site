<?php
/**
 * Шаблон главной страницы
 * 
 * @package Project_M
 */
get_header(); ?>

<main class="site-main">
  
  <?php
  // Запрашиваем все слайды, отсортированные по ID (или по мета-полю, если добавишь)
  $slides_query = new WP_Query(array(
      'post_type'      => 'slide',
      'posts_per_page' => -1,  // Все слайды
      'orderby'        => 'date',
      'order'          => 'ASC',
  ));
  ?>
  
  <!-- БАННЕР (СЛАЙДЕР) -->
  <section class="hero">
    
    <?php if ($slides_query->have_posts()): ?>
      
      <div class="hero__slider">
        
        <?php while ($slides_query->have_posts()): $slides_query->the_post(); ?>
          
          <?php
          // Получаем поля ACF
          $slide_fon = get_field('slide_fon');
          $slide_h1 = get_field('slide_h1');
          $slide_text = get_field('slide_text');
          $slide_btn_text = get_field('slide_btn_text');
          $slide_btn_url = get_field('slide_btn_url');
          
          // Извлекаем URL и alt из массива изображения
          $slide_fon_url = $slide_fon ? $slide_fon['url'] : '';
          $slide_fon_alt = $slide_fon ? $slide_fon['alt'] : '';
          ?>
          
          <!-- ОДИН СЛАЙД -->
          <div class="hero__slide">
            
            <!-- Фоновое изображение -->
            <?php if ($slide_fon_url): ?>
              <div 
                class="hero__background" 
                style="background-image: url('<?php echo esc_url($slide_fon_url); ?>');"
                role="img"
                aria-label="<?php echo esc_attr($slide_fon_alt); ?>">
                  <!-- Контент слайда -->
              </div>
            <?php endif; ?>
            
              <div class="container">
              <div class="hero__content">
                
                <!-- Заголовок H1 -->
                <?php if ($slide_h1): ?>
                  <h1 class="hero__title">
                    <?php echo esc_html($slide_h1); ?>
                  </h1>
                <?php endif; ?>
                
                <!-- Подзаголовок -->
                <?php if ($slide_text): ?>
                  <p class="hero__subtitle">
                    <?php echo esc_html($slide_text); ?>
                  </p>
                <?php endif; ?>
                
                <!-- Кнопка -->
                <?php if ($slide_btn_text && $slide_btn_url): ?>
                  <a 
                    href="<?php echo esc_url($slide_btn_url); ?>" 
                    class="btn btn--primary">
                    <?php echo esc_html($slide_btn_text); ?>
                  </a>
                <?php endif; ?>
                
              </div>
            </div>
            
          </div>
          <!-- /.hero__slide -->
          
        <?php endwhile; ?>
        <?php wp_reset_postdata(); // Обязательно сбрасываем! ?>
        
      </div>
      <!-- /.hero__slider -->
      
    <?php else: ?>
      
      <!-- Если слайдов нет — заглушка -->
      <div class="hero__empty">
        <div class="container">
          <p>Слайды не найдены. Добавьте их в админке: Слайды → Добавить слайд</p>
        </div>
      </div>
      
    <?php endif; ?>
    
  </section>
  <!-- /.hero -->
  
  <!-- СЮДА ПОТОМ ДОБАВИМ ОСТАЛЬНЫЕ БЛОКИ -->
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
    <?php endif; ?>
<?php endif; ?>

<?php
// Получаем 6 последних проектов
$projects_query = new WP_Query(array(
    'post_type'      => 'project',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
));
?>

<?php
// Получаем 6 последних проектов
$projects_query = new WP_Query(array(
    'post_type'      => 'project',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
));
?>

<?php if ($projects_query->have_posts()): ?>
<section class="portfolio">
    <div class="container">
        
        <!-- Заголовок блока -->
        <div class="portfolio__header">
            <h2 class="portfolio__title h2">Мои проекты</h2>
        </div>
        
        <!-- Сетка карточек -->
       <div class="projects-slider swiper">
    <div class="swiper-wrapper">
        <?php while ($projects_query->have_posts()): $projects_query->the_post(); 
            $cover = get_field('project_img');
            $client = get_field('project_client');
            $marketplace = get_field('project_marketplace');
        ?>
            <div class="swiper-slide">
                <a href="<?php the_permalink(); ?>" class="portfolio-card">
                    <?php if ($cover): ?>
                        <div class="portfolio-card__image">
                            <?php echo wp_get_attachment_image(
                                $cover['ID'], 
                                'medium_large', 
                                false, 
                                array(
                                    'loading' => 'lazy',
                                    'class'   => 'portfolio-card__img'
                                )
                            ); ?>
                            <div class="portfolio-card__overlay">
                                <span class="portfolio-card__view">Смотреть проект</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="portfolio-card__image portfolio-card__image--placeholder">
                            <span>Нет изображения</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="portfolio-card__content">
                        <?php if ($marketplace): ?>
                            <span class="portfolio-card__tag"><?php echo esc_html($marketplace); ?></span>
                        <?php endif; ?>
                        <h3 class="portfolio-card__title"><?php the_title(); ?></h3>
                        <?php if ($client): ?>
                            <p class="portfolio-card__client"><?php echo esc_html($client); ?></p>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
    
    <!-- Элементы управления — ВНЕ swiper-wrapper, но ВНУТРИ .projects-slider -->
    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"><---</div>
    <div class="swiper-button-next">-></div>
</div>
        
        <!-- Кнопка "Смотреть все" (дублируем внизу для удобства) -->
        <div class="portfolio__footer">
            <a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>" class="btn btn--outline">
                Смотреть все проекты
            </a>
        </div>
        
    </div>
</section>
<?php wp_reset_postdata(); // Обязательно! ?>
<?php endif; ?>;
<?php get_footer(); ?>
  <!-- Обо мне -->
  <!-- Услуги -->
  <!-- Портфолио -->
  <!-- Этапы работы -->
  <!-- FAQ -->
  <!-- CTA -->
  
</main>

<?php get_footer(); ?>