<?php

namespace Directorist_Archive_Pagination_Hotfix;

use Directorist\ATBDP_Shortcode;
use Directorist\Directorist_Listings;

defined( 'ABSPATH' ) || exit;

final class Archive_Probe extends ATBDP_Shortcode {
    private $archives = [];

    public function __construct() {
        // The registered Directorist shortcode instance owns all hooks.
    }

    public function listing_archive( $atts ) {
        $this->archives[] = new Directorist_Listings( $atts );
        return '';
    }

    public function is_out_of_range( $paged ) {
        if ( ! $this->archives ) {
            return false;
        }

        foreach ( $this->archives as $listings ) {
            if ( ( $listings->logged_in_user_only && ! is_user_logged_in() )
                || ( $listings->redirect_page_url && wp_validate_redirect( $listings->redirect_page_url, '' ) ) ) {
                return false;
            }

            if ( ! $listings->show_pagination ) {
                continue;
            }

            $results = $listings->query_results;
            $current_page = (int) ( $results->current_page ?? 0 );
            $total_pages  = (int) ( $results->total_pages ?? 0 );

            if ( $current_page !== $paged || $listings->have_posts() || $paged <= $total_pages ) {
                return false;
            }
        }

        return true;
    }
}
