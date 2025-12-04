<?php
/**
 * Шаблон одиночного проекта (CPT "projects").
 * Файл: single-projects.php
 * Подхватывается WordPress автоматически для post_type = projects.
 */

get_header();

if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();

        $post_id            = get_the_ID();

        // ACF-поля
        $cost               = get_field( 'cost', $post_id );                   // Стоимость (Number)
        $gallery            = get_field( 'gallery', $post_id );               // Галерея проекта (Gallery)
        $additional_content = get_field( 'additional_description', $post_id );// Доп. описание (WYSIWYG/Text)
        $development_time   = get_field( 'development_time', $post_id );      // Время разработки (Text/Number)

        // Таксономия
        $terms              = get_the_terms( $post_id, 'project_category' );
        ?>
        <main class="single-project">
            <h1 class="single-project__title"><?php the_title(); ?></h1>

            <div class="single-project__meta">
                <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                    Категории:
                    <?php
                    $names = wp_list_pluck( $terms, 'name' );
                    echo esc_html( implode( ', ', $names ) );
                    ?>
                    <br>
                <?php endif; ?>

                <?php if ( $cost !== '' && $cost !== null ) : ?>
                    Стоимость: <?php echo esc_html( $cost ); ?><br>
                <?php endif; ?>

                <?php if ( $development_time ) : ?>
                    Время разработки: <?php echo esc_html( $development_time ); ?>
                <?php endif; ?>
            </div>

            <section class="single-project__section">
                <div class="single-project__label">Описание проекта</div>
                <div class="single-project__content">
                    <?php the_content(); ?>
                </div>
            </section>

            <?php if ( $additional_content ) : ?>
                <section class="single-project__section">
                    <div class="single-project__label">Дополнительное описание</div>
                    <div class="single-project__content">
                        <?php echo wp_kses_post( $additional_content ); ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ( ! empty( $gallery ) && is_array( $gallery ) ) : ?>
                <section class="single-project__section">
                    <div class="single-project__label">Галерея проекта</div>
                    <div class="single-project__gallery">
                        <?php foreach ( $gallery as $image ) : ?>
                            <?php
                            // В зависимости от настроек ACF, элемент может быть массивом или ID.
                            $image_id = is_array( $image ) && isset( $image['ID'] ) ? $image['ID'] : $image;
                            echo wp_get_attachment_image( $image_id, 'medium' );
                            ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php elseif ( has_post_thumbnail( $post_id ) ) : ?>
              <section class="single-project__section">
                  <div class="single-project__label">Галерея проекта</div>
                  <div class="single-project__gallery">
                      <?php echo get_the_post_thumbnail( $post_id, 'medium' ); ?>
                  </div>
              </section>
            <?php endif; ?>
        </main>
        <?php
    endwhile;
endif;

get_footer();
