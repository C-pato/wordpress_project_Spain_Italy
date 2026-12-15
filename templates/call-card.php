<?php
// Reusable call card. Receives $call (see erasmus_calls_get_call)
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<article class="erasmus-call-card" data-audience="<?php echo esc_attr( $call['audience'] ); ?>" data-status="<?php echo esc_attr( $call['status'] ); ?>">

    <span class="erasmus-call-card__badge erasmus-call-card__badge--<?php echo esc_attr( $call['status'] ); ?>">
        <?php echo ( 'open' === $call['status'] ) ? esc_html__( 'Open', 'Bobiwobie-core' ) : esc_html__( 'Closed', 'Bobiwobie-core' ); ?>
    </span>

    <h3 class="erasmus-call-card__title"><?php echo esc_html( $call['title'] ); ?></h3>

    <ul class="erasmus-call-card__meta">
        <?php if ( $call['destination'] ) : ?>
            <li><strong><?php esc_html_e( 'Destination:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['destination'] ); ?></li>
        <?php endif; ?>
        <?php if ( $call['places'] ) : ?>
            <li><strong><?php esc_html_e( 'Places:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['places'] ); ?></li>
        <?php endif; ?>
        <?php if ( $call['deadline_txt'] ) : ?>
            <li><strong><?php esc_html_e( 'Deadline:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['deadline_txt'] ); ?></li>
        <?php endif; ?>
    </ul>

    <a class="erasmus-call-card__link" href="<?php echo esc_url( $call['permalink'] ); ?>"><?php esc_html_e( 'View call', 'Bobiwobie-core' ); ?></a>

</article>