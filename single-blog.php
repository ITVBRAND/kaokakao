<?php
/**
 * Single template for blog post type
 * Template for displaying single blog post
 */
?>
<?php get_header(); ?>
<main class="blog-single-page">
    <div class="container">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-single' ); ?>>
                <?php
                // Получаем миниатюру
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                
                // Получаем категории
                $post_categories = get_the_terms(get_the_ID(), 'blog_category');
                
                // Получаем дату
                $post_date = get_the_date('d.m.Y');
                ?>
                
                <?php if ($thumbnail_url) : ?>
                <div class="blog-single__hero">
                    <img src="<?php echo esc_url($thumbnail_url); ?>" 
                         alt="<?php echo esc_attr(get_the_title()); ?>" 
                         class="blog-single__hero-img">
                </div>
                <?php endif; ?>
                
                <div class="blog-single__header">
                    <div class="blog-single__meta">
                        <?php if ($post_categories && !is_wp_error($post_categories)) : ?>
                            <div class="blog-single__categories">
                                <?php foreach ($post_categories as $category) : ?>
                                    <a href="<?php echo esc_url(get_term_link($category)); ?>" 
                                       class="blog-single__category">
                                        <?php echo esc_html($category->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <time class="blog-single__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                            <?php echo esc_html($post_date); ?>
                        </time>
                    </div>
                    <h1 class="blog-single__title"><?php the_title(); ?></h1>
                </div>
                
                <div class="blog-single__content">
                    <?php the_content(); ?>
                </div>
                
                <?php
                // Навигация между постами
                $prev_post = get_previous_post(true, '', 'blog_category');
                $next_post = get_next_post(true, '', 'blog_category');
                
                if ($prev_post || $next_post) :
                ?>
                <nav class="blog-single__navigation">
                    <?php if ($prev_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="blog-single__nav-link blog-single__nav-link--prev">
                            <span class="blog-single__nav-label">Предыдущая новость</span>
                            <span class="blog-single__nav-title"><?php echo esc_html(get_the_title($prev_post)); ?></span>
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($next_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="blog-single__nav-link blog-single__nav-link--next">
                            <span class="blog-single__nav-label">Следующая новость</span>
                            <span class="blog-single__nav-title"><?php echo esc_html(get_the_title($next_post)); ?></span>
                        </a>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>
        </article>
            <?php endwhile; ?>
        
        <div class="blog-single__back">
            <a href="<?php echo esc_url(get_post_type_archive_link('blog')); ?>" class="blog-single__back-link">
                Вернуться к списку новостей
            </a>
        </div>
    </div>
    <?php get_template_part('template-parts/block-contact'); ?>
</main>
<?php get_footer(); ?>

