<?php
/**
 * Plugin Name: Directorist Archive Pagination Hotfix
 * Plugin URI: https://github.com/the-sohan/directorist-archive-pagination-hotfix
 * Description: Returns HTTP 404 for out-of-range Directorist category, location, and tag archive pages.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires Plugins: directorist
 * License: GPL-3.0-only
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

namespace Directorist_Archive_Pagination_Hotfix;

defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', __NAMESPACE__ . '\validate_archive_pagination', 5 );

function validate_archive_pagination() {
    $paged = absint( get_query_var( 'paged' ) );
    if ( $paged < 2 || ! is_page() || is_preview() || is_feed() || is_embed() || post_password_required()
        || ! class_exists( '\Directorist\ATBDP_Shortcode' ) || ! class_exists( '\Directorist\Directorist_Listings' ) ) {
        return;
    }

    global $wp, $wp_query, $shortcode_tags;

    $directorist_shortcode = \Directorist\ATBDP_Shortcode::$instance;
    if ( ! $directorist_shortcode || has_action( 'template_redirect', [ $directorist_shortcode, 'validate_taxonomy_archive_pagination' ] ) ) {
        return;
    }

    $matched_query = wp_parse_args( $wp->matched_query );
    foreach ( [ 'category', 'location', 'tag' ] as $type ) {
        $query_var = 'atbdp_' . $type;
        $term      = get_query_var( $query_var );
        $shortcode = 'directorist_' . $type;
        $method    = $type . '_archive';
        $callback  = [ $directorist_shortcode, $method ];

        if ( ! is_string( $term ) || '' === $term || ( $shortcode_tags[ $shortcode ] ?? null ) !== $callback ) {
            continue;
        }

        $page_id = directorist_get_page_id( $type );
        if ( ! isset( $matched_query[ $query_var ] ) && ( ! $page_id || ! is_page( $page_id ) ) ) {
            continue;
        }

        require_once __DIR__ . '/includes/class-archive-probe.php';

        $probe       = new Archive_Probe();
        $query       = $wp_query;
        $in_the_loop = $query->in_the_loop;

        // Use the actual shortcode settings, including blocks and content filters.
        $shortcode_tags[ $shortcode ] = [ $probe, $method ];
        $query->in_the_loop = true;
        $buffer_level = ob_get_level();
        ob_start();
        try {
            apply_filters( 'the_content', get_queried_object()->post_content );
        } finally {
            $shortcode_tags[ $shortcode ] = $callback;
            $query->in_the_loop           = $in_the_loop;
            while ( ob_get_level() > $buffer_level && ob_end_clean() ) {
                // Discard output produced during the archive check.
            }
        }

        if ( $probe->is_out_of_range( $paged ) ) {
            $query->set_404();
            status_header( 404 );
            nocache_headers();
            remove_action( 'template_redirect', 'redirect_canonical' );
        }

        return;
    }
}
