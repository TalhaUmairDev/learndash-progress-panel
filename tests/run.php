<?php
if ( PHP_SAPI !== 'cli' ) { exit; }
define( 'ABSPATH', __DIR__ );
function add_shortcode( $tag, $callback ) { $GLOBALS['render'] = $callback; }
function get_current_user_id() { return $GLOBALS['learner']; }
function get_permalink( $id = 0 ) { return "https://example.org/course/$id"; }
function wp_login_url( $url ) { return 'https://example.org/login'; }
function esc_url( $url ) { return $url; }
function esc_attr( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function esc_html( $text ) { return esc_attr( $text ); }
function shortcode_atts( $defaults, $args ) { return array_merge( $defaults, $args ); }
function absint( $id ) { return abs( (int) $id ); }
function get_post_status( $id ) { return 3 === $id ? 'draft' : 'publish'; }
function post_password_required( $id ) { return 4 === $id; }
function get_the_title( $id ) { return "Course <$id>"; }
function learndash_user_get_enrolled_courses( $user ) {
    if ( 7 !== $user ) { throw new RuntimeException( 'Unexpected account' ); }
    return [ 1, 2, 3, 4, 5 ];
}
function learndash_course_progress( $args ) {
    if ( 7 !== $args['user_id'] || ! $args['array'] ) { throw new RuntimeException( 'Bad request' ); }
    return [ 'percentage' => [ 1 => 105, 2 => 58, 5 => null ][ $args['course_id'] ] ];
}
require dirname( __DIR__ ) . '/learndash-progress-panel.php';
function check( $ok, $label ) {
    if ( ! $ok ) { throw new RuntimeException( $label ); }
    echo "PASS $label\n";
}
$learner = 0;
check( false !== strpos( $render( [] ), 'Sign in' ), 'Signed-out prompt' );
$learner = 7;
$html = $render( [ 'user_id' => 99 ] );
check( 3 === substr_count( $html, '<li>' ), 'Exclude protected courses and ignore user overrides' );
check( false !== strpos( $html, '100%' ), 'Cap completion' );
check( false !== strpos( $html, 'Progress unavailable' ), 'Missing progress' );
check( false !== strpos( $html, 'Course &lt;2&gt;' ), 'Escape titles' );
$html = $render( [ 'limit' => 1, 'hide_completed' => 'yes' ] );
check( 1 === substr_count( $html, '<li>' ) && false !== strpos( $html, '58%' ), 'Filter before applying limit' );
