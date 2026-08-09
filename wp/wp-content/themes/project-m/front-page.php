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
  
<!-- Об авторе -->
<?php get_template_part('template-parts/about'); ?>
<!-- Проекты -->
<?php get_template_part('template-parts/portfolio'); ?>
<!-- Услуги -->
<?php get_template_part('template-parts/services'); ?>

<!-- FAQ -->
<?php get_template_part('template-parts/steps'); ?>

<!-- FAQ -->
<?php get_template_part('template-parts/faq'); ?>

<!-- FORM -->
 <?php get_template_part('template-parts/contact-form'); ?>

<?php wp_reset_postdata();?>
</main>

<?php get_footer(); ?>