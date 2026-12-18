<?php
/**
 * Calls module - main calls page structure.
 *
 * Task 1.2 (Axel): main page structure, HTML containers for student and
 * teacher calls, open / past sections and the shortcode output.
 *
 * Shortcode: [erasmus_calls]
 *
 * Other parts of the module (see docs/calls-page-structure.md):
 *  - Filters and calls.js ............ Viktor (1.3, 1.4)
 *  - Individual call page ............ Farhan (1.5, 1.6)
 *  - Reusable call card (templates) .. Azan (1.7) -> call-templates.php
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Basic settings of the module
 *
 * All names are here so the rest of the team can use the same ones.
 */

// Name of the call post type
function erasmus_calls_post_type() {
    return 'erasmus_call';
}

// Custom fields used to separate the calls
function erasmus_calls_meta_audience() {
    return 'erasmus_call_audience'; // value: student | teacher
}

function erasmus_calls_meta_deadline() {
    return 'erasmus_call_deadline'; // value: Y-m-d (ex: 2027-02-15)
}

// The four sections of the page: who the call is for + if it is open or past
function erasmus_calls_sections() {
    return array(
        'student' => array(
            'title' => __( 'Student calls', 'Bobiwobie-core' ),
            'intro' => __( 'Erasmus+ mobilities for students of the school.', 'Bobiwobie-core' ),
        ),
        'teacher' => array(
            'title' => __( 'Teacher calls', 'Bobiwobie-core' ),
            'intro' => __( 'Erasmus+ mobilities for teachers and school staff.', 'Bobiwobie-core' ),
        ),
    );
}

function erasmus_calls_statuses() {
    return array(
        'open' => __( 'Open calls', 'Bobiwobie-core' ),
        'past' => __( 'Past calls', 'Bobiwobie-core' ),
    );
}

/**
 * 2. Load the template file of Azan (reusable call card)
 */
$erasmus_calls_templates = __DIR__ . '/call-templates.php';
if ( file_exists( $erasmus_calls_templates ) ) {
    require_once $erasmus_calls_templates;
}

/**
 * 3. Load CSS and JS only on the page that has the shortcode
 */
function erasmus_calls_enqueue_assets() {
    $post = get_post();

    if ( ! $post || ! has_shortcode( $post->post_content, 'erasmus_calls' ) ) {
        return;
    }

    $module_url = plugin_dir_url( __FILE__ );

    wp_enqueue_style(
        'erasmus-calls-css',
        $module_url . 'calls.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_script(
        'erasmus-calls-js',
        $module_url . 'calls.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'erasmus_calls_enqueue_assets' );

/**
 * 4. Get the calls of one section
 *
 * $audience: student | teacher
 * $status:   open | past
 *
 * Open calls  = deadline today or later (closest deadline first).
 * Past calls  = deadline before today (most recent first).
 * Every call needs a deadline, if not it does not appear.
 */
function erasmus_calls_get_calls( $audience, $status ) {
    $today = current_time( 'Y-m-d' );

    if ( 'open' === $status ) {
        $compare = '>=';
        $order   = 'ASC';
    } else {
        $compare = '<';
        $order   = 'DESC';
    }

    $query = new WP_Query( array(
        'post_type'      => erasmus_calls_post_type(),
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_key'       => erasmus_calls_meta_deadline(),
        'orderby'        => 'meta_value',
        'order'          => $order,
        'meta_query'     => array(
            'relation' => 'AND',
            array(
                'key'   => erasmus_calls_meta_audience(),
                'value' => $audience,
            ),
            array(
                'key'     => erasmus_calls_meta_deadline(),
                'value'   => $today,
                'compare' => $compare,
                'type'    => 'DATE',
            ),
        ),
    ) );

    $calls = $query->posts;
    wp_reset_postdata();

    return $calls;
}

/**
 * 5. HTML of one call
 *
 * If Azan's template exists (erasmus_calls_render_card in call-templates.php)
 * we use it. If not, we show a simple card so the page still works.
 */
function erasmus_calls_card_html( $post, $audience, $status ) {
    if ( function_exists( 'erasmus_calls_render_card' ) ) {
        return erasmus_calls_render_card( $post, $audience, $status );
    }

    $deadline = get_post_meta( $post->ID, erasmus_calls_meta_deadline(), true );

    ob_start();
    ?>
    <article class="erasmus-call-card" data-audience="<?php echo esc_attr( $audience ); ?>" data-status="<?php echo esc_attr( $status ); ?>">
        <h4 class="erasmus-call-card__title">
            <a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
        </h4>
        <?php if ( $deadline ) : ?>
            <p class="erasmus-call-card__deadline">
                <?php esc_html_e( 'Deadline:', 'Bobiwobie-core' ); ?>
                <?php echo esc_html( wp_date( get_option( 'date_format' ), strtotime( $deadline ) ) ); ?>
            </p>
        <?php endif; ?>
    </article>
    <?php
    return ob_get_clean();
}

/**
 * 6. HTML of one section (ex: student + open)
 */
function erasmus_calls_section_html( $audience, $status, $status_title ) {
    $calls      = erasmus_calls_get_calls( $audience, $status );
    $section_id = 'erasmus-calls-' . $audience . '-' . $status;

    ob_start();
    ?>
    <div id="<?php echo esc_attr( $section_id ); ?>" class="erasmus-calls__status erasmus-calls__status--<?php echo esc_attr( $status ); ?>" data-status="<?php echo esc_attr( $status ); ?>">

        <h3 class="erasmus-calls__status-title"><?php echo esc_html( $status_title ); ?></h3>

        <div class="erasmus-calls__list">
            <?php
            foreach ( $calls as $call ) {
                echo erasmus_calls_card_html( $call, $audience, $status ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the card.
            }
            ?>
        </div>

        <p class="erasmus-calls__empty" <?php echo empty( $calls ) ? '' : 'hidden'; ?>>
            <?php esc_html_e( 'There are no calls in this section right now.', 'Bobiwobie-core' ); ?>
        </p>

    </div>
    <?php
    return ob_get_clean();
}

/**
 * 7. Shortcode [erasmus_calls]: the main calls page
 *
 * Structure:
 *  #erasmus-calls
 *    header (title + intro)
 *    #erasmus-calls-filters  (empty container, Viktor puts the filters here)
 *    #erasmus-calls-student
 *        #erasmus-calls-student-open
 *        #erasmus-calls-student-past
 *    #erasmus-calls-teacher
 *        #erasmus-calls-teacher-open
 *        #erasmus-calls-teacher-past
 */
function erasmus_calls_render_page() {
    ob_start();
    ?>
    <div id="erasmus-calls" class="erasmus-calls">

        <header class="erasmus-calls__header">
            <h2 class="erasmus-calls__title"><?php esc_html_e( 'Erasmus+ calls', 'Bobiwobie-core' ); ?></h2>
            <p class="erasmus-calls__intro">
                <?php esc_html_e( 'Here you can find the Erasmus+ calls for students and teachers, the open ones and the ones that are already closed.', 'Bobiwobie-core' ); ?>
            </p>
        </header>

        <div id="erasmus-calls-filters" class="erasmus-calls__filters"></div>

        <?php foreach ( erasmus_calls_sections() as $audience => $section ) : ?>

            <section id="erasmus-calls-<?php echo esc_attr( $audience ); ?>" class="erasmus-calls__section erasmus-calls__section--<?php echo esc_attr( $audience ); ?>" data-audience="<?php echo esc_attr( $audience ); ?>">

                <h2 class="erasmus-calls__section-title"><?php echo esc_html( $section['title'] ); ?></h2>
                <p class="erasmus-calls__section-intro"><?php echo esc_html( $section['intro'] ); ?></p>

                <?php
                foreach ( erasmus_calls_statuses() as $status => $status_title ) {
                    echo erasmus_calls_section_html( $audience, $status, $status_title ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
                }
                ?>

            </section>

        <?php endforeach; ?>

    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'erasmus_calls', 'erasmus_calls_render_page' );
