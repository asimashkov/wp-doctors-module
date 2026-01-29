<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Очистка демо-докторов
 */
if ( ! function_exists( 'doctors_clear_demo_data' ) ) {
    function doctors_clear_demo_data() {

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $posts = get_posts( array(
            'post_type'      => 'doctors',
            'posts_per_page' => -1,
            'post_status'    => 'any',
        ) );

        if ( empty( $posts ) ) {
            return;
        }

        foreach ( $posts as $post ) {
            wp_delete_post( $post->ID, true );
        }

        delete_option( 'doctors_demo_generated' );
    }
}

/**
 * Генерация расширенных демо-докторов
 */
if ( ! function_exists( 'doctors_generate_demo_data_large' ) ) {
    function doctors_generate_demo_data_large() {

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        if ( get_option( 'doctors_demo_generated' ) ) {
            return;
        }

        $first_names = array(
            'Александр','Дмитрий','Иван','Сергей','Андрей','Михаил','Евгений',
            'Артём','Максим','Николай','Владимир','Роман','Олег','Павел','Илья'
        );

        $last_names = array(
            'Иванов','Петров','Смирнов','Кузнецов','Соколов','Попов','Лебедев',
            'Козлов','Новиков','Морозов','Волков','Зайцев','Соловьёв'
        );

        $specializations = array(
            'Терапевт','Кардиолог','Хирург','Невролог','Ортопед',
            'Педиатр','Эндокринолог','Дерматолог','Гастроэнтеролог'
        );

        $cities = array(
            'Москва','Санкт-Петербург','Казань','Новосибирск',
            'Екатеринбург','Самара','Уфа','Пермь'
        );

        // Создаём термины
        foreach ( $specializations as $spec ) {
            if ( ! term_exists( $spec, 'specialization' ) ) {
                wp_insert_term( $spec, 'specialization' );
            }
        }

        foreach ( $cities as $city ) {
            if ( ! term_exists( $city, 'city' ) ) {
                wp_insert_term( $city, 'city' );
            }
        }

        $spec_terms = get_terms( array(
            'taxonomy'   => 'specialization',
            'hide_empty' => false,
        ) );

        $city_terms = get_terms( array(
            'taxonomy'   => 'city',
            'hide_empty' => false,
        ) );

        if ( empty( $spec_terms ) || empty( $city_terms ) ) {
            return;
        }

        // === СОЗДАЁМ 60 ДОКТОРОВ ===
        for ( $i = 1; $i <= 60; $i++ ) {

            $full_name = $first_names[ array_rand( $first_names ) ] . ' ' .
                         $last_names[ array_rand( $last_names ) ];

            $post_id = wp_insert_post( array(
                'post_type'    => 'doctors',
                'post_title'   => $full_name,
                'post_status'  => 'publish',
                'post_excerpt' => 'Врач высшей категории с большим практическим опытом.',
                'post_content' => 'Опытный специалист, ведущий приём и диагностику пациентов.'
            ) );

            if ( is_wp_error( $post_id ) ) {
                continue;
            }

            update_post_meta( $post_id, '_experience', rand( 2, 40 ) );
            update_post_meta( $post_id, '_price', rand( 1200, 8000 ) );
            update_post_meta( $post_id, '_rating', rand( 3, 5 ) );

            // 1–3 специализации
            shuffle( $spec_terms );
            $spec_ids = array();

            $count_specs = rand( 1, 3 );
            for ( $s = 0; $s < $count_specs; $s++ ) {
                if ( isset( $spec_terms[$s]->term_id ) ) {
                    $spec_ids[] = $spec_terms[$s]->term_id;
                }
            }

            if ( ! empty( $spec_ids ) ) {
                wp_set_object_terms( $post_id, $spec_ids, 'specialization' );
            }

            // 1 город
            $city = $city_terms[ array_rand( $city_terms ) ];
            wp_set_object_terms( $post_id, $city->term_id, 'city' );
        }

        update_option( 'doctors_demo_generated', 1 );
    }
}
