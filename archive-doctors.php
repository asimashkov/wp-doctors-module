<?php
/**
 * Archive Doctors template
 */

get_header();
?>

<main id="primary" class="site-main site-doctors-archive">

    <header class="archive-header">
<?php
$specializations = get_terms( array(
    'taxonomy'   => 'specialization',
    'hide_empty' => true,
) );

$current_spec  = $_GET['specialization'] ?? '';
$current_sort  = $_GET['sort'] ?? '';
?>
<form class="doctors-filter" method="get">

    <select name="specialization">
        <option value=""><?php esc_html_e( 'All specializations', 'doctors' ); ?></option>
        <?php foreach ( $specializations as $spec ) : ?>
            <option value="<?php echo esc_attr( $spec->slug ); ?>"
                <?php selected( $current_spec, $spec->slug ); ?>>
                <?php echo esc_html( $spec->name ); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="sort">
        <option value=""><?php esc_html_e( 'Default sorting', 'doctors' ); ?></option>
        <option value="price_asc" <?php selected( $current_sort, 'price_asc' ); ?>>
            <?php esc_html_e( 'Price ^', 'doctors' ); ?>
        </option>
        <option value="price_desc" <?php selected( $current_sort, 'price_desc' ); ?>>
            <?php esc_html_e( 'Price v', 'doctors' ); ?>
        </option>
        <option value="rating_desc" <?php selected( $current_sort, 'rating_desc' ); ?>>
            <?php esc_html_e( 'Rating v', 'doctors' ); ?>
        </option>
        <option value="experience_desc" <?php selected( $current_sort, 'experience_desc' ); ?>>
            <?php esc_html_e( 'Experience v', 'doctors' ); ?>
        </option>
    </select>

    <button type="submit">
        <?php esc_html_e( 'Apply', 'doctors' ); ?>
    </button>

</form>

        <h1 class="archive-title">
            <?php esc_html_e( 'Doctors', 'doctors' ); ?>
        </h1>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="doctors-grid">

            <?php
            while ( have_posts() ) :
                the_post();

                $experience = get_post_meta( get_the_ID(), '_experience', true );
                $price      = get_post_meta( get_the_ID(), '_price', true );
                $rating     = get_post_meta( get_the_ID(), '_rating', true );

                $spec_terms = get_the_terms( get_the_ID(), 'specialization' );
                $spec_names = [];

                if ( ! empty( $spec_terms ) && ! is_wp_error( $spec_terms ) ) {
                    $spec_names = wp_list_pluck( $spec_terms, 'name' );
                    $spec_names = array_slice( $spec_names, 0, 2 ); // максимум 2
                }
                ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'doctor-card' ); ?>>

                    <a href="<?php the_permalink(); ?>" class="doctor-card__link">

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="doctor-card__thumbnail">
                                <?php the_post_thumbnail( 'medium' ); ?>
                            </div>
                        <?php endif; ?>

                        <h2 class="doctor-card__title">
                            <?php echo esc_html( get_the_title() ); ?>
                        </h2>

                        <?php if ( ! empty( $spec_names ) ) : ?>
                            <div class="doctor-card__specialization">
                                <?php echo esc_html( implode( ', ', $spec_names ) ); ?>
                            </div>
                        <?php endif; ?>

                        <ul class="doctor-card__meta">
                            <li>
                                <?php esc_html_e( 'Experience:', 'doctors' ); ?>
                                <?php echo esc_html( $experience ); ?>
                            </li>
                            <li>
                                <?php esc_html_e( 'Price from:', 'doctors' ); ?>
                                <?php echo esc_html( $price ); ?>
                            </li>
                            <li>
                                <?php esc_html_e( 'Rating:', 'doctors' ); ?>
                                <?php echo esc_html( $rating ); ?>
                            </li>
                        </ul>

                    </a>

                </article>

            <?php endwhile; ?>

        </div>

        <nav class="pagination">
            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '< Prev', 'doctors' ),
                'next_text' => __( 'Next >', 'doctors' ),
            ) );
            ?>
        </nav>

    <?php else : ?>
        <p><?php esc_html_e( 'No doctors found.', 'doctors' ); ?></p>
    <?php endif; ?>

</main>

<?php
get_footer();
