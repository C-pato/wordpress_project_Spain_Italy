<?php
// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Calls module: [erasmus_calls] shortcode + individual call page.
 */

// Name of the call post type (change it here if post-types.php uses another one)
function erasmus_calls_post_type() {
    return 'erasmus_call';
}

/**
 * 1. TEMPORARY post type, only for testing.
 * It does nothing if includes/post-types.php already registers it.
 */
function erasmus_calls_register_test_type() {
    if ( post_type_exists( erasmus_calls_post_type() ) ) {
        return;
    }
    register_post_type( erasmus_calls_post_type(), array(
        'label'        => 'Calls',
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-megaphone',
        'rewrite'      => array( 'slug' => 'call' ),
        'supports'     => array( 'title', 'editor', 'excerpt', 'custom-fields' ),
    ) );
}
add_action( 'init', 'erasmus_calls_register_test_type', 20 );

/**
 * 2. Load CSS and JS only on pages that use the calls module
 */
function erasmus_calls_enqueue_assets() {
    $post = get_post();
    if ( ! $post ) {
        return;
    }
    $is_list   = has_shortcode( $post->post_content, 'erasmus_calls' );
    $is_single = is_singular( erasmus_calls_post_type() );
    if ( ! $is_list && ! $is_single ) {
        return;
    }

    $url = plugin_dir_url( __FILE__ );
    wp_enqueue_style( 'erasmus-calls-css', $url . 'calls.css', array(), '1.0.0' );
    wp_enqueue_script( 'erasmus-calls-js', $url . 'calls.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'erasmus_calls_enqueue_assets' );

/**
 * 3. Data of one call (the ONLY place that knows the custom field names)
 */
function erasmus_calls_get_call( $post_id ) {
    $deadline = get_post_meta( $post_id, 'erasmus_call_deadline', true ); // Y-m-d
    $audience = get_post_meta( $post_id, 'erasmus_call_audience', true ); // student | teacher

    $is_open = ( '' === $deadline ) || ( $deadline >= current_time( 'Y-m-d' ) );

    return array(
        'id'           => $post_id,
        'title'        => get_the_title( $post_id ),
        'permalink'    => get_permalink( $post_id ),
        'audience'     => ( 'teacher' === $audience ) ? 'teacher' : 'student',
        'status'       => $is_open ? 'open' : 'past',
        'deadline'     => $deadline,
        'deadline_txt' => $deadline ? wp_date( get_option( 'date_format' ), strtotime( $deadline ) ) : '',
        'destination'  => get_post_meta( $post_id, 'erasmus_call_destination', true ),
        'places'       => get_post_meta( $post_id, 'erasmus_call_places', true ),
        'requirements' => get_post_meta( $post_id, 'erasmus_call_requirements', true ),
        'grants'       => get_post_meta( $post_id, 'erasmus_call_grants', true ),
        'apply_url'    => get_post_meta( $post_id, 'erasmus_call_apply_url', true ),
        'docs_url'     => get_post_meta( $post_id, 'erasmus_call_docs_url', true ),
        'description'  => '',
    );
}

/**
 * 4. Load a template from /templates and return its HTML
 */
function erasmus_calls_template( $name, $call ) {
    $file = dirname( __DIR__, 2 ) . '/templates/' . $name . '.php';
    if ( ! file_exists( $file ) ) {
        return '';
    }
    ob_start();
    include $file;
    return ob_get_clean();
}

/**
 * 5. Shortcode [erasmus_calls]: filters + call cards
 */
function erasmus_calls_render_page() {
    $query = new WP_Query( array(
        'post_type'      => erasmus_calls_post_type(),
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ) );

    $calls = array();
    foreach ( $query->posts as $post ) {
        $calls[] = erasmus_calls_get_call( $post->ID );
    }
    wp_reset_postdata();

    // Closest deadline first
    usort( $calls, function ( $a, $b ) {
        return strcmp( $a['deadline'], $b['deadline'] );
    } );

    ob_start();
    ?>
    <div class="erasmus-calls" data-erasmus-calls>

        <div class="erasmus-calls__filters">
            <div class="erasmus-calls__group" role="group" aria-label="<?php esc_attr_e( 'Who is it for', 'Bobiwobie-core' ); ?>">
                <button type="button" class="erasmus-calls__filter is-active" data-filter="audience" data-value="student" aria-pressed="true"><?php esc_html_e( 'Student calls', 'Bobiwobie-core' ); ?></button>
                <button type="button" class="erasmus-calls__filter" data-filter="audience" data-value="teacher" aria-pressed="false"><?php esc_html_e( 'Teacher calls', 'Bobiwobie-core' ); ?></button>
            </div>
            <div class="erasmus-calls__group" role="group" aria-label="<?php esc_attr_e( 'Status', 'Bobiwobie-core' ); ?>">
                <button type="button" class="erasmus-calls__filter is-active" data-filter="status" data-value="open" aria-pressed="true"><?php esc_html_e( 'Open calls', 'Bobiwobie-core' ); ?></button>
                <button type="button" class="erasmus-calls__filter" data-filter="status" data-value="past" aria-pressed="false"><?php esc_html_e( 'Past calls', 'Bobiwobie-core' ); ?></button>
            </div>
        </div>

        <div class="erasmus-calls__grid">
            <?php
            foreach ( $calls as $call ) {
                echo erasmus_calls_template( 'call-card', $call ); // phpcs:ignore WordPress.Security.EscapeOutput
            }
            ?>
        </div>

        <p class="erasmus-calls__empty" hidden><?php esc_html_e( 'There are no calls in this category.', 'Bobiwobie-core' ); ?></p>

    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'erasmus_calls', 'erasmus_calls_render_page' );

/**
 * 6. Individual call page: show the details template
 */
function erasmus_calls_single_content( $content ) {
    if ( ! is_singular( erasmus_calls_post_type() ) || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }
    $call                = erasmus_calls_get_call( get_the_ID() );
    $call['description'] = $content;
    return erasmus_calls_template( 'call-details', $call );
}
add_filter( 'the_content', 'erasmus_calls_single_content' );