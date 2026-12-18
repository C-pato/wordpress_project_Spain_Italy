<?php
/**
 * Reusable call card template.
 *
 * Task 1.7 (Azan): reusable call card rendered inside each .erasmus-calls__list.
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Reuse $call if passed from a loop, otherwise load current post data
$call = ( isset( $call ) && is_array( $call ) ) ? $call : erasmus_calls_get_data( get_the_ID() );

$audience_label = ( 'teacher' === $call['audience'] )
    ? __( 'Teacher', 'Bobiwobie-core' )
    : __( 'Student', 'Bobiwobie-core' );

$status_label = ( 'past' === $call['status'] )
    ? __( 'Past', 'Bobiwobie-core' )
    : __( 'Open', 'Bobiwobie-core' );
?>

<article
    class="erasmus-call-card erasmus-call-card--<?php echo esc_attr( $call['audience'] ); ?> erasmus-call-card--<?php echo esc_attr( $call['status'] ); ?>"
    data-audience="<?php echo esc_attr( $call['audience'] ); ?>"
    data-status="<?php echo esc_attr( $call['status'] ); ?>"
>
    <p class="erasmus-call-card__meta">
        <?php echo esc_html( $audience_label . ' · ' . $status_label ); ?>
    </p>

    <h4 class="erasmus-call-card__title">
        <a href="<?php echo esc_url( $call['link'] ); ?>">
            <?php echo esc_html( $call['title'] ); ?>
        </a>
    </h4>

    <ul class="erasmus-call-card__info">
        <?php if ( ! empty( $call['location'] ) ) : ?>
            <li><strong><?php esc_html_e( 'Destination:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['location'] ); ?></li>
        <?php endif; ?>

        <?php if ( ! empty( $call['grants'] ) ) : ?>
            <li><strong><?php esc_html_e( 'Available grants:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['grants'] ); ?></li>
        <?php endif; ?>

        <?php if ( ! empty( $call['deadline'] ) ) : ?>
            <li><strong><?php esc_html_e( 'Deadline:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['deadline'] ); ?></li>
        <?php endif; ?>
    </ul>

    <a class="erasmus-call-card__link" href="<?php echo esc_url( $call['link'] ); ?>">
        <?php esc_html_e( 'View call details', 'Bobiwobie-core' ); ?>
    </a>
</article>