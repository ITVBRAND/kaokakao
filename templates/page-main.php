<?php
/**
 * Template Name: "Шаблон Главная"
 * Description: Шаблон для пользовательской страницы
 */
?>
<?php get_header(); ?>

<main class="container">
    
    <div class="hero">
        <div class="swiper hero-swiper">
            <div class="swiper-wrapper hero-swiper-wrapper">
                <div class="swiper-slide hero-slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-1.png" alt="hero" class="hero-image">
                </div>
                <div class="swiper-slide hero-slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-2.png" alt="hero" class="hero-image">
                </div>
                <div class="swiper-slide hero-slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-1.png" alt="hero" class="hero-image">
                </div>
            </div>
            <div class="hero-pagination swiper-pagination"></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title heading-h1 black fade-up">
                ПРОИЗВОДИМ БРЕНДИРОВАННЫЙ ШОКОЛАД<br>С 2015 года
            </h1>
            <ul class="hero-list">
                <li class="hero-item">
                    <p class="hero-item__text subtitle black fade-up">
                        Реализовали более 3500 проектов
                    </p>
                </li>
                <li class="hero-item">
                    <p class="hero-item__text subtitle black fade-up">
                        Забрендировали 120 тонн шоколада
                    </p>
                </li>
                <li class="hero-item">
                    <p class="hero-item__text subtitle black fade-up">
                        Каждый 7-й житель РФ пробовал наш шоколад
                    </p>
                </li>
            </ul>
            <button
                type="button"
                class="hero-btn btn button terkot-button js-open-form"
                data-form-source="hero"
                data-form-title="Оставить заявку"
            >
                Оставить заявку
            </button>
        </div>
    </div>

    <section class="product-section section">
        <h2 class="product-section__title heading-h2 black fade-up">
            Шокалад с логотипом
        </h2>
        <div class="product-list">
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                        <div class="product-item__tab black caption">
                            50%
                        </div>
                        <div class="product-item__tab black caption">
                            Хит
                        </div>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                        <div class="product-item__tab black caption">
                            50%
                        </div>
                        <div class="product-item__tab black caption">
                            Хит
                        </div>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                        <div class="product-item__tab black caption">
                            Хит
                        </div>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                        <div class="product-item__tab black caption">
                            50%
                        </div>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                        <div class="product-item__tab black caption">
                            50%
                        </div>
                        <div class="product-item__tab black caption">
                            Хит
                        </div>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
            <a href="#" class="product-item fade-up">
                <div class="product-item__picture">
                    <div class="product-item__tabs">
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product_example.jpg" alt="product" class="product-item__image">
                </div>
                <div class="product-article">
                    <p class="product-article__cat caption black">
                        Категория шоколада
                    </p>
                    <h3 class="product-title black heading-h6">
                        Шоколад 5гр.
                    </h3>
                </div>
                <div class="product-price">
                    <p class="product-price__primary subtitle terkot">
                        от <span>5.5</span> ₽
                    </p>
                </div>
            </a>
        </div>
        <div class="product-wrap">
            <a href="#" class="btn button terkot-button">Смотреть все товары</a>
        </div>
    </section>

    <section class="section start_pack-section">
        <h2 class="product-section__title heading-h2 black fade-up">
            Собери свой стартовый набор
        </h2>
        <div class="start_pack-gallery fade-up">
            <div class="start_pack-gallery__item">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/starter_pack_example_1.jpg" alt="product" class="start_pack-gallery__item-image">
            </div>
            <div class="start_pack-gallery__item">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/starter_pack_example_2.jpg" alt="product" class="start_pack-gallery__item-image">
            </div>
            <div class="start_pack-gallery__item">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/starter_pack_example_1.jpg" alt="product" class="start_pack-gallery__item-image">
            </div>
            <div class="start_pack-gallery__item">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/starter_pack_example_2.jpg" alt="product" class="start_pack-gallery__item-image">
            </div>
            <div class="start_pack-controller">
                <button class="start_pack-controller__btn btn button green-button">
                    s
                </button>
                <button class="start_pack-controller__btn btn button green-button">
                    m
                </button>
                <button class="start_pack-controller__btn btn button green-button">
                    l
                </button>
                <button class="start_pack-controller__btn btn button green-button">
                    xl
                </button>
            </div>
            <div class="start_pack-wrap">
                <button
                    type="button"
                    class="btn button terkot-button js-open-form"
                    data-form-source="starter-pack"
                    data-form-title="Оформить заказ"
                >
                    Оформить заказ
                </button>
            </div>
        </div>
    </section>

    <section class="section offer-section">
        <h2 class="offer-section__title heading-h2 black fade-up">
            Специальные предложения
        </h2>
        <div class="offer-list">
            <div class="offer-item fade-up">
                <div class="offer-item__picture">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/special_one.jpg" alt="offer" class="offer-item__image">
                </div>
                <div class="offer-item__content">
                    <h3 class="offer-item__title heading-h6 black">
                        Акция
                    </h3>
                    <p class="offer-item__text body black">
                        Получите в подарок до 100 брендированных шоколадок при заказе от 2000 рублей
                    </p>
                    <a href="#" class="btn button terkot-button offer-item__btn">Подробнее</a>
                </div>
            </div>
            <div class="offer-item fade-up">
                <div class="offer-item__picture">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/special_two.jpg" alt="offer" class="offer-item__image">
                </div>
                <div class="offer-item__content">
                    <h3 class="offer-item__title heading-h6 black">
                        Акция
                    </h3>
                    <p class="offer-item__text body black">
                        Получите в подарок до 100 брендированных шоколадок при заказе от 2000 рублей
                    </p>
                    <a href="#" class="btn button terkot-button offer-item__btn">Подробнее</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section about-section">
        <div class="about-wrap">
            <picture class="about-picture">
                <source media="(max-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/assets/images/about_bg_mob.jpg">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_bg.png" alt="about" class="about-image">
            </picture>
            <article class="about-content">
                <h2 class="about-title heading-h2 black fade-up">
                    О компании
                </h2>
                <p class="about-text body black fade-up">
                    Шоколад c логотипом для вашей компании. Сделано по ГОСТу, сертификаты качества. Любой дизайн по Вашим пожеланиям. Шоколад без добавок и пальмового масла. Любые форматы шоколадных наборов
                </p>
                <a href="#" class="btn button terkot-button about-btn">Подробнее</a>
            </article>
        </div>
    </section>
    
    <section class="section clients-section">
        <article class="section-article">
            <h2 class="clients-section__title heading-h2 black fade-up">
                Наши клиенты
            </h2>
            <div class="clients-section__wrap">
                <p class="clients-section__text body black fade-up">
                    Выполняем более 120 заказов в месяц для заказчиков по всей стране.
                </p>
            </div>
        </article>
        <div class="map__picture fade-up">    
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/map.png" alt="карта продаж" class="map__img map__img--base">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/map_mask.png" alt="маска карты продаж" class="map__img map__img--overlay">
        </div>
        <div class="logo-carousel fade-up">
            <div class="logo-track" id="logo-track">
                <!-- Иконки будут вставлены через JS -->
            </div>
        </div>
    </section>
    
    <section class="section payment-section">
        <article class="section-article">
            <h2 class="clients-section__title heading-h2 black fade-up">
                Условия, оплата и доставка
            </h2>
            <div class="clients-section__wrap">
                <p class="clients-section__text body black fade-up">
                    Заказы до 2.000 шоколадок, можем произвести и отправить в течении 24 часов с момента согласования дизайн-макета.<br>
                    <br>Москва/Ростов/Воронеж/Краснодар - сегодня заказали - завтра получили.
                </p>
            </div>
        </article>
        <div class="payment-list">
            <div class="offer-item fade-up">
                <div class="offer-item__picture">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/payment_1.jpg" alt="offer" class="offer-item__image">
                </div>
                <div class="offer-item__content">
                    <h3 class="offer-item__title heading-h4 black">
                        Сроки
                    </h3>
                    <p class="offer-item__text body black">
                        Получите в подарок до 100 брендированных шоколадок при заказе от 2000 рублей
                    </p>
                    <a href="#" class="btn button terkot-button offer-item__btn">Подробнее</a>
                </div>
            </div>
            <div class="offer-item fade-up">
                <div class="offer-item__picture">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/payment_2.jpg" alt="offer" class="offer-item__image">
                </div>
                <div class="offer-item__content">
                    <h3 class="offer-item__title heading-h4 black">
                        Оплата
                    </h3>
                    <p class="offer-item__text body black">
                        Получите в подарок до 100 брендированных шоколадок при заказе от 2000 рублей
                    </p>
                    <a href="#" class="btn button terkot-button offer-item__btn">Подробнее</a>
                </div>
            </div>
            <div class="offer-item fade-up">
                <div class="offer-item__picture">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/payment_3.jpg" alt="offer" class="offer-item__image">
                </div>
                <div class="offer-item__content">
                    <h3 class="offer-item__title heading-h4 black">
                        Доставка
                    </h3>
                    <p class="offer-item__text body black">
                        Получите в подарок до 100 брендированных шоколадок при заказе от 2000 рублей
                    </p>
                    <a href="#" class="btn button terkot-button offer-item__btn">Подробнее</a>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section serf-section">
        <h2 class="serf-section__title heading-h2 black fade-up">
            Сертификация нашего качества
        </h2>
        <?php get_template_part('template-parts/slider-sertificate'); ?>
    </section>
    
    <?php get_template_part( 'template-parts/section-cta', null, array( 'layout' => 'inline' ) ); ?>
    
    <?php
    $blog_categories = get_terms(array(
        'taxonomy'   => 'blog_category',
        'hide_empty' => true,
    ));

    $blog_posts_query = new WP_Query(array(
        'post_type'      => 'blog',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    $blog_default_image = get_template_directory_uri() . '/assets/images/default_slider_img_pc.png';
    ?>
    <section class="section case-section">
        <div class="case-wrap">
            <h2 class="clients-section__title heading-h2 black fade-up">
                Блог
            </h2>
            <?php if (!empty($blog_categories) && !is_wp_error($blog_categories)) : ?>
            <div class="case-category">
                <button type="button" class="case-category__item btn button border-button active" data-filter="all">
                    Все
                </button>
                <?php foreach ($blog_categories as $blog_category) : ?>
                    <button type="button" class="case-category__item btn button border-button" data-filter="<?php echo esc_attr($blog_category->slug); ?>">
                        <?php echo esc_html($blog_category->name); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($blog_posts_query->have_posts()) : ?>
        <div class="case-swiper">
            <div class="swiper-wrapper">
                <?php
                while ($blog_posts_query->have_posts()) :
                    $blog_posts_query->the_post();

                    $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    if (!$thumbnail_url) {
                        $thumbnail_url = $blog_default_image;
                    }

                    $excerpt = get_the_excerpt();
                    if (empty($excerpt)) {
                        $excerpt = wp_trim_words(get_the_content(), 20, '...');
                    }

                    $post_categories = get_the_terms(get_the_ID(), 'blog_category');
                    $category_slugs  = array();

                    if ($post_categories && !is_wp_error($post_categories)) {
                        foreach ($post_categories as $post_category) {
                            $category_slugs[] = $post_category->slug;
                        }
                    }
                    ?>
                <a href="<?php the_permalink(); ?>"
                   class="case-slide swiper-slide offer-item fade-up"
                   data-categories="<?php echo esc_attr(implode(' ', $category_slugs)); ?>">
                    <div class="offer-item__picture case-item__picture">
                        <img src="<?php echo esc_url($thumbnail_url); ?>"
                             alt="<?php echo esc_attr(get_the_title()); ?>"
                             class="offer-item__image case-item__image">
                    </div>
                    <div class="offer-item__content">
                        <h3 class="offer-item__title heading-h4 black">
                            <?php the_title(); ?>
                        </h3>
                        <p class="offer-item__text body black">
                            <?php echo esc_html($excerpt); ?>
                        </p>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
            <div class="case-button-next"></div>
            <div class="case-button-prev"></div>
        </div>
        <?php else : ?>
        <p class="case-section__empty body black">Записи блога пока не опубликованы.</p>
        <?php endif; ?>
    </section>
    <?php wp_reset_postdata(); ?>

</main>

<?php get_footer(); ?>