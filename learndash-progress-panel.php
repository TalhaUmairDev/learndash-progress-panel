<?php
/**
 * Plugin Name: Course Progress Panel for LearnDash
 * Description: Show a learner's courses and progress using [tud_course_panel].
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
namespace TalhaUmairDev\CoursePanel;
defined( 'ABSPATH' ) || exit;

function percentage( $data ): ?int {
    if ( ! is_array( $data ) || ! is_numeric( $data['percentage'] ?? null ) ) {
        return null;
    }
    return min( 100, max( 0, (int) $data['percentage'] ) );
}

function panel( $attributes ): string {
    $user = get_current_user_id();
    if ( ! $user ) {
        return sprintf( '<a href="%s">Sign in to view your courses</a>', esc_url( wp_login_url( get_permalink() ) ) );
    }
    if ( ! function_exists( 'learndash_user_get_enrolled_courses' ) || ! function_exists( 'learndash_course_progress' ) ) {
        return current_user_can( 'manage_options' ) ? '<p>Activate LearnDash to display this panel.</p>' : '';
    }

    $args = shortcode_atts( [ 'limit' => 6, 'hide_completed' => 'no' ], $attributes );
    $limit = max( 1, min( 24, (int) $args['limit'] ) );
    $items = [];
    foreach ( learndash_user_get_enrolled_courses( $user ) as $course ) {
        $id = absint( $course );
        if ( ! $id || 'publish' !== get_post_status( $id ) || post_password_required( $id ) ) {
            continue;
        }
        $value = percentage( learndash_course_progress( [
            'user_id' => $user, 'course_id' => $id, 'array' => true,
        ] ) );
        if ( 100 === $value && 'yes' === $args['hide_completed'] ) {
            continue;
        }
        $name = esc_html( get_the_title( $id ) );
        $meter = null === $value ? 'Progress unavailable' : sprintf(
            '<label><progress max="100" value="%1$d" aria-label="%2$s"></progress> %1$d%%</label>',
            $value, esc_attr( get_the_title( $id ) . ' progress' )
        );
        $items[] = sprintf( '<li><a href="%s">%s</a><br>%s</li>', esc_url( get_permalink( $id ) ), $name, $meter );
        if ( count( $items ) >= $limit ) {
            break;
        }
    }
    return $items ? '<ul class="tud-course-panel">' . implode( '', $items ) . '</ul>' : '<p>No matching courses to display.</p>';
}

add_shortcode( 'tud_course_panel', __NAMESPACE__ . '\\panel' );
