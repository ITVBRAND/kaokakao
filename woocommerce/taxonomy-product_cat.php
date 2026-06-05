<?php
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$shop_page_url = wc_get_page_permalink( 'shop' );
$current_term  = get_queried_object();

$product_categories = get_terms(
    array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => 0,
        'orderby'    => 'menu_order',
        'order'      => 'ASC',
    )
);
?>

<main class="container">
    <div class="catalog-wrap">

        <div class="catalog-header">
            <h1 class="catalog-title heading-h1 black">
                <?php woocommerce_page_title(); ?>
            </h1>
            <a href="<?php echo get_field('catalog_file', 'options'); ?>" target="_blank" class="btn button terkot-button download-button">
                Скачать каталог pdf
            </a>
        </div>

        <?php
        get_template_part(
            'template-parts/search',
            'form',
            array(
                'placeholder'       => 'Поиск по каталогу',
                'context'           => 'product',
                'wrap_class'        => 'catalog-search',
                'input_id'          => 'catalog-search-input',
                'autocomplete_id'   => 'catalogSearchAutocomplete',
            )
        );
        ?>

        <div class="catalog-categories">

            <?php
                $shop_page_url = wc_get_page_permalink( 'shop' );
                $current_term  = is_tax( 'product_cat' ) ? get_queried_object() : null;

                $product_categories = get_terms(
                    array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => true,
                        'parent'     => 0,
                        'orderby'    => 'menu_order',
                        'order'      => 'ASC',
                    )
                );
            ?>

            <a href="<?php echo esc_url( $shop_page_url ); ?>" class="btn button border-button <?php echo $current_term ? '' : 'active'; ?>">
                Все товары
            </a>
            <?php if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) : ?>
                <?php foreach ( $product_categories as $category ) : ?>
                    <a
                        href="<?php echo esc_url( get_term_link( $category ) ); ?>"
                        class="btn button border-button <?php echo ( $current_term && (int) $current_term->term_id === (int) $category->term_id ) ? 'active' : ''; ?>"
                    >
                        <?php echo esc_html( $category->name ); ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="catalog-product">
            <?php if ( have_posts() ) : ?>
                <div class="product-list">
                    <?php
                    while ( have_posts() ) :
                        the_post();

                        $product = wc_get_product( get_the_ID() );

                        if ( ! $product ) {
                            continue;
                        }

                        $image_id  = $product->get_image_id();
                        $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'fill' ) : wc_placeholder_img_src();

                        $product_terms = get_the_terms( get_the_ID(), 'product_cat' );
                        $category_name = ( ! empty( $product_terms ) && ! is_wp_error( $product_terms ) )
                            ? $product_terms[0]->name
                            : '';

                        if ( $product->is_type( 'variable' ) ) {
                            $min_price = (float) $product->get_variation_price( 'min', true );
                        } else {
                            $min_price = (float) $product->get_price();
                        }

                        $min_price_display = wc_get_price_to_display(
                            $product,
                            array( 'price' => $min_price )
                        );
                        ?>
                        <a href="<?php the_permalink(); ?>" class="product-item fade-up">
                            <div class="product-item__picture">
                                <img
                                    src="<?php echo esc_url( $image_url ); ?>"
                                    alt="<?php the_title_attribute(); ?>"
                                    class="product-item__image"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                            <div class="product-item__info">
                                <?php if ( $category_name ) : ?>
                                    <p class="product-item__category caption black">
                                        <?php echo esc_html( $category_name ); ?>
                                    </p>
                                <?php endif; ?>
                                <h3 class="product-item__title heading-h6 black">
                                    <?php the_title(); ?>
                                </h3>
                                <?php if ( $min_price > 0 ) : ?>
                                    <p class="product-item__price subtitle terkot">
                                        от <span><?php echo esc_html( wc_format_decimal( $min_price_display, wc_get_price_decimals() ) ); ?></span> ₽
                                    </p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
                <div class="catalog-pagination">
                    <?php
                    the_posts_pagination(
                        array(
                            'prev_text' => '&larr;',
                            'next_text' => '&rarr;',
                        )
                    );
                    ?>
                </div>
            <?php else : ?>
                <div class="product-list">
                    <?php wc_get_template( 'loop/no-products-found.php' ); ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <section class="section section-banner">
        <div class="catalog-header">
            <h1 class="catalog-title heading-h1 black">
                <?php woocommerce_page_title(); ?>
            </h1>
            <a href="<?php echo get_field('catalog_file', 'options'); ?>" target="_blank" class="btn button terkot-button download-button">
                Скачать каталог pdf
            </a>
        </div>
        <?php if( have_rows('group_banner', 'options') ): ?>
            <?php while( have_rows('group_banner', 'options') ): the_row(); ?>
                <picture class="catalog-picture">
                    <source srcset="<?php the_sub_field('catalog_banner_mob', 'options');?>" media="(max-width: 768px)">
                    <img src="<?php the_sub_field('catalog_banner', 'options');?>" alt="catalog" class="catalog-image">
                </picture>
            <?php endwhile; ?>
        <?php endif; ?>
    </section>
</main>

<?php
get_footer( 'shop' );
