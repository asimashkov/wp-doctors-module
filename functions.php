<?php
/**
 * Twenty Twenty-Five functions and definitions.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 */

/* =====================================================
 * 1. БАЗОВАЯ НАСТРОЙКА ТЕМЫ (родная логика Twenty Twenty-Five)
 * ===================================================== */
add_action( 'after_setup_theme', function () {
    add_theme_support(
        'post-formats',
        array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' )
    );

    add_editor_style( 'assets/css/editor-style.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
    $suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';
    $src    = 'style' . $suffix . '.css';

    wp_enqueue_style(
        'twentytwentyfive-style',
        get_parent_theme_file_uri( $src ),
        array(),
        wp_get_theme()->get( 'Version' )
    );
} );

/* =====================================================
 * 2. CPT "Доктора" + таксономии
 * ===================================================== */
add_action( 'init', function () {

    register_post_type( 'doctors', array(
        'labels' => array(
            'name'          => 'Доктора',
            'singular_name' => 'Доктор',
            'menu_name'     => 'Доктора',
            'add_new_item'  => 'Добавить доктора',
            'edit_item'     => 'Редактировать доктора',
        ),
        'public'        => true,
        'has_archive'   => true,
        'show_in_rest'  => true,
        'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
    ) );

    // Специализация (иерархическая)
    register_taxonomy( 'specialization', 'doctors', array(
        'labels'       => array(
            'name' => 'Специализация',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'specialization' ),
    ) );

    // Город (неиерархическая)
    register_taxonomy( 'city', 'doctors', array(
        'labels'       => array(
            'name' => 'Город',
        ),
        'hierarchical' => false,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'city' ),
    ) );
} );

/* =====================================================
 * 3. ДЕМО-ДАННЫЕ (КИРИЛЛИЦА БЕЗ ПРОБЛЕМ)
 * ===================================================== */
add_action( 'init', function () {

    if ( get_option( 'doctors_demo_created' ) ) {
        return;
    }

    $doctors = array(
        array( 'Иван Иванов', 'Кардиология', 'cardiology', 'Москва', 'moscow', 10, 1200, 5 ),
        array( 'Пётр Петров', 'Терапия', 'therapy', 'Санкт-Петербург', 'spb', 7, 900, 4 ),
        array( 'Мария Смирнова', 'Дерматология', 'dermatology', 'Москва', 'moscow', 5, 800, 4 ),
        array( 'Сергей Кузнецов', 'Стоматология', 'dentistry', 'Казань', 'kazan', 12, 1500, 5 ),
        array( 'Ольга Волкова', 'Терапия', 'therapy', 'Казань', 'kazan', 9, 1000, 4 ),
        array( 'Алексей Сидоров', 'Кардиология', 'cardiology', 'Санкт-Петербург', 'spb', 15, 1800, 5 ),
        array( 'Елена Орлова', 'Стоматология', 'dentistry', 'Москва', 'moscow', 6, 950, 3 ),
        array( 'Дмитрий Павлов', 'Терапия', 'therapy', 'Санкт-Петербург', 'spb', 11, 1100, 5 ),
        array( 'Наталья Фёдорова', 'Дерматология', 'dermatology', 'Казань', 'kazan', 8, 900, 4 ),
    );

    foreach ( $doctors as $doc ) {

        $post_id = wp_insert_post( array(
            'post_type'   => 'doctors',
            'post_title'  => $doc[0],
            'post_content'=> 'Опытный врач с индивидуальным подходом.',
            'post_status' => 'publish',
        ) );

        if ( ! $post_id ) {
            continue;
        }

        if ( ! term_exists( $doc[2], 'specialization' ) ) {
            wp_insert_term( $doc[1], 'specialization', array( 'slug' => $doc[2] ) );
        }

        if ( ! term_exists( $doc[4], 'city' ) ) {
            wp_insert_term( $doc[3], 'city', array( 'slug' => $doc[4] ) );
        }

        wp_set_post_terms( $post_id, array( $doc[2] ), 'specialization' );
        wp_set_post_terms( $post_id, array( $doc[4] ), 'city' );

        update_post_meta( $post_id, '_experience', (int) $doc[5] );
        update_post_meta( $post_id, '_price', (int) $doc[6] );
        update_post_meta( $post_id, '_rating', (int) $doc[7] );
    }

    update_option( 'doctors_demo_created', 1 );
} );

/* =====================================================
 * 4. ФИЛЬТРАЦИЯ И СОРТИРОВКА АРХИВА
 * ===================================================== */
add_action( 'pre_get_posts', function ( $query ) {

    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( ! is_post_type_archive( 'doctors' ) ) {
        return;
    }

    $query->set( 'posts_per_page', 9 );

    if ( ! empty( $_GET['specialization'] ) ) {
        $query->set( 'tax_query', array(
            array(
                'taxonomy' => 'specialization',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $_GET['specialization'] ),
            )
        ) );
    }

    $sort = isset( $_GET['sort'] ) ? sanitize_text_field( $_GET['sort'] ) : '';

    switch ( $sort ) {
        case 'price_asc':
            $query->set( 'meta_key', '_price' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'ASC' );
            break;

        case 'rating_desc':
            $query->set( 'meta_key', '_rating' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'DESC' );
            break;

        case 'experience_desc':
            $query->set( 'meta_key', '_experience' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'DESC' );
            break;
    }
} );

/* =====================================================
 * 5. ХЕЛПЕР ДЛЯ КОРРЕКТНОГО ВЫВОДА РЕЙТИНГА (UTF-8 SAFE)
 * ===================================================== */
function doctors_get_rating_html( $post_id ) {

    $rating = (int) get_post_meta( $post_id, '_rating', true );

    if ( ! $rating ) {
        return '';
    }

    return sprintf(
        '<span class="doctor-rating">%s <strong>%d/5</strong></span>',
        esc_html__( 'Рейтинг:', 'twentytwentyfive' ),
        $rating
    );
}


/**
 * Звёздный рейтинг доктора (★★★★★)
 */
function doctors_get_rating_stars( $post_id ) {
    $rating = (int) get_post_meta( $post_id, '_rating', true );

    if ( $rating < 0 ) {
        $rating = 0;
    }
    if ( $rating > 5 ) {
        $rating = 5;
    }

    $stars = '';

    for ( $i = 1; $i <= 5; $i++ ) {
        $stars .= ( $i <= $rating ) ? '★' : '☆';
    }

    return '<span class="rating-stars" style="color:#f5a623;font-size:16px;line-height:1;">' . $stars . '</span>';
}

