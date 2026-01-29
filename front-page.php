<?php
get_header();

// DEMO-блок с количеством докторов
$doctors_count = wp_count_posts( 'doctors' );
$total_doctors = $doctors_count ? $doctors_count->publish : 0;
?>

<section class="demo-info" style="
    max-width:600px;
    margin:40px auto 50px;
    padding:25px 30px;
    background:linear-gradient(135deg,#f8f9fa,#eef2f5);
    border:1px solid #e0e0e0;
    border-radius:12px;
    text-align:center;
    font-family:sans-serif;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
">
    <div style="
        font-size:14px;
        letter-spacing:1px;
        color:#0073aa;
        font-weight:700;
        margin-bottom:10px;
    ">
       Тест задание
    </div>

    <div style="
        font-size:16px;
        color:#333;
        margin-bottom:12px;
    ">
        На сайте отображаются тестовые данные
    </div>

    <div style="
        font-size:18px;
        font-weight:600;
        color:#111;
    ">
        Всего докторов:
        <span style="color:#0073aa;">
            <?php echo esc_html( $total_doctors ); ?>
        </span>
    </div>
</section>


<?php
// ====== LOOP ДОКТОРОВ ======
$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

$args = array(
    'post_type'      => 'doctors',
    'posts_per_page' => 9,
    'paged'          => $paged,
    'orderby'        => 'title',
    'order'          => 'ASC',
);

$doctors_query = new WP_Query( $args );

if ( $doctors_query->have_posts() ) : ?>
    <section class="doctors-list" style="
        max-width:1200px;
        margin:0 auto;
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:20px;
        font-family:sans-serif;
    ">
        <?php while ( $doctors_query->have_posts() ) : $doctors_query->the_post(); ?>
            <div class="doctor-card" style="
                border:1px solid #ddd;
                padding:15px;
                border-radius:6px;
                background:#fff;
            ">
                <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail( 'medium', ['style'=>'width:100%;height:auto;border-radius:4px;'] ); ?>
                    </a>
                <?php endif; ?>

                <h3 style="margin:10px 0;"><a href="<?php the_permalink(); ?>" style="text-decoration:none;color:#0073aa;"><?php the_title(); ?></a></h3>

                <p>
                    <strong>Специализация:</strong>
                    <?php echo get_the_term_list( get_the_ID(), 'specialization', '', ', ', '' ); ?>
                </p>
                <p>
                    <strong>Город:</strong>
                    <?php echo get_the_term_list( get_the_ID(), 'city', '', ', ', '' ); ?>
                </p>
                <p>
                    <strong>Стаж:</strong> <?php echo esc_html( get_post_meta( get_the_ID(), '_experience', true ) ); ?> лет
                </p>
                <p>
                   <strong>Цена от:</strong>
                     <?php echo esc_html( get_post_meta( get_the_ID(), '_price', true ) ); ?> ₽
                </p>

                   <?php
                      $rating = (int) get_post_meta( get_the_ID(), '_rating', true );
                    ?>

                    <p style="display:flex;align-items:center;gap:6px;">
                      <strong>Рейтинг:</strong>
                       <span><?php echo esc_html( $rating ); ?>/5</span>
                     <?php echo doctors_get_rating_stars( get_the_ID() ); ?>
                    </p>



                <p><a href="<?php the_permalink(); ?>" style="color:#0073aa;text-decoration:underline;">Подробнее</a></p>
            </div>
        <?php endwhile; ?>
    </section>

    <div class="pagination" style="text-align:center;margin:30px 0;">
        <?php
        echo paginate_links( array(
            'total'   => $doctors_query->max_num_pages,
            'current' => $paged,
            'prev_text' => '< Назад',
            'next_text' => 'Вперед >',
        ) );
        ?>
    </div>

<?php
else :
    echo '<p style="text-align:center;">Докторов пока нет.</p>';
endif;

wp_reset_postdata();

get_footer();



