<?php
// Individual call page. Receives $call (see erasmus_calls_get_call)
// Optional information is only printed when it exists.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="erasmus-call-details">

    <p class="erasmus-call-details__status erasmus-call-details__status--<?php echo esc_attr( $call['status'] ); ?>">
        <?php echo ( 'open' === $call['status'] ) ? esc_html__( 'This call is open', 'Bobiwobie-core' ) : esc_html__( 'This call is closed', 'Bobiwobie-core' ); ?>
    </p>

    <ul class="erasmus-call-details__facts">
        <?php if ( $call['destination'] ) : ?>
            <li><strong><?php esc_html_e( 'Destination:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['destination'] ); ?></li>
        <?php endif; ?>
        <?php if ( $call['places'] ) : ?>
            <li><strong><?php esc_html_e( 'Available places:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['places'] ); ?></li>
        <?php endif; ?>
        <?php if ( $call['deadline_txt'] ) : ?>
            <li><strong><?php esc_html_e( 'Deadline:', 'Bobiwobie-core' ); ?></strong> <?php echo esc_html( $call['deadline_txt'] ); ?></li>
        <?php endif; ?>
    </ul>

    <?php if ( $call['description'] ) : ?>
        <section class="erasmus-call-details__section">
            <h2><?php esc_html_e( 'Description', 'Bobiwobie-core' ); ?></h2>
            <?php echo $call['description']; // phpcs:ignore WordPress.Security.EscapeOutput -- already filtered by the_content ?>
        </section>
    <?php endif; ?>

    <?php if ( $call['requirements'] ) : ?>
        <section class="erasmus-call-details__section">
            <h2><?php esc_html_e( 'Eligibility requirements', 'Bobiwobie-core' ); ?></h2>
            <?php echo wp_kses_post( wpautop( $call['requirements'] ) ); ?>
        </section>
    <?php endif; ?>

    <?php if ( $call['grants'] ) : ?>
        <section class="erasmus-call-details__section">
            <h2><?php esc_html_e( 'Available grants', 'Bobiwobie-core' ); ?></h2>
            <?php echo wp_kses_post( wpautop( $call['grants'] ) ); ?>
        </section>
    <?php endif; ?>

    <?php if ( $call['apply_url'] || $call['docs_url'] ) : ?>
        <section class="erasmus-call-details__section erasmus-call-details__apply">
            <h2><?php esc_html_e( 'How to apply', 'Bobiwobie-core' ); ?></h2>
            <?php if ( $call['apply_url'] && 'open' === $call['status'] ) : ?>
                <a class="erasmus-call-details__button" href="<?php echo esc_url( $call['apply_url'] ); ?>"><?php esc_html_e( 'Apply now', 'Bobiwobie-core' ); ?></a>
            <?php endif; ?>
            <?php if ( $call['docs_url'] ) : ?>
                <a class="erasmus-call-details__link" href="<?php echo esc_url( $call['docs_url'] ); ?>"><?php esc_html_e( 'Required documents', 'Bobiwobie-core' ); ?></a>
            <?php endif; ?>
        </section>
    <?php endif; ?>

</div>