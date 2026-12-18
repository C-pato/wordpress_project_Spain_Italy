<?php
/**
 * Reusable individual call details template.
 *
 * Tasks 1.6 (Farhan) & 1.7 (Azan): individual call info structure with
 * sections for requirements and deadlines. Works for both student and teacher calls.
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Reuse $call if passed from a loop, otherwise load current post data
$call = ( isset( $call ) && is_array( $call ) ) ? $call : erasmus_calls_get_data( get_the_ID() );

$audience_label = ( 'teacher' === $call['audience'] )
    ? __( 'Teacher call', 'Bobiwobie-core' )
    : __( 'Student call', 'Bobiwobie-core' );

$status_label = ( 'past' === $call['status'] )
    ? __( 'Past', 'Bobiwobie-core' )
    : __( 'Open', 'Bobiwobie-core' );
?>

<article
    class="erasmus-call erasmus-call--<?php echo esc_attr( $call['audience'] ); ?> erasmus-call--<?php echo esc_attr( $call['status'] ); ?>"
    data-audience="<?php echo esc_attr( $call['audience'] ); ?>"
    data-status="<?php echo esc_attr( $call['status'] ); ?>"
>
    <header class="erasmus-call__header">
        <p class="erasmus-call__meta">
            <?php echo esc_html( $audience_label . ' · ' . $status_label ); ?>
        </p>
        <h1 class="erasmus-call__title"><?php echo esc_html( $call['title'] ); ?></h1>
    </header>

    <?php if ( ! empty( $call['image'] ) ) : ?>
        <img
            class="erasmus-call__image"
            src="<?php echo esc_url( $call['image'] ); ?>"
            alt="<?php echo esc_attr( $call['title'] ); ?>"
        >
    <?php endif; ?>

    <section class="erasmus-call__details">
        <?php if ( ! empty( $call['programme'] ) ) : ?>
            <p><strong><?php esc_html_e( 'Programme:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['programme'] ); ?></p>
        <?php endif; ?>

        <?php if ( ! empty( $call['grants'] ) ) : ?>
            <p><strong><?php esc_html_e( 'Available grants:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['grants'] ); ?></p>
        <?php endif; ?>

        <?php if ( ! empty( $call['location'] ) ) : ?>
            <p><strong><?php esc_html_e( 'Location:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['location'] ); ?></p>
        <?php endif; ?>
    </section>

    <section class="erasmus-call__description">
        <h2><?php esc_html_e( 'Description', 'Bobiwobie-core' ); ?></h2>
        <div><?php echo wp_kses_post( wpautop( $call['description'] ) ); ?></div>
    </section>

    <?php if ( ! empty( $call['requirements'] ) ) : ?>
        <section class="erasmus-call__requirements">
            <h2><?php esc_html_e( 'Requirements', 'Bobiwobie-core' ); ?></h2>
            <div><?php echo wp_kses_post( wpautop( $call['requirements'] ) ); ?></div>
        </section>
    <?php endif; ?>

    <?php if ( ! empty( $call['deadline'] ) ) : ?>
        <section class="erasmus-call__deadline">
            <h2><?php esc_html_e( 'Application deadline', 'Bobiwobie-core' ); ?></h2>
            <p><?php echo esc_html( $call['deadline'] ); ?></p>
        </section>
    <?php endif; ?>

    <?php if ( ! empty( $call['conference'] ) ) : ?>
        <section class="erasmus-call__conference">
            <h2><?php esc_html_e( 'Conference details', 'Bobiwobie-core' ); ?></h2>
            <p><?php echo esc_html( $call['conference'] ); ?></p>
        </section>
    <?php endif; ?>

    <section class="erasmus-call__instructions">
        <h2><?php esc_html_e( 'How to apply', 'Bobiwobie-core' ); ?></h2>
        <?php if ( ! empty( $call['instructions'] ) ) : ?>
            <p><?php echo esc_html( $call['instructions'] ); ?></p>
        <?php endif; ?>

        <?php if ( 'open' === $call['status'] && ! empty( $call['apply_link'] ) ) : ?>
            <a class="erasmus-call__apply" href="<?php echo esc_url( $call['apply_link'] ); ?>">
                <?php esc_html_e( 'Apply now', 'Bobiwobie-core' ); ?>
            </a>
        <?php elseif ( 'past' === $call['status'] ) : ?>
            <p class="erasmus-call__closed"><?php esc_html_e( 'Applications are closed.', 'Bobiwobie-core' ); ?></p>
        <?php endif; ?>
    </section>
</article>