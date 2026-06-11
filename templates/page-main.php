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
                <?php if( have_rows('repeater_slider', 'options') ): ?>
                    <?php while( have_rows('repeater_slider', 'options') ): the_row(); ?>
                        <div class="swiper-slide hero-slide">
                            <img src="<?php the_sub_field('repeater_slider_img'); ?>" alt="hero" class="hero-image">
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="hero-pagination swiper-pagination"></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title heading-h1 black fade-up">
                <?php the_field('hero_title', 'options'); ?>
            </h1>
            <ul class="hero-list">
                <?php if( have_rows('repeater_ul', 'options') ): ?>
                    <?php while( have_rows('repeater_ul', 'options') ): the_row(); ?>
                        <li class="hero-item">
                            <p class="hero-item__text subtitle black fade-up">
                                <?php the_sub_field('repeater_li'); ?>
                            </p>
                        </li>
                    <?php endwhile; ?>
                <?php endif; ?>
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

    <?php
        $hit_products = function_exists( 'wc_get_products' )
            ? wc_get_products(
                array(
                    'featured' => true,
                    'status'   => 'publish',
                    'limit'    => -1,
                    'orderby'  => 'menu_order',
                    'order'    => 'ASC',
                )
            )
            : array();

        $shop_page_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';
    ?>
    <section class="product-section section">
        <h2 class="product-section__title heading-h2 black fade-up">
            Шокалад с логотипом
        </h2>
        <?php if ( ! empty( $hit_products ) ) : ?>
        <div class="product-list">
            <?php foreach ( $hit_products as $hit_product ) : ?>
                <?php
                if ( ! $hit_product instanceof WC_Product ) {
                    continue;
                }

                $product_id    = $hit_product->get_id();
                $image_id      = $hit_product->get_image_id();
                $image_url     = $image_id ? wp_get_attachment_image_url( $image_id, 'kaokakao-product-card' ) : wc_placeholder_img_src();
                $product_terms = get_the_terms( $product_id, 'product_cat' );
                $category_name = ( ! empty( $product_terms ) && ! is_wp_error( $product_terms ) )
                    ? $product_terms[0]->name
                    : '';

                if ( $hit_product->is_type( 'variable' ) ) {
                    $min_price = (float) $hit_product->get_variation_price( 'min', true );
                } else {
                    $min_price = (float) $hit_product->get_price();
                }

                $min_price_display = wc_get_price_to_display(
                    $hit_product,
                    array( 'price' => $min_price )
                );
                ?>
                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="product-item fade-up">
                    <div class="product-item__picture">
                        <?php kaokakao_render_product_item_badges( $hit_product ); ?>
                        <img
                            src="<?php echo esc_url( $image_url ); ?>"
                            alt="<?php echo esc_attr( $hit_product->get_name() ); ?>"
                            class="product-item__image"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div class="product-article">
                        <?php if ( $category_name ) : ?>
                            <p class="product-article__cat caption black">
                                <?php echo esc_html( $category_name ); ?>
                            </p>
                        <?php endif; ?>
                        <h3 class="product-title black heading-h6">
                            <?php echo esc_html( $hit_product->get_name() ); ?>
                        </h3>
                    </div>
                    <?php if ( $min_price > 0 ) : ?>
                    <div class="product-price">
                        <p class="product-price__primary subtitle terkot">
                            <?php esc_html_e( 'от', 'kaokakao' ); ?> <span><?php echo esc_html( wc_format_decimal( $min_price_display, wc_get_price_decimals() ) ); ?></span> ₽
                        </p>
                    </div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php if ( $shop_page_url ) : ?>
        <div class="product-wrap">
            <a href="<?php echo esc_url( $shop_page_url ); ?>" class="btn button terkot-button">
                <?php esc_html_e( 'Смотреть все товары', 'kaokakao' ); ?>
            </a>
        </div>
        <?php endif; ?>
    </section>

    <!-- <section class="section start_pack-section">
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
    </section> -->

    <?php 
// Получаем данные из ACF полей (опции)
$pack_items = false;
if (function_exists('get_field')) {
    $pack_items = get_field('repeater_pack', 'option');
}

// Безопасная проверка
if (!empty($pack_items) && is_array($pack_items) && count($pack_items) > 0):
    
    // Безопасная проверка первого элемента
    $first_item = !empty($pack_items[0]) ? $pack_items[0] : null;
    if (!empty($first_item) && !empty($first_item['pack_img'])):
?>
<section class="section start_pack-section">
    <h2 class="product-section__title heading-h2 black fade-up">
        Собери свой стартовый набор
    </h2>
    
    <div class="start_pack-gallery fade-up">
        <!-- Слайды -->
        <?php foreach ($pack_items as $item): ?>
            <?php if (!empty($item['pack_img'])): ?>
                <div class="start_pack-gallery__item">
                    <?php 
                    $img_url = is_array($item['pack_img']) ? $item['pack_img']['url'] : $item['pack_img'];
                    $img_title = !empty($item['pack_title']) ? $item['pack_title'] : '';
                    ?>
                    <img src="<?php echo esc_url($img_url); ?>" 
                         alt="<?php echo esc_attr($img_title); ?>" 
                         class="start_pack-gallery__item-image">
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        
        <!-- Кнопки контроллера -->
        <?php 
        $has_buttons = false;
        foreach ($pack_items as $item) {
            if (!empty($item['pack_title'])) {
                $has_buttons = true;
                break;
            }
        }
        if ($has_buttons):
        ?>
        <div class="start_pack-controller">
            <?php foreach ($pack_items as $index => $item): ?>
                <?php if (!empty($item['pack_title'])): ?>
                    <button class="start_pack-controller__btn btn button green-button" 
                            data-slide="<?php echo $index; ?>">
                        <?php echo esc_html($item['pack_title']); ?>
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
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
<?php 
    endif;
endif; 
?>

    <!-- <section class="section offer-section">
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
    </section> -->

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
                <a href="/about" class="btn button terkot-button about-btn">Подробнее</a>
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
                    <a href="/deadline" class="btn button terkot-button offer-item__btn">Подробнее</a>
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
                    <a href="/deadline/payment/" class="btn button terkot-button offer-item__btn">Подробнее</a>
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
                    <a href="/deadline/delivery/" class="btn button terkot-button offer-item__btn">Подробнее</a>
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

                    $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'kaokakao-blog-card');
                    if (!$thumbnail_url) {
                        $thumbnail_url = $blog_default_image;
                    }

                    $excerpt = get_the_excerpt();
                    if (empty($excerpt)) {
                        $excerpt = get_the_content();
                    }
                    $excerpt = wp_strip_all_tags($excerpt);
                    if (mb_strlen($excerpt) > 40) {
                        $excerpt = mb_substr($excerpt, 0, 40) . '...';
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