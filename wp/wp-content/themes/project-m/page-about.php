<?php
/**
 * Шаблон страницы "Обо мне"
 * 
 * @package Project_M
 * 
 * 
 */

get_header(); ?>

<main class="site-main">
  
  <?php
  // Получаем поля с текущей страницы
  $about_title = get_field('about_title');
  $about_text  = get_field('about_text_main_page');
  $about_photo = get_field('about_photo');
  $about_experience = get_field('about_experience');
  $about_education  = get_field('about_education');
  $about_skills     = get_field('about_skills');
  $resume_pdf       = get_field('about_resume_pdf');
  ?>
  
  <section class="about-full">
    <div class="container">
      <div class="about-full__wrapper">
        
        <!-- Фото -->
        <?php if ($about_photo): ?>
          <div class="about-full__photo">
            <?php echo wp_get_attachment_image(
              $about_photo['ID'],
              'large',
              false,
              array(
                'class'   => 'about-full__img',
                'loading' => 'lazy'
              )
            ); ?>
          </div>
        <?php endif; ?>
        
        <!-- Контент -->
        <div class="about-full__content">
          
          <!-- Заголовок -->
          <?php if ($about_title): ?>
            <h1 class="about-full__title h1">
              <?php echo esc_html($about_title); ?>
            </h1>
          <?php endif; ?>
          
          <!-- Основной текст -->
          <?php if ($about_text): ?>
            <div class="about-full__text text-base">
              <?php echo wpautop(esc_html($about_text)); ?>
            </div>
          <?php endif; ?>

          <button class="btn btn--primary js-open-modal" 
               data-modal="callback" 
               data-modal-type="general"
               data-modal-title="Обсудить проект"
               data-modal-subtitle="Оставьте заявку, и я свяжусь с вами">
                Обсудить проект
          </button>
          
          <!-- Опыт работы -->
          <?php if ($about_experience): ?>
            <div class="about-full__section">
              <h2 class="h3">Опыт работы</h2>
              <div class="about-full__text text-base">
                <?php echo wpautop(esc_html($about_experience)); ?>
              </div>
            </div>
          <?php endif; ?>
          
          <!-- Образование -->
          <?php if ($about_education): ?>
            <div class="about-full__section">
              <h2 class="h3">Образование</h2>
              <div class="about-full__text text-base">
                <?php echo wpautop(esc_html($about_education)); ?>
              </div>
            </div>
          <?php endif; ?>
          
          <!-- Навыки -->
          <?php if ($about_skills): ?>
            <div class="about-full__section">
              <h2 class="h3">Навыки и технологии</h2>
              <div class="about-full__text text-base">
                <?php echo wpautop(esc_html($about_skills)); ?>
              </div>
            </div>
          <?php endif; ?>
          
          <!-- Кнопка скачать резюме -->
          <?php if ($resume_pdf): ?>
            <a href="<?php echo esc_url($resume_pdf['url']); ?>" 
               class="btn btn--primary" 
               download>
              Скачать резюме (PDF)
            </a>
          <?php endif; ?>
          
        </div>
        
      </div>
    </div>
  </section>

  <!-- Проекты -->
<?php get_template_part('template-parts/portfolio'); ?>

<!-- FORM -->
 <?php get_template_part('template-parts/contact-form'); ?>

<!-- FAQ -->
<?php get_template_part('template-parts/faq'); ?>

<?php wp_reset_postdata();?>
</main>

<?php get_footer(); ?>