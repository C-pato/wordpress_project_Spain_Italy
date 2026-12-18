<?php
/**
 * Calls module - main calls page structure and hooks.
 *
 * Task 1.2 (Axel): main page structure, HTML containers for student and
 * teacher calls, open / past sections and the shortcode output.
 * Connected to Farhan (1.5/1.6) and Azan (1.7) templates.
 *
 * Shortcode: [erasmus_calls]
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Change this if includes/post-types.php uses a different post type slug
define( 'ERASMUS_CALL_POST_TYPE', 'erasmus_call' );

// Load call data helper (Farhan - 1.5)
require_once __DIR__ . '/call-templates.php';

/**
 * Enqueue calls CSS and JS.
 */
function erasmus_calls_enqueue_assets() {
    $base_url = plugin_dir_url( __FILE__ );

    wp_enqueue_style( 'erasmus-calls', $base_url . 'calls.css', array(), '1.0.0' );
    wp_enqueue_script( 'erasmus-calls', $base_url . 'calls.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'erasmus_calls_enqueue_assets' );

/**
 * Shortcode [erasmus_calls]: main calls page
 */
function erasmus_calls_render_page() {

    $sections = array(
        'student' => __( 'Student calls', 'Bobiwobie-core' ),
        'teacher' => __( 'Teacher calls', 'Bobiwobie-core' ),
    );

    $statuses = array(
        'open' => __( 'Open calls', 'Bobiwobie-core' ),
        'past' => __( 'Past calls', 'Bobiwobie-core' ),
    );

    // Group calls into student/teacher + open/past
    $grouped = array(
        'student' => array( 'open' => array(), 'past' => array() ),
        'teacher' => array( 'open' => array(), 'past' => array() ),
    );

    $query = new WP_Query(
        array(
            'post_type'      => ERASMUS_CALL_POST_TYPE,
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        )
    );

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $call     = erasmus_calls_get_data( get_the_ID() );
            $audience = ( 'teacher' === $call['audience'] ) ? 'teacher' : 'student';
            $status   = ( 'past' === $call['status'] ) ? 'past' : 'open';

            $grouped[ $audience ][ $status ][] = $call;
        }
        wp_reset_postdata();
    }

    // Azan's reusable card (1.7)
    $card_template = dirname( __DIR__, 2 ) . '/templates/call-card.php';

    ob_start();
    ?>
    <div id="erasmus-calls" class="erasmus-calls">

        <?php foreach ( $sections as $audience => $section_title ) : ?>

            <section id="erasmus-calls-<?php echo esc_attr( $audience ); ?>" class="erasmus-calls__section" data-audience="<?php echo esc_attr( $audience ); ?>">

                <h2 class="erasmus-calls__section-title"><?php echo esc_html( $section_title ); ?></h2>

                <?php foreach ( $statuses as $status => $status_title ) : ?>

                    <div id="erasmus-calls-<?php echo esc_attr( $audience . '-' . $status ); ?>" class="erasmus-calls__status" data-status="<?php echo esc_attr( $status ); ?>">

                        <h3 class="erasmus-calls__status-title"><?php echo esc_html( $status_title ); ?></h3>

                        <div class="erasmus-calls__list">
                            <?php if ( empty( $grouped[ $audience ][ $status ] ) ) : ?>
                                <p class="erasmus-calls__empty"><?php esc_html_e( 'No calls available.', 'Bobiwobie-core' ); ?></p>
                            <?php else : ?>
                                <?php foreach ( $grouped[ $audience ][ $status ] as $call ) : ?>
                                    <?php
                                    if ( file_exists( $card_template ) ) {
                                        include $card_template;
                                    }
                                    ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            </section>

        <?php endforeach; ?>

    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'erasmus_calls', 'erasmus_calls_render_page' );

/**
 * Show individual call template on single call pages (Farhan 1.6 + Azan 1.7).
 */
function erasmus_calls_render_single( $content ) {
    if ( ! is_singular( ERASMUS_CALL_POST_TYPE ) || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }

    $details_template = dirname( __DIR__, 2 ) . '/templates/call-details.php';
    if ( ! file_exists( $details_template ) ) {
        return $content;
    }

    remove_filter( 'the_content', 'erasmus_calls_render_single' );

    ob_start();
    include $details_template;
    $output = ob_get_clean();

    add_filter( 'the_content', 'erasmus_calls_render_single' );

    return $output;
}
add_filter( 'the_content', 'erasmus_calls_render_single' );