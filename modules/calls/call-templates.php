<?php
/**
 * Individual call information and data helper.
 *
 * Task 1.5 (Farhan) + supports 1.6 (call-details.php) and 1.7 (call-card.php).
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get all structured fields for one Erasmus+ call.
 */
function erasmus_calls_get_data( $post_id = null ) {
    $post_id  = $post_id ? $post_id : get_the_ID();
    $deadline = get_post_meta( $post_id, 'application_deadline', true ); // YYYY-MM-DD

    // Open if deadline is today or later, past if already passed
    $status = 'open';
    if ( $deadline && strtotime( $deadline ) < strtotime( 'today' ) ) {
        $status = 'past';
    }

    return array(
        'audience'     => get_post_meta( $post_id, 'call_audience', true ) ?: 'student', // student or teacher
        'status'       => $status,                                                      // open or past
        'title'        => get_the_title( $post_id ),
        'description'  => get_the_content( null, false, $post_id ),
        'image'        => get_the_post_thumbnail_url( $post_id, 'large' ) ?: '',
        'grants'       => get_post_meta( $post_id, 'available_grants', true ),
        'programme'    => get_post_meta( $post_id, 'programme', true ),
        'deadline'     => $deadline,
        'location'     => get_post_meta( $post_id, 'location', true ),
        'requirements' => get_post_meta( $post_id, 'requirements', true ),
        'conference'   => get_post_meta( $post_id, 'conference_details', true ),
        'instructions' => get_post_meta( $post_id, 'application_instructions', true ),
        'link'         => get_permalink( $post_id ),
        'apply_link'   => get_post_meta( $post_id, 'application_link', true ),
    );
}