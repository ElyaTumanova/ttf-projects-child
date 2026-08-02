<?php
/**
 * Functions for TTF Projects Child Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Подключение стилей и скриптов
 */
function ttf_projects_child_enqueue_assets() {
    // Стили
    wp_enqueue_style(
        'ttf-parent-style',
        get_template_directory_uri() . '/style.css',
        [],
        filemtime(get_template_directory() .'/style.css')
    );

    wp_enqueue_style(
        'ttf-child-style',
        get_stylesheet_uri(),
        [ 'ttf-parent-style' ],
        filemtime( get_stylesheet_directory() . '/style.css' )
    );

    wp_enqueue_style(
        'ttf-child-responsive',
        get_stylesheet_directory_uri() . '/responsive.css',
        [ 'ttf-child-style' ],
        filemtime( get_stylesheet_directory() . '/responsive.css' )
    );

    // Скрипт AJAX-сортировки
    wp_enqueue_script(
        'ttf-projects-filter',
        get_stylesheet_directory_uri() . '/assets/js/projects-filter.js',
        [],
        filemtime( get_stylesheet_directory() . '/assets/js/projects-filter.js' ),
        true
    );

    wp_localize_script(
        'ttf-projects-filter',
        'ttfProjectsFilter',
        [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'ttf_filter_projects_nonce' ),
        ]
    );
}
add_action( 'wp_enqueue_scripts', 'ttf_projects_child_enqueue_assets' );

/**
 * CPT "Projects"
 */
function ttf_register_cpt_projects() {

    $labels = [
        'name'               => 'Проекты',
        'singular_name'      => 'Проект',
        'add_new'            => 'Добавить проект',
        'add_new_item'       => 'Добавить новый проект',
        'edit_item'          => 'Редактировать проект',
        'new_item'           => 'Новый проект',
        'view_item'          => 'Просмотр проекта',
        'search_items'       => 'Искать проекты',
        'not_found'          => 'Проекты не найдены',
        'not_found_in_trash' => 'В корзине проектов не найдено',
        'menu_name'          => 'Проекты',
    ];

    $args = [
        'label'               => 'Проекты',
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => 'projects-archive',
        'rewrite'             => [ 'slug' => 'projects' ],
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'menu_position'       => 20,
        'menu_icon'           => 'dashicons-portfolio',
        'show_in_rest'        => true,
    ];

    register_post_type( 'projects', $args );
}
add_action( 'init', 'ttf_register_cpt_projects' );

/**
 * Таксономия "Категории проектов"
 */
function ttf_register_taxonomy_project_category() {

    $labels = [
        'name'              => 'Категории проектов',
        'singular_name'     => 'Категория проекта',
        'search_items'      => 'Искать категории проектов',
        'all_items'         => 'Все категории проектов',
        'edit_item'         => 'Редактировать категорию',
        'update_item'       => 'Обновить категорию',
        'add_new_item'      => 'Добавить новую категорию',
        'new_item_name'     => 'Название новой категории',
        'menu_name'         => 'Категории проектов',
    ];

    $args = [
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'project-category' ],
        'show_in_rest'      => true,
    ];

    register_taxonomy( 'project_category', [ 'projects' ], $args );

    // Создание термов по умолчанию (разработка, дизайн, верстка, маркетинг)
    $default_terms = [ 'разработка', 'дизайн', 'верстка', 'маркетинг' ];
    foreach ( $default_terms as $term_name ) {
        if ( ! term_exists( $term_name, 'project_category' ) ) {
            wp_insert_term( $term_name, 'project_category' );
        }
    }
}
add_action( 'init', 'ttf_register_taxonomy_project_category' );

/**
 * Включаем миниатюры
 */
add_theme_support( 'post-thumbnails' );

/**
 * AJAX: вывод HTML карточки одного проекта
 */
function ttf_get_project_card_html( $post_id ) {
    $post  = get_post( $post_id );
    if ( ! $post ) {
        return '';
    }

    // ACF поля
    $cost  = get_field( 'cost', $post_id ); // Числовое поле "Стоимость"
    $terms = get_the_terms( $post_id, 'project_category' );

    // Попробуем получить миниатюру, иначе первое изображение галереи
    $thumb_html = '';
    if ( has_post_thumbnail( $post_id ) ) {
        $thumb_html = get_the_post_thumbnail( $post_id, 'medium' );
    } else {
        $gallery = get_field( 'gallery', $post_id ); // Галерея
        if ( ! empty( $gallery ) && is_array( $gallery ) ) {
            $first_image_id = $gallery[0]['ID'] ?? $gallery[0];
            $thumb_html     = wp_get_attachment_image( $first_image_id, 'medium' );
        }
    }

    ob_start();
    ?>
    <article class="project-card">
         <?php if ( $thumb_html ) : ?>
            <div class="project-card__thumb">
                <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
                    <?php echo $thumb_html; ?>
                </a>
            </div>
        <?php endif; ?>

        <h3 class="project-card__title">
            <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
                <?php echo esc_html( get_the_title( $post_id ) ); ?>
            </a>
        </h3>

        <div class="project-card__meta">
            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                <?php
                $names = wp_list_pluck( $terms, 'name' );
                echo esc_html( implode( ', ', $names ) );
                ?>
            <?php else : ?>
                <span>Без категории</span>
            <?php endif; ?>
        </div>

        <?php if ( $cost !== '' && $cost !== null ) : ?>
            <div class="project-card__price">
                Стоимость: <?php echo esc_html( $cost ); ?>
            </div>
        <?php endif; ?>
    </article>
    <?php

    return ob_get_clean();
}

/**
 * Общая функция получения HTML списка проектов по WP_Query args
 */
function ttf_get_projects_list_html( $query_args = [] ) {
    $defaults = [
        'post_type'      => 'projects',
        'posts_per_page' => -1,
    ];

    $args  = wp_parse_args( $query_args, $defaults );
    $query = new WP_Query( $args );

    ob_start();

    if ( $query->have_posts() ) :
        ?>
        <div class="projects-grid">
            <?php
            while ( $query->have_posts() ) :
                $query->the_post();
                echo ttf_get_project_card_html( get_the_ID() );
            endwhile;
            ?>
        </div>
        <?php
        wp_reset_postdata();
    else :
        ?>
        <div class="projects-empty">Проектов пока нет.</div>
        <?php
    endif;

    return ob_get_clean();
}

/**
 * AJAX-сортировка проектов
 */
function ttf_ajax_filter_projects() {
    check_ajax_referer( 'ttf_filter_projects_nonce', 'nonce' );

    $sort = isset( $_POST['sort'] ) ? sanitize_text_field( wp_unslash( $_POST['sort'] ) ) : 'default';

    $args = [];

    switch ( $sort ) {
        case 'date_desc':
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;

        case 'date_asc':
            $args['orderby'] = 'date';
            $args['order']   = 'ASC';
            break;

        case 'cost_asc':
            $args['meta_key'] = 'cost';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'ASC';
            break;

        case 'cost_desc':
            $args['meta_key'] = 'cost';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'DESC';
            break;

        case 'default':
        default:
            // Оставляем стандартную сортировку (по дате DESC WordPress)
            break;
    }

    $html = ttf_get_projects_list_html( $args );

    wp_send_json_success(
        [
            'html' => $html,
        ]
    );
}
add_action( 'wp_ajax_filter_projects', 'ttf_ajax_filter_projects' );
add_action( 'wp_ajax_nopriv_filter_projects', 'ttf_ajax_filter_projects' );


add_action('acf/init', function () {
    $path = get_stylesheet_directory() . '/acf-json/group-project-fields.json';
    if (!file_exists($path)) return;

    $json = file_get_contents($path);
    $group = json_decode($json, true);
    if (!is_array($group)) return;

    acf_add_local_field_group($group);
});
