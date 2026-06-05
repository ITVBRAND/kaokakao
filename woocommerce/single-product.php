<?php get_header(); ?>

<div class="container">
    <div class="product-page__header">
        <div class="breadcrumbs link gray">
            <?php woocommerce_breadcrumb(); ?>
        </div>
    </div>
</div>
<div class="container">
    <main class="product">
        <div class="product__slider">
            <?php
            global $product;

            if ( ! ( $product instanceof WC_Product ) ) {
                $product = wc_get_product( get_the_ID() );
            }

            $attachment_ids = array();

            if ( $product instanceof WC_Product ) {
                $main_image_id = $product->get_image_id();

                if ( $main_image_id ) {
                    $attachment_ids[] = $main_image_id;
                }

                $gallery_ids = $product->get_gallery_image_ids();

                if ( ! empty( $gallery_ids ) ) {
                    $attachment_ids = array_merge( $attachment_ids, $gallery_ids );
                }
            }

            $has_multiple_images = count( $attachment_ids ) > 1;

            $slider_sale_badge = '';
            $slider_is_hit     = false;

            if ( $product instanceof WC_Product ) {
                $slider_is_hit = $product->is_featured();

                if ( $product->is_on_sale() ) {
                    $slider_regular = (float) $product->get_regular_price();
                    $slider_sale    = (float) $product->get_sale_price();

                    if ( $product->is_type( 'variable' ) ) {
                        $slider_regular = (float) $product->get_variation_regular_price( 'min', true );
                        $slider_sale    = (float) $product->get_variation_sale_price( 'min', true );
                    }

                    if ( $slider_regular > 0 && $slider_sale > 0 && $slider_sale < $slider_regular ) {
                        $slider_sale_badge = (string) round( ( ( $slider_regular - $slider_sale ) / $slider_regular ) * 100 ) . '%';
                    }
                }
            }
            ?>

            <div class="product__slider-gallery">
                <?php if ( $slider_sale_badge || $slider_is_hit ) : ?>
                    <div class="product__slider-badges">
                        <?php if ( $slider_sale_badge ) : ?>
                            <span class="product__slider-badge caption black"><?php echo esc_html( $slider_sale_badge ); ?></span>
                        <?php endif; ?>
                        <?php if ( $slider_is_hit ) : ?>
                            <span class="product__slider-badge caption black">Хит</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <div class="swiper mySwiper2">
                <div class="swiper-wrapper">
                    <?php if ( ! empty( $attachment_ids ) ) : ?>
                        <?php foreach ( $attachment_ids as $attachment_id ) : ?>
                            <?php
                            $full_src  = wp_get_attachment_image_url( $attachment_id, 'full' );
                            $image_src = wp_get_attachment_image_url( $attachment_id, 'large' );
                            $alt       = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
                            ?>
                            <div class="swiper-slide swiper-slide-big">
                                <a href="<?php echo esc_url( $full_src ); ?>" data-fancybox="product-gallery">
                                    <img src="<?php echo esc_url( $image_src ); ?>" alt="<?php echo esc_attr( $alt ); ?>" />
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="swiper-slide swiper-slide-big">
                            <img src="<?php echo esc_url( wc_placeholder_img_src() ); ?>" alt="<?php the_title_attribute(); ?>" />
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ( $has_multiple_images ) : ?>
                <div class="product__slider-nav">
                    <div class="swiper-button-prev product-button"></div>
                    <span class="product__slider-counter caption" aria-live="polite">01/<?php echo esc_html( str_pad( (string) count( $attachment_ids ), 2, '0', STR_PAD_LEFT ) ); ?></span>
                    <div class="swiper-button-next product-button"></div>
                </div>
            <?php endif; ?>
            </div>

            <?php if ( $has_multiple_images ) : ?>
                <div thumbsSlider="" class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <?php foreach ( $attachment_ids as $attachment_id ) : ?>
                            <?php
                            $thumb_src = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
                            $alt       = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
                            ?>
                            <div class="swiper-slide swiper-slide-min">
                                <img src="<?php echo esc_url( $thumb_src ); ?>" alt="<?php echo esc_attr( $alt ); ?>" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
        <div class="product__content">
            <?php
                global $product;

                if ( ! ( $product instanceof WC_Product ) ) {
                    $product = wc_get_product( get_the_ID() );
                }

                $display_product       = $product instanceof WC_Product ? $product : null;
                $default_attributes    = array();
                $available_variations  = array();
                $variations_pricing    = array();
                $base_description_html = '';
                if ( $product instanceof WC_Product ) {
                    $base_description = $product->get_description();
                    if ( ! empty( $base_description ) ) {
                        $base_description_html = str_replace( '&nbsp;', ' ', apply_filters( 'the_content', $base_description ) );
                    }
                }
                $display_description_html = $base_description_html;

                if ( $product instanceof WC_Product && $product->is_type( 'variable' ) ) {
                    $default_attributes   = $product->get_default_attributes();
                    $available_variations = $product->get_available_variations();

                    // Найти вариацию, совпадающую с дефолтными атрибутами
                    if ( ! empty( $available_variations ) ) {
                        foreach ( $available_variations as $variation_data ) {
                            $variation_product = wc_get_product( $variation_data['variation_id'] );

                            if ( ! $variation_product ) {
                                continue;
                            }

                            $matches_defaults = true;

                            foreach ( $default_attributes as $attr_key => $attr_value ) {
                                $lookup_key = 'attribute_' . $attr_key;

                                if ( isset( $variation_data['attributes'][ $lookup_key ] ) && $variation_data['attributes'][ $lookup_key ] !== $attr_value ) {
                                    $matches_defaults = false;
                                    break;
                                }
                            }

                            if ( $matches_defaults ) {
                                $display_product = $variation_product;
                                break;
                            }
                        }

                        // Если ничего не нашли по дефолтам — взять первую доступную вариацию
                        if ( ! ( $display_product instanceof WC_Product ) ) {
                            $first_variation = wc_get_product( $available_variations[0]['variation_id'] );

                            if ( $first_variation instanceof WC_Product ) {
                                $display_product = $first_variation;
                            }
                        }

                        // Подготовить данные по ценам вариаций для JS
                        foreach ( $available_variations as $variation_data ) {
                            $variation_product = wc_get_product( $variation_data['variation_id'] );

                            if ( ! $variation_product ) {
                                continue;
                            }

                            $v_is_on_sale    = $variation_product->is_on_sale();
                            $v_regular_price = (float) $variation_product->get_regular_price();

                            $v_description_html = '';
                            $v_description = $variation_product->get_description();
                            if ( ! empty( $v_description ) ) {
                                $v_description_html = str_replace( '&nbsp;', ' ', apply_filters( 'the_content', $v_description ) );
                            }

                            $variation_attrs = array();
                            foreach ( (array) $variation_data['attributes'] as $attr_key => $attr_value ) {
                                if ( is_string( $attr_value ) ? $attr_value === '' : empty( $attr_value ) ) {
                                    continue;
                                }

                                foreach ( $product->get_variation_attributes() as $attribute_name => $options ) {
                                    if ( wc_variation_attribute_name( $attribute_name ) !== $attr_key ) {
                                        continue;
                                    }

                                    $variation_attrs[ $attr_key ] = kaokakao_normalize_variation_attr_value(
                                        $attribute_name,
                                        $attr_value,
                                        $options
                                    );
                                    break;
                                }

                                if ( ! isset( $variation_attrs[ $attr_key ] ) ) {
                                    $variation_attrs[ $attr_key ] = $attr_value;
                                }
                            }

                            $variations_pricing[] = array(
                                'variation_id'     => (int) $variation_data['variation_id'],
                                'attributes'       => $variation_attrs,
                                'price_new'        => (float) $variation_product->get_price(),
                                'price_old'        => ( $v_is_on_sale && $v_regular_price > 0 ) ? $v_regular_price : 0,
                                'price_new_html'   => wc_price( $variation_product->get_price() ),
                                'price_old_html'   => ( $v_is_on_sale && $v_regular_price > 0 ) ? wc_price( $v_regular_price ) : '',
                                'description_html' => $v_description_html,
                            );
                        }
                    }
                }

                $sku           = $display_product instanceof WC_Product ? $display_product->get_sku() : '';
                $is_on_sale    = $display_product instanceof WC_Product ? $display_product->is_on_sale() : false;
                $regular_price = $display_product instanceof WC_Product ? (float) $display_product->get_regular_price() : 0;

                // Для variable-товаров оставляем базовое описание переменного товара при первом рендере.
                // Далее JS при смене атрибутов подменит контент на описание выбранной вариации.
                if ( ! ( $product instanceof WC_Product && $product->is_type( 'variable' ) ) && $display_product instanceof WC_Product ) {
                    $d_description = $display_product->get_description();
                    if ( ! empty( $d_description ) ) {
                        $display_description_html = str_replace( '&nbsp;', ' ', apply_filters( 'the_content', $d_description ) );
                    }
                }

                $product_category_name = '';
                $product_terms         = get_the_terms( get_the_ID(), 'product_cat' );

                if ( ! empty( $product_terms ) && ! is_wp_error( $product_terms ) ) {
                    $product_category_name = $product_terms[0]->name;
                }

                $is_variable_product = $product instanceof WC_Product && $product->is_type( 'variable' );
                $header_price          = 0;
                $header_price_product  = $product instanceof WC_Product ? $product : null;

                if ( $is_variable_product ) {
                    $header_price = (float) $product->get_variation_price( 'min', true );
                } elseif ( $display_product instanceof WC_Product ) {
                    $header_price         = (float) $display_product->get_price();
                    $header_price_product = $display_product;
                }

                $header_price_display = $header_price_product
                    ? wc_get_price_to_display( $header_price_product, array( 'price' => $header_price ) )
                    : 0;
            ?>

            <?php
            if ( ! empty( $variations_pricing ) ) {
                wp_add_inline_script(
                    'singleProduct-js',
                    'window.kaokakaoProductVariations=' . wp_json_encode(
                        array(
                            'pricing'          => $variations_pricing,
                            'description_base' => $base_description_html,
                            'is_variable'      => true,
                            'price_decimals'   => wc_get_price_decimals(),
                        )
                    ) . ';',
                    'before'
                );
            }
            ?>

            <div class="product__header">
                <h1 class="product__title heading-h3 black">
                    <?php the_title(); ?>
                </h1>
                <?php if ( $product_category_name ) : ?>
                    <p class="product__category caption black">
                        <?php echo esc_html( $product_category_name ); ?>
                    </p>
                <?php endif; ?>
                <?php if ( $sku ) : ?>
                    <p class="product__subtitle caption gray">
                        Модель: <?php echo esc_html( $sku ); ?>
                    </p>
                <?php endif; ?>
                <?php if ( $header_price > 0 ) : ?>
                    <div class="product__price" data-product-price-wrap>
                        <p class="product__price-new subtitle terkot" data-product-price="new">
                            <?php if ( $is_variable_product ) : ?><?php endif; ?><span data-product-price-value><?php echo esc_html( wc_format_decimal( $header_price_display, wc_get_price_decimals() ) ); ?></span> ₽
                        </p>
                        <p class="product__price-old body gray" data-product-price="old" <?php echo ( $is_on_sale && $regular_price > 0 ) ? '' : 'style="display:none;"'; ?>>
                            <?php echo ( $is_on_sale && $regular_price > 0 ) ? wc_price( $regular_price ) : ''; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ( function_exists( 'have_rows' ) && have_rows( 'repeater_add_characteristics' ) ) : ?>
                <div class="product__characteristics">
                    <div class="characteristics">
                        <h2 class="characteristics__title heading-h6 black">
                            Характеристики
                        </h2>
                        <div class="characteristics__table">
                            <?php while ( have_rows( 'repeater_add_characteristics' ) ) : the_row(); ?>
                                <?php
                                $char_name  = get_sub_field( 'characteristic_name' );
                                $char_value = get_sub_field( 'characteristic_result' );
                                if ( empty( $char_name ) && empty( $char_value ) ) {
                                    continue;
                                }
                                ?>
                                <div class="characteristics__table-row">
                                    <div class="characteristics__table-wrap">
                                        <p class="characteristics__table-title caption black">
                                            <?php echo esc_html( $char_name ); ?>
                                        </p>
                                    </div>
                                    <p class="characteristics__table-value caption black">
                                        <?php echo esc_html( $char_value ); ?>
                                    </p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="product__info">
                <?php if ( $product instanceof WC_Product && $product->is_type( 'variable' ) ) : ?>
                    <?php
                    $attributes = $product->get_variation_attributes();

                    if ( ! empty( $attributes ) ) :
                    ?>
                        <div class="product__info-mod">
                            <?php foreach ( $attributes as $attribute_name => $options ) : ?>
                                <?php
                                if ( empty( $options ) ) {
                                    continue;
                                }

                                $label             = wc_attribute_label( $attribute_name, $product );
                                $attribute_key     = sanitize_title( $attribute_name );
                                $default_value     = isset( $default_attributes[ $attribute_key ] ) ? $default_attributes[ $attribute_key ] : '';
                                $has_default_value = $default_value !== '';
                                ?>
                                <?php
                                $select_id   = wc_variation_attribute_name( $attribute_name );
                                $first_label = '';
                                $first_value = '';
                                ?>
                                <div class="product__attribute">
                                    <label class="product__attribute-label caption black" for="<?php echo esc_attr( $select_id ); ?>">
                                        <?php echo esc_html( $label ); ?>
                                    </label>
                                    <div class="product__attribute-dropdown" data-attribute-select="<?php echo esc_attr( $select_id ); ?>">
                                        <button type="button" class="product__attribute-trigger" aria-expanded="false" aria-haspopup="listbox">
                                            <span class="product__attribute-trigger-text body black">
                                                <?php
                                                $is_first_option = true;
                                                foreach ( $options as $option ) :
                                                    $option_label = $option;
                                                    if ( taxonomy_exists( $attribute_name ) ) {
                                                        $term = get_term_by( 'slug', $option, $attribute_name );
                                                        if ( $term && ! is_wp_error( $term ) ) {
                                                            $option_label = $term->name;
                                                        }
                                                    }
                                                    $is_selected = ( $has_default_value && $option === $default_value ) || ( ! $has_default_value && $is_first_option );
                                                    if ( $is_selected ) {
                                                        echo esc_html( $option_label );
                                                        $first_label = $option_label;
                                                        $first_value = $option;
                                                    }
                                                    if ( ! $has_default_value ) {
                                                        $is_first_option = false;
                                                    }
                                                endforeach;
                                                if ( empty( $first_label ) && ! empty( $options ) ) {
                                                    $opt = $options[0];
                                                    $first_value = $opt;
                                                    if ( taxonomy_exists( $attribute_name ) ) {
                                                        $term = get_term_by( 'slug', $opt, $attribute_name );
                                                        $first_label = ( $term && ! is_wp_error( $term ) ) ? $term->name : $opt;
                                                    } else {
                                                        $first_label = $opt;
                                                    }
                                                    echo esc_html( $first_label );
                                                }
                                                ?>
                                            </span>
                                            <span class="product__attribute-trigger-icon" aria-hidden="true"></span>
                                        </button>
                                        <ul class="product__attribute-list" role="listbox" hidden>
                                            <?php
                                            $is_first_option = true;
                                            foreach ( $options as $option ) :
                                                $option_label = $option;
                                                if ( taxonomy_exists( $attribute_name ) ) {
                                                    $term = get_term_by( 'slug', $option, $attribute_name );
                                                    if ( $term && ! is_wp_error( $term ) ) {
                                                        $option_label = $term->name;
                                                    }
                                                }
                                                $normalized_default = $has_default_value
                                                    ? kaokakao_normalize_variation_attr_value( $attribute_name, $default_value, $options )
                                                    : '';
                                                $is_selected        = ( $has_default_value && (string) $option === (string) $normalized_default )
                                                    || ( ! $has_default_value && $is_first_option );
                                                $option_variation_id = ! empty( $available_variations )
                                                    ? kaokakao_find_variation_id_for_option( $available_variations, $attribute_name, $option, $options )
                                                    : 0;
                                                ?>
                                                <li class="product__attribute-option<?php echo $is_selected ? ' product__attribute-option--selected' : ''; ?>"
                                                    role="option"
                                                    data-value="<?php echo esc_attr( $option ); ?>"
                                                    <?php if ( $option_variation_id ) : ?>
                                                        data-variation-id="<?php echo esc_attr( (string) $option_variation_id ); ?>"
                                                    <?php endif; ?>
                                                    <?php echo $is_selected ? ' aria-selected="true"' : ''; ?>
                                                >
                                                    <?php echo esc_html( $option_label ); ?>
                                                </li>
                                                <?php
                                                if ( ! $has_default_value ) {
                                                    $is_first_option = false;
                                                }
                                            endforeach;
                                            ?>
                                        </ul>
                                    </div>
                                    <select
                                        name="<?php echo esc_attr( wc_variation_attribute_name( $attribute_name ) ); ?>"
                                        id="<?php echo esc_attr( $select_id ); ?>"
                                        class="product__attribute-select product__attribute-select--hidden"
                                        aria-hidden="true"
                                        tabindex="-1"
                                    >
                                        <?php
                                        $is_first_option = true;
                                        foreach ( $options as $option ) :
                                            $selected = '';
                                            if ( $has_default_value ) {
                                                $selected = selected( $default_value, $option, false );
                                            } elseif ( $is_first_option ) {
                                                $selected         = 'selected';
                                                $is_first_option  = false;
                                            }
                                            $option_label = $option;
                                            if ( taxonomy_exists( $attribute_name ) ) {
                                                $term = get_term_by( 'slug', $option, $attribute_name );
                                                if ( $term && ! is_wp_error( $term ) ) {
                                                    $option_label = $term->name;
                                                }
                                            }
                                            ?>
                                            <option value="<?php echo esc_attr( $option ); ?>" <?php echo $selected; ?>>
                                                <?php echo esc_html( $option_label ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="product__actions">
                <button
                    type="button"
                    class="btn button terkot-button product__submit js-open-form js-modal-contact"
                    data-form-source="product"
                    data-form-title="Оставить заявку"
                    data-product-name="<?php echo esc_attr( get_the_title() ); ?>"
                >
                    Оставить заявку
                </button>
            </div>

            <?php if ( ! empty( $display_description_html ) || ( $product instanceof WC_Product && $product->is_type( 'variable' ) ) ) : ?>
                <div class="product__desc">
                    <h2 class="product__desc-title heading-h6 black">
                        Описание товара
                    </h2>
                    <div class="product__desc-content body gray">
                        <?php echo $display_description_html; // HTML из контента товара/вариации ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
$current_product_id = get_the_ID();
$product_categories = get_the_terms( $current_product_id, 'product_cat' );
$category_ids       = array();

if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) {
    $category_ids = wp_list_pluck( $product_categories, 'term_id' );
}

$popular_products = new WP_Query(
    array(
        'post_type'      => 'product',
        'posts_per_page' => 4,
        'post__not_in'   => array( $current_product_id ),
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'total_sales',
        'order'          => 'DESC',
        'tax_query'      => ! empty( $category_ids )
            ? array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'term_id',
                    'terms'    => $category_ids,
                ),
            )
            : array(),
    )
);

if ( $popular_products->have_posts() ) :
    ?>
    <section class="product-popular section">
        <div class="container">
            <h2 class="product-popular__title heading-h2 black">
                Популярные товары
            </h2>
            <div class="product-list product-popular__list">
                <?php
                while ( $popular_products->have_posts() ) :
                    $popular_products->the_post();

                    $popular_product = wc_get_product( get_the_ID() );

                    if ( ! $popular_product ) {
                        continue;
                    }

                    $image_id  = $popular_product->get_image_id();
                    $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'fill' ) : wc_placeholder_img_src();

                    $popular_terms = get_the_terms( get_the_ID(), 'product_cat' );
                    $category_name = ( ! empty( $popular_terms ) && ! is_wp_error( $popular_terms ) )
                        ? $popular_terms[0]->name
                        : '';

                    if ( $popular_product->is_type( 'variable' ) ) {
                        $min_price = (float) $popular_product->get_variation_price( 'min', true );
                    } else {
                        $min_price = (float) $popular_product->get_price();
                    }

                    $min_price_display = wc_get_price_to_display(
                        $popular_product,
                        array( 'price' => $min_price )
                    );

                    $sale_badge = '';
                    if ( $popular_product->is_on_sale() ) {
                        $regular_price_popular = (float) $popular_product->get_regular_price();
                        $sale_price_popular    = (float) $popular_product->get_sale_price();

                        if ( $popular_product->is_type( 'variable' ) ) {
                            $regular_price_popular = (float) $popular_product->get_variation_regular_price( 'min', true );
                            $sale_price_popular    = (float) $popular_product->get_variation_sale_price( 'min', true );
                        }

                        if ( $regular_price_popular > 0 && $sale_price_popular > 0 && $sale_price_popular < $regular_price_popular ) {
                            $sale_badge = (string) round( ( ( $regular_price_popular - $sale_price_popular ) / $regular_price_popular ) * 100 ) . '%';
                        }
                    }
                    ?>
                    <a href="<?php the_permalink(); ?>" class="product-item fade-up">
                        <div class="product-item__picture">
                            <?php if ( $sale_badge ) : ?>
                                <div class="product-item__tabs">
                                    <div class="product-item__tab black caption">
                                        <?php echo esc_html( $sale_badge ); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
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
        </div>
    </section>
    <?php
    wp_reset_postdata();
endif;
?>

<?php get_footer(); ?>