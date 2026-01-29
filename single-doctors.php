<?php
/**
 * Single Doctor template
 */

get_header();
?>

<main id="primary" class="site-main site-doctor">

<?php
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();

        $experience = get_post_meta( get_the_ID(), '_experience', true );
        $price      = get_post_meta( get_the_ID(), '_price', true );
        $rating     = get_post_meta( get_the_ID(), '_rating', true );
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class( 'doctor-single' ); ?>>

            <header class="doctor-header">
                <h1 class="doctor-title">
                    <?php echo esc_html( get_the_title() ); ?>
                </h1>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="doctor-thumbnail">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <?php if ( has_excerpt() ) : ?>
                <div class="doctor-excerpt">
                    <?php echo esc_html( get_the_excerpt() ); ?>
                </div>
            <?php endif; ?>

            <div class="doctor-content">
                <?php the_content(); ?>
            </div>

            <section class="doctor-meta">
                <h2><?php esc_html_e( 'Doctor Details', 'doctors' ); ?></h2>
                <ul>
                    <li>
                        <strong><?php esc_html_e( 'Experience:', 'doctors' ); ?></strong>
                        <?php echo esc_html( $experience ); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e( 'Price from:', 'doctors' ); ?></strong>
                        <?php echo esc_html( $price ); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e( 'Rating:', 'doctors' ); ?></strong>
                        <?php echo esc_html( $rating ); ?>
                    </li>
                </ul>
            </section>

            <section class="doctor-taxonomies">
                <p>
                    <strong><?php esc_html_e( 'Specialization:', 'doctors' ); ?></strong>
                    <?php
                    $spec_terms = get_the_terms( get_the_ID(), 'specialization' );
                    if ( ! empty( $spec_terms ) && ! is_wp_error( $spec_terms ) ) {
                        echo esc_html( implode( ', ', wp_list_pluck( $spec_terms, 'name' ) ) );
                    }
                    ?>
                </p>

                <p>
                    <strong><?php esc_html_e( 'City:', 'doctors' ); ?></strong>
                    <?php
                    $city_terms = get_the_terms( get_the_ID(), 'city' );
                    if ( ! empty( $city_terms ) && ! is_wp_error( $city_terms ) ) {
                        echo esc_html( implode( ', ', wp_list_pluck( $city_terms, 'name' ) ) );
                    }
                    ?>
                </p>
            </section>

        </article>

    <?php endwhile; ?>
<?php endif; ?>

</main>

<?php
get_footer();
