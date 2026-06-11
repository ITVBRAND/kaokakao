<?php
/**
 * Archive template for blog post type
 * Template for displaying archive of blog posts
 */
?>
<?php get_header(); ?>

<picture class="case-picture">
    <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/case_wallpaper_mob.jpg" media="(max-width: 768px)">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/case_wallpaper.jpg" alt="partners" class="case-image">
</picture>

<main class="container">
        
    <div class="case-header">
        <h1 class="case-header__title heading-h1 fade-up black">
            <?php
            if ( is_tax( 'blog_category' ) ) {
                echo esc_html( single_term_title( '', false ) );
            } elseif ( is_post_type_archive( 'blog' ) ) {
                post_type_archive_title();
            } else {
                esc_html_e( 'Блог', 'kaokakao' );
            }
            ?>
        </h1>

        <?php
            // Выводим список категорий
            $categories = get_terms(array(
                'taxonomy' => 'blog_category',
                'hide_empty' => true,
            ));

            if (!empty($categories) && !is_wp_error($categories)) :
        ?>
            <div class="case-category">
                <a href="<?php echo esc_url(get_post_type_archive_link('blog')); ?>" class="btn button border-button <?php echo !is_tax('blog_category') ? 'active' : ''; ?>">
                    Все
                </a>
                <?php foreach ($categories as $category) : ?>
                    <a href="<?php echo esc_url(get_term_link($category)); ?>" class="btn button border-button <?php echo (is_tax('blog_category', $category->term_id) ? 'active' : ''); ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <div class="case-list">
        <?php
            if (have_posts()) :
            while (have_posts()) : the_post();
                // Получаем миниатюру или используем дефолтную
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'kaokakao-blog-card');
                if (!$thumbnail_url) {
                    $thumbnail_url = get_template_directory_uri() . '/assets/images/default_slider_img_pc.png';
                }
                
                $excerpt = get_the_excerpt();
                if (empty($excerpt)) {
                    $excerpt = get_the_content();
                }
                $excerpt = wp_strip_all_tags($excerpt);
                if (mb_strlen($excerpt) > 60) {
                    $excerpt = mb_substr($excerpt, 0, 60) . '...';
                }
                
                // Получаем категории
                $post_categories = get_the_terms(get_the_ID(), 'blog_category');
                $category_name = '';
                if ($post_categories && !is_wp_error($post_categories)) {
                    $category_name = $post_categories[0]->name;
                }
                
                // Получаем дату
                $post_date = get_the_date('d.m.Y');
        ?>
        <a href="<?php the_permalink(); ?>" class="case-item">
            <div class="case-wallpaper">
                <img src="<?php echo esc_url($thumbnail_url); ?>" 
                    alt="<?php echo esc_attr(get_the_title()); ?>" 
                    class="case-img fade-up">
            </div>
            <article class="case-article">
                <h3 class="case-item__title heading-h4 black fade-up">
                    <?php the_title(); ?>
                </h3>
                <p class="case-item__subtitle subtitle black fade-up">
                    <?php echo esc_html($excerpt); ?>
                </p>
            </article>
        </a>

        <?php
            endwhile;
            
            // Пагинация
            ?>
            <div class="blog__pagination">
                <?php
                echo paginate_links(array(
                    'total' => $GLOBALS['wp_query']->max_num_pages,
                    'prev_text' => '← Предыдущая',
                    'next_text' => 'Следующая →',
                    'type' => 'list',
                ));
                ?>
            </div>
        <?php
        else :
            ?>
            <p class="blog__no-posts">Новости не найдены.</p>
        <?php endif; ?>

    </div>

    <div class="section review-section">
        <div class="review-header">
            <h2 class="review-title heading-h2 black fade-up">
                Отзывы наших клиентов
            </h2>
            <div class="sw-app review-app" data-app="26bcfbe489ebb4460319b43bcd10f6de"></div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
<script src="https://res.smartwidgets.ru/app.js" async></script>
