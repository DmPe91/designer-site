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
                  $description = get_field('project_description_front');
                  $marketplace = get_field('project_place');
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
                                <span class="portfolio-card__view text-sm">Смотреть проект</span>
                            </div>
                        </div>
                       <?php else: ?>
                           <div class="portfolio-card__image portfolio-card__image--placeholder">
                              <span>Нет изображения</span>
                           </div>
                       <?php endif; ?>
                    
                        <div class="portfolio-card__content">
                          <?php 
                            // 2. Превращаем в массив, если пришло одно значение (для безопасности)
                            if ($marketplace && !is_array($marketplace)) {
                                $marketplace = [$marketplace];
                            }
                            // 3. Выводим, если массив не пустой
                            if (!empty($marketplace)): 
                            ?>
                              <div class="portfolio-card__tags">
                              <!-- ВАЖНО: внутри цикла используем $mp, чтобы не сломать массив $marketplace -->
                                <?php foreach ($marketplace as $mp): ?>
                                  <span class="portfolio-card__tag portfolio-card__tag--<?php echo sanitize_title($mp); ?>" title="<?php echo esc_attr($mp); ?>">
                                    <?php 
                                      // Определяем иконку по значению
                                      switch (trim($mp)) {
                                         case 'WB':
                                           echo '<svg id="Icon/Market/Wildberries" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none"><path fill="url(#a)" d="M0 0h60v60H0z"/><path fill="#fff" d="M43.776 21.804a9.14 9.14 0 0 0-5.152 1.58v-9.1h-4.11v16.783c0 5.107 4.155 9.216 9.24 9.216 5.083 0 9.285-4.085 9.285-9.263s-4.11-9.216-9.263-9.216m-18.65 10.45-3.76-9.797h-2.878l-3.784 9.796-3.783-9.796H6.44l6.616 17.225h2.878l3.97-10.26 3.993 10.26h2.878l6.594-17.225H28.91zm18.63 3.922a5.117 5.117 0 0 1-5.132-5.131c0-2.903 2.206-5.107 5.154-5.107s5.154 2.298 5.154 5.107c0 2.808-2.346 5.13-5.177 5.13"/><defs><linearGradient id="a" x1="56.5" x2="3.5" y1="2.5" y2="56.5" gradientUnits="userSpaceOnUse"><stop stop-color="#FA47D8"/><stop offset="1" stop-color="#7303FA"/></linearGradient></defs></svg>';
                                           break;
                                         case 'Ozon':
                                           echo '<svg id="Icon/Market/Ozon" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                 <g clip-path="url(#clip0_10_1648)">
                                                 <rect width="32" height="32" fill="#F91155"/>
                                                 <path d="M32 3.49023C31.2794 4.43524 30.6179 5.42469 30.0967 6.49121C29.7335 7.2384 29.4235 7.99225 29.0576 8.7373C28.0779 10.7448 26.956 12.6889 25.8584 14.626C25.0478 16.0552 24.1907 17.4282 23.1748 18.7012C22.2805 19.8211 21.3886 20.9435 20.4697 22.041C19.8511 22.7812 19.2298 23.5129 18.5547 24.1924C17.6 25.1566 16.5025 25.9314 15.3867 26.6738C14.2317 27.4452 13.0638 28.1977 11.8848 28.9316C10.5437 29.7691 9.39613 30.8761 8.27441 32H6.33594C8.19491 30.8344 10.0513 29.6531 11.8486 28.3916C12.9216 27.6397 14.0098 26.9288 14.958 26.0078C15.5651 25.4207 16.2126 24.8768 16.8955 24.3799C17.8864 23.6578 18.7627 22.8269 19.5664 21.8809C20.4581 20.8334 21.2691 19.6836 21.9912 18.498C22.567 17.5533 23.1179 16.5936 23.6436 15.6201C23.7993 15.3268 23.8987 14.9645 23.9707 14.6328C24.0133 14.4361 23.8899 14.3573 23.707 14.4229C23.5311 14.4836 23.3478 14.5425 23.1895 14.6465C22.4696 15.1408 21.838 15.7617 21.2578 16.4277C20.1379 17.7124 19.0493 19.0153 17.916 20.2861C16.7667 21.5752 15.5764 22.8563 14.4004 24.1182C13.8405 24.7191 13.2874 25.3395 12.6689 25.8652C10.8033 27.4524 8.80097 28.7652 6.5791 29.7471C5.21543 30.3497 3.88955 31.0773 2.56641 31.7812C2.43024 31.8539 2.29432 31.9271 2.1582 32H0V29.8516C0.0480663 29.8254 0.0965459 29.7999 0.144531 29.7734C3.0809 28.1438 5.96436 26.4203 8.79004 24.6055C10.0967 23.7655 11.3912 22.9233 12.6621 22.0225C14.1863 20.9478 15.5123 19.6434 16.8057 18.2861C18.3886 16.6243 19.941 14.9283 21.4834 13.2217C22.5357 12.0563 23.5634 10.8465 24.5879 9.65234C25.2748 8.85293 25.9611 8.06045 26.6182 7.23438C27.7173 5.8456 28.645 4.34177 29.6045 2.84473C30.1965 1.92153 30.8016 0.995213 31.4678 0.132812C31.5019 0.0886375 31.5354 0.0441134 31.5693 0H32V3.49023Z" fill="#005BFF"/>
                                                 <path d="M32 17.5664C31.295 18.2969 30.6768 19.105 30.0605 19.9229C28.8974 21.4647 27.7531 23.0522 26.5947 24.5967C26.2358 25.0751 25.8496 25.525 25.4795 25.9922C24.9126 26.7078 24.1522 27.1661 23.4072 27.6221C21.2664 28.9319 19.1324 30.2574 16.9697 31.5283C16.6944 31.6899 16.4268 31.8469 16.165 32H12.5645C12.9693 31.7618 13.3714 31.5234 13.7842 31.2881C14.6374 30.8028 15.5451 30.3832 16.3535 29.8281C17.9924 28.7012 19.6073 27.5203 21.1924 26.3145C22.6776 25.1812 24.1117 23.9782 25.5654 22.8018C26.0801 22.3863 26.518 21.9281 26.8594 21.334C27.6743 19.9116 28.3148 18.3894 28.877 16.8428C29.3265 15.6082 29.7284 14.3501 30.1641 13.1064C30.6696 11.6651 31.2945 10.2855 32 8.95215V17.5664Z" fill="#005BFF"/>
                                                 <path d="M23.0928 29.4844C23.1988 29.4594 23.3686 29.5501 23.4385 29.6406C23.4923 29.7099 23.4542 29.8752 23.4062 29.9766C23.3343 30.1365 23.2396 30.2814 23.1133 30.4014C22.7549 30.727 22.3843 31.0395 22.0029 31.3379C21.7192 31.5592 21.4346 31.7798 21.1504 32H18.9238C20.0585 31.2448 21.1916 30.4892 22.3389 29.751C22.5601 29.6088 22.8359 29.5387 23.0928 29.4844Z" fill="#005BFF"/>
                                                 <path d="M32 25.1934C31.5476 25.63 31.1024 26.0747 30.7451 26.6055C30.3697 27.1589 30.0359 27.7235 29.668 28.2812C29.1555 29.0555 28.5682 29.7394 27.8164 30.2812C27.4939 30.5163 27.2273 30.8705 26.9629 31.1846C26.7569 31.4288 26.5808 31.6837 26.5068 32H23.7607C23.9695 31.6867 24.1783 31.3732 24.3848 31.0605C25.1862 29.8398 25.9808 28.6143 26.7686 27.3848C27.0079 27.0078 27.1841 26.5858 27.4453 26.2285C28.0954 25.3437 28.8843 24.6082 29.6992 23.8994C30.5057 23.1986 31.2777 22.4692 32 21.6836V25.1934Z" fill="#005BFF"/>
                                                 <path d="M32 32H29.8291C29.9984 31.9174 30.1673 31.8312 30.334 31.7383C30.9259 31.4085 31.4702 30.985 32 30.5371V32Z" fill="#005BFF"/>
                                                 <path d="M26.6299 0C26.2819 0.661343 25.9133 1.31979 25.5088 1.97754C24.2716 3.98908 22.9943 5.95828 21.5225 7.78906C21.0079 8.43004 20.486 9.08731 19.8242 9.56836C18.788 10.3225 17.7533 11.0494 16.708 11.7881C15.227 12.8334 13.7322 13.87 12.3643 15.0801C11.8245 15.5563 11.3095 16.0618 10.8828 16.6602C10.5554 17.1188 10.2305 17.5858 9.84863 17.9922C8.29778 19.654 6.57753 21.1191 4.84375 22.5596C3.23671 23.8892 1.62108 25.209 0 26.5215V18.8184C1.97134 18.1392 3.93933 17.4955 5.91797 16.8203C6.59718 16.5879 7.29251 16.3355 7.87207 15.875C8.84807 15.1006 9.83743 14.3552 10.7793 13.5381C13.9622 10.7765 17.1303 7.97705 20.3047 5.20215C20.9862 4.60647 21.6227 3.9759 22.1533 3.21973C23.276 1.96072 24.1605 0.929687 24.9043 0H26.6299Z" fill="#005BFF"/>
                                                 <path d="M20.2441 0C19.9895 0.39722 19.6791 0.7893 19.2812 1.17383C18.2382 2.17484 17.1726 3.15215 16.085 4.10449C15.3756 4.73008 14.6444 5.30362 13.9062 5.88867C13.4566 6.24547 12.9661 6.55297 12.5352 6.93164C11.8357 7.55013 11.2009 8.24766 10.4785 8.83203C9.07649 9.96528 7.63387 11.0656 6.19824 12.1514C5.81851 12.4383 5.3937 12.6616 4.9873 12.9102C4.87853 12.9778 4.73873 13.0072 4.61719 13.0498L4.58594 12.9912C4.62206 12.8986 4.64009 12.7928 4.68945 12.7119C4.79292 12.5428 4.92661 12.3932 5.04395 12.2354C6.24761 10.6045 7.51851 9.02435 8.85449 7.5C9.70356 6.53147 10.5574 5.572 11.5078 4.71387C12.1355 4.14754 12.7995 3.64833 13.5557 3.27344C13.9301 3.08754 14.2799 2.85569 14.5967 2.58301C15.4171 1.87031 16.0081 0.976136 16.498 0H20.2441Z" fill="#005BFF"/>
                                                 <path d="M9.97559 0C9.6355 0.358074 9.30696 0.728364 9 1.12012C7.47798 3.05971 6.04666 5.07771 4.6377 7.10742C3.7481 8.38742 2.84025 9.65251 1.73145 10.7314C1.17222 11.2779 0.596882 11.8092 0 12.3105V8.21094C0.541411 7.5583 1.06651 6.89344 1.63281 6.26562C3.02361 4.72648 4.43088 3.20221 5.85449 1.69336C6.38243 1.13452 6.90095 0.569146 7.41406 0H9.97559Z" fill="#005BFF"/>
                                                 <path d="M3.40269 21.3931C2.19895 21.8891 0.855487 21.0881 0.668287 19.7606C0.541887 18.8571 1.03842 17.9654 1.86029 17.6273C3.06402 17.1302 4.40749 17.9313 4.59469 19.2593C4.71895 20.1622 4.22189 21.055 3.40269 21.3931ZM2.01389 15.7435C-0.311446 16.1211 -1.67731 18.5686 -0.82878 20.8395C-0.201046 22.5195 1.52855 23.5537 3.24909 23.2737C5.57442 22.8987 6.94082 20.4491 6.09175 18.1777C5.46402 16.4977 3.73442 15.4662 2.01389 15.7441M7.21175 14.4209C6.68749 14.5606 6.40535 15.1547 6.66242 15.6758C6.85015 16.0577 7.29709 16.2337 7.70349 16.1254L10.0587 15.4955L7.71042 21.3862C7.63362 21.5803 7.80749 21.7809 8.00855 21.727L13.7547 20.1873C14.1611 20.079 14.4587 19.7019 14.4299 19.2774C14.3915 18.6971 13.8496 18.3243 13.328 18.4646L10.4603 19.2326L12.8064 13.3462C12.8832 13.1521 12.7072 12.9489 12.5062 13.0027L7.21175 14.4209ZM30.16 8.23632C29.7899 8.42618 29.6182 8.86885 29.7264 9.27525L30.4918 12.127L24.9131 9.67899C24.8692 9.65958 24.8207 9.65311 24.7733 9.66035C24.7259 9.66758 24.6815 9.68822 24.6454 9.71983C24.6093 9.75143 24.583 9.79269 24.5696 9.83875C24.5562 9.8848 24.5562 9.93374 24.5696 9.97978L26.1478 15.8678C26.256 16.2742 26.6267 16.5723 27.0416 16.5499C27.1736 16.5437 27.3025 16.508 27.4187 16.4453C27.535 16.3826 27.6357 16.2945 27.7133 16.1876C27.7909 16.0807 27.8435 15.9578 27.8672 15.8278C27.8909 15.6979 27.8851 15.5642 27.8502 15.4369L27.08 12.5601L32.6592 15.0081C32.8534 15.0934 33.0592 14.9153 33.0027 14.7073L31.4198 8.79632C31.3861 8.66831 31.3241 8.54951 31.2384 8.44869C31.1526 8.34787 31.0453 8.26761 30.9244 8.21384C30.8034 8.16008 30.6719 8.13419 30.5396 8.13808C30.4073 8.14197 30.2776 8.17554 30.16 8.23632ZM18.1824 11.2913C15.3872 12.039 13.5648 14.2966 14.1115 16.3329C14.6576 18.3697 17.3648 19.4129 20.1579 18.6635C22.9504 17.9137 24.775 15.6582 24.2288 13.6214C23.6822 11.5851 20.9755 10.5419 18.1824 11.2913ZM18.6427 13.0118C20.5734 12.4945 22.2939 13.1451 22.5419 14.0731C22.7904 15.0011 21.6278 16.4257 19.6971 16.9425C17.7664 17.4593 16.0464 16.8091 15.7984 15.8811C15.5478 14.9515 16.7126 13.5291 18.6427 13.0118Z" fill="white"/>
                                                 </g>
                                                 <defs>
                                                 <clipPath id="clip0_10_1648">
                                                 <rect width="32" height="32" fill="white"/>
                                                 </clipPath>
                                                 </defs>
                                                 </svg>';
                                           break;
                                         case 'Яндекс.Маркет':
                                           echo '<svg id="Icon/Market/YandexMarket" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none"><path fill="#FF5226" d="M0 0h40v40H0z"/><path fill="#FD0" d="M16.903 2.707-5.41 37.52H4.819l12.89-20.067-.316-.142-3.573 14.36 7.565 1.333 7.776-9.773-.42-.21-2.628 11.102 16.484-3.142-3.362-5.538-5.942 1.36.702.806 2.766-11.593-6.445-4.31-8.44 10.614.42.21 3.467-13.906z"/></svg>';
                                           break;
                                         default:
                                           // Если значение не распознано, выводим просто текст
                                           echo esc_html($mp);
                                        }
                                    ?> 
                                  </span>
                                <?php endforeach; ?>
                              </div>
                            <?php endif; ?>
                            <h3 class="portfolio-card__title s1"><?php the_title(); ?></h3>
                            <?php if ($description): ?>
                               <p class="portfolio-card__desc--front text-base"><?php echo esc_html($description); ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
               </div>
              <?php endwhile; ?>
        </div>
    
    <!-- Элементы управления — ВНЕ swiper-wrapper, но ВНУТРИ .projects-slider -->
   <!-- Стрелка ВЛЕВО -->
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
</div>
        
        <!-- Кнопка "Смотреть все" (дублируем внизу для удобства) -->
        <div class="portfolio__footer">
            <a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>" class="btn btn--outline">
                Смотреть все проекты
            </a>
        </div>
        
    </div>
</section>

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
                    <a href="#" class="btn btn--primary service-card__btn js-open-modal" data-service="<?php echo esc_attr($title); ?>">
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
<?php endif; ?>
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
<?php endif; ?>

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
<?php endif; ?>

<?php wp_reset_postdata();?>
<?php endif; ?>
  <!-- Обо мне -->
  <!-- Услуги -->
  <!-- Портфолио -->
  <!-- Этапы работы -->
  <!-- FAQ -->
  <!-- CTA -->
</main>

<?php get_footer(); ?>