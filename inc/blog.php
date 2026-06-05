<?php

/**
 * Регистрация типа поста "Блог"
 */
function blog_post_type() {
    $labels = array(
        'name'               => 'Новости',
        'singular_name'      => 'Новость',
        'menu_name'          => 'Блог',
        'name_admin_bar'     => 'Новость',
        'add_new'            => 'Добавить новую',
        'add_new_item'       => 'Добавить новую Новость',
        'new_item'           => 'Новая Новость',
        'edit_item'          => 'Редактировать Новость',
        'view_item'          => 'Просмотреть Новость',
        'all_items'          => 'Все Новости',
        'search_items'       => 'Искать Новости',
        'not_found'          => 'Новости не найдены',
        'not_found_in_trash' => 'В корзине новостей не найдено',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'blog', 'with_front' => false),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-edit',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
    );

    register_post_type('blog', $args);
}
add_action('init', 'blog_post_type');

/**
 * Регистрация таксономии "Категории блога"
 */
function blog_taxonomy() {
    $labels = array(
        'name'              => 'Категории Блога',
        'singular_name'     => 'Категория Блога',
        'search_items'      => 'Искать категории',
        'all_items'         => 'Все категории',
        'parent_item'       => 'Родительская категория',
        'parent_item_colon' => 'Родительская категория:',
        'edit_item'         => 'Редактировать категорию',
        'update_item'       => 'Обновить категорию',
        'add_new_item'      => 'Добавить новую категорию',
        'new_item_name'     => 'Название новой категории',
        'menu_name'         => 'Категории блога',
    );

    $args = array(
        'hierarchical'      => true, // true - как категории, false - как теги
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'blog-category', 'hierarchical' => true),
    );

    register_taxonomy('blog_category', array('blog'), $args);
}
add_action('init', 'blog_taxonomy', 0);

/**
 * Блочный редактор (Gutenberg) для типа записи blog.
 */
function blog_use_block_editor($use_block_editor, $post_type) {
    if ($post_type === 'blog') {
        return true;
    }
    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'blog_use_block_editor', 10, 2);

/**
 * Отключаем классический редактор для blog, если установлен плагин Classic Editor.
 *
 * @param array  $editors   Доступные редакторы.
 * @param string $post_type Тип записи.
 * @return array
 */
function blog_classic_editor_disabled($editors, $post_type) {
    if ($post_type === 'blog') {
        return array(
            'block'   => true,
            'classic' => false,
        );
    }
    return $editors;
}
add_filter('classic_editor_enabled_editors_for_post_type', 'blog_classic_editor_disabled', 10, 2);

/**
 * Правила перезаписи URL для блога
 */
function blog_rewrite_rules() {
    // Правило для пагинации архива (самое специфичное, должно быть первым)
    add_rewrite_rule(
        '^blog/page/([0-9]+)/?$',
        'index.php?post_type=blog&paged=$matches[1]',
        'top'
    );
    
    // Правило для архива блога (перед правилом для одиночной записи)
    add_rewrite_rule(
        '^blog/?$',
        'index.php?post_type=blog',
        'top'
    );
    
    // Правило для категории блога с пагинацией
    add_rewrite_rule(
        '^blog-category/([^/]+)/page/([0-9]+)/?$',
        'index.php?post_type=blog&blog_category=$matches[1]&paged=$matches[2]',
        'top'
    );
    
    // Правило для категории блога
    add_rewrite_rule(
        '^blog-category/([^/]+)/?$',
        'index.php?post_type=blog&blog_category=$matches[1]',
        'top'
    );
    
    // Правило для одиночной новости с категорией: /blog/category-name/post-name/
    add_rewrite_rule(
        '^blog/([^/]+)/([^/]+)/?$',
        'index.php?post_type=blog&name=$matches[2]',
        'top'
    );
    
    // Правило для одиночной новости без категории: /blog/post-name/
    add_rewrite_rule(
        '^blog/([^/]+)/?$',
        'index.php?post_type=blog&name=$matches[1]',
        'top'
    );
}
add_action('init', 'blog_rewrite_rules');

/**
 * Формируем ссылку одиночной новости как /blog/{category}/{post}/
 */
function blog_post_type_link($permalink, $post) {
    if ($post->post_type !== 'blog') {
        return $permalink;
    }

    $terms = wp_get_object_terms($post->ID, 'blog_category');
    if (is_wp_error($terms) || empty($terms)) {
        // Без категории оставляем базовый вариант /blog/{post}/
        return home_url(user_trailingslashit('blog/' . $post->post_name));
    }

    $term = $terms[0];
    $url = 'blog/' . $term->slug . '/' . $post->post_name;
    return home_url(user_trailingslashit($url));
}
add_filter('post_type_link', 'blog_post_type_link', 10, 2);

/**
 * Принудительно используем шаблон single-blog.php для типа записи blog
 */
function blog_single_template($template) {
    global $post;
    
    if (isset($post->post_type) && $post->post_type === 'blog') {
        $single_template = locate_template(array('single-blog.php', 'single.php'));
        if ($single_template) {
            return $single_template;
        }
    }
    
    return $template;
}
add_filter('single_template', 'blog_single_template');

/**
 * Принудительно используем шаблон archive-blog.php для архива типа записи blog
 */
function blog_archive_template($template) {
    if (is_post_type_archive('blog') || is_tax('blog_category')) {
        $archive_template = locate_template(array('archive-blog.php', 'archive.php'));
        if ($archive_template) {
            return $archive_template;
        }
    }
    
    return $template;
}
add_filter('archive_template', 'blog_archive_template');

/**
 * Добавляем query vars для правильной обработки запросов
 */
function blog_add_query_vars($vars) {
    $vars[] = 'blog_category';
    return $vars;
}
add_filter('query_vars', 'blog_add_query_vars');

/**
 * Исправляем обработку запросов для одиночных записей blog
 */
function blog_parse_request($wp) {
    // Если это запрос типа blog и есть параметр name
    if (isset($wp->query_vars['post_type']) && $wp->query_vars['post_type'] === 'blog' && isset($wp->query_vars['name'])) {
        $wp->query_vars['post_type'] = 'blog';
    }
    return $wp;
}
add_action('parse_request', 'blog_parse_request', 10, 1);

/**
 * Устанавливаем количество постов на странице архива блога (не более 12)
 */
function blog_posts_per_page($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('blog') || is_tax('blog_category')) {
            $query->set('posts_per_page', 12);
        }
    }
}
add_action('pre_get_posts', 'blog_posts_per_page');

/**
 * Транслитерация кириллицы в латиницу (русский → ISO 9)
 * Для автоматического формирования слагов постоянных ссылок.
 *
 * @param string $string Исходная строка.
 * @return string Строка латиницей.
 */
function blog_transliterate_to_latin($string) {
    if (empty($string) || !is_string($string)) {
        return $string;
    }

    $cyrillic = array(
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e',
        'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm',
        'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
        'ф' => 'f', 'х' => 'h', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'E',
        'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I', 'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M',
        'Н' => 'N', 'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U',
        'Ф' => 'F', 'Х' => 'H', 'Ц' => 'Ts', 'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sch',
        'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
    );

    $result = strtr($string, $cyrillic);
    $result = sanitize_title($result);
    return $result;
}

/**
 * Проверка, содержит ли строка кириллицу.
 *
 * @param string $string Строка для проверки.
 * @return bool
 */
function blog_has_cyrillic($string) {
    return (bool) preg_match('/[\x{0400}-\x{04FF}]/u', $string);
}

/**
 * Автоматический слаг латиницей при сохранении записи типа blog.
 */
function blog_sanitize_post_slug_to_latin($data) {
    if (!isset($data['post_type']) || $data['post_type'] !== 'blog') {
        return $data;
    }

    $title = isset($data['post_title']) ? $data['post_title'] : '';
    $slug  = isset($data['post_name']) ? $data['post_name'] : '';

    $is_new_post = empty($data['ID']) || (int) $data['ID'] === 0;
    $need_latin  = $is_new_post || blog_has_cyrillic($slug);

    if (!$need_latin || empty($title)) {
        return $data;
    }

    $data['post_name'] = blog_transliterate_to_latin($title);
    return $data;
}
add_filter('wp_insert_post_data', 'blog_sanitize_post_slug_to_latin', 10, 2);

/**
 * Автоматический слаг латиницей для категорий блога при создании.
 */
function blog_sanitize_term_slug_on_create($term_id, $tt_id, $taxonomy) {
    if ($taxonomy !== 'blog_category') {
        return;
    }

    $term = get_term($term_id, $taxonomy);
    if (!$term || is_wp_error($term) || !blog_has_cyrillic($term->slug)) {
        return;
    }

    $new_slug = blog_transliterate_to_latin($term->name);
    if ($new_slug !== $term->slug) {
        wp_update_term($term_id, $taxonomy, array('slug' => $new_slug));
    }
}
add_action('created_term', 'blog_sanitize_term_slug_on_create', 10, 3);

/**
 * Автоматический слаг латиницей для категорий блога при обновлении.
 */
function blog_sanitize_term_slug_on_update($term_id) {
    $term = get_term($term_id, 'blog_category');
    if (!$term || is_wp_error($term) || !blog_has_cyrillic($term->slug)) {
        return;
    }

    $new_slug = blog_transliterate_to_latin($term->name);
    if ($new_slug !== $term->slug) {
        wp_update_term($term_id, 'blog_category', array('slug' => $new_slug));
    }
}
add_action('edited_blog_category', 'blog_sanitize_term_slug_on_update', 10, 1);