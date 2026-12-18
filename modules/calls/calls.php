<?php
/**
 * Calls module - main calls page structure.
 *
 * Task 1.2 (Axel): main page structure, HTML containers for student and
 * teacher calls, open / past sections and the shortcode output.
 *
 * Shortcode: [erasmus_calls]
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Shortcode [erasmus_calls]: main calls page
 *
 *  #erasmus-calls
 *    #erasmus-calls-student
 *        #erasmus-calls-student-open
 *        #erasmus-calls-student-past
 *    #erasmus-calls-teacher
 *        #erasmus-calls-teacher-open
 *        #erasmus-calls-teacher-past
 */
function erasmus_calls_render_page() {

    // Who the calls are for
    $sections = array(
        'student' => __( 'Student calls', 'Bobiwobie-core' ),
        'teacher' => __( 'Teacher calls', 'Bobiwobie-core' ),
    );

    // Open and past calls
    $statuses = array(
        'open' => __( 'Open calls', 'Bobiwobie-core' ),
        'past' => __( 'Past calls', 'Bobiwobie-core' ),
    );

    ob_start();
    ?>
    <div id="erasmus-calls" class="erasmus-calls">

        <?php foreach ( $sections as $audience => $section_title ) : ?>

            <section id="erasmus-calls-<?php echo esc_attr( $audience ); ?>" class="erasmus-calls__section" data-audience="<?php echo esc_attr( $audience ); ?>">

                <h2 class="erasmus-calls__section-title"><?php echo esc_html( $section_title ); ?></h2>

                <?php foreach ( $statuses as $status => $status_title ) : ?>

                    <div id="erasmus-calls-<?php echo esc_attr( $audience . '-' . $status ); ?>" class="erasmus-calls__status" data-status="<?php echo esc_attr( $status ); ?>">

                        <h3 class="erasmus-calls__status-title"><?php echo esc_html( $status_title ); ?></h3>

                        <div class="erasmus-calls__list"></div>

                    </div>

                <?php endforeach; ?>

            </section>

        <?php endforeach; ?>

    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'erasmus_calls', 'erasmus_calls_render_page' );
