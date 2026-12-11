<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Firewell
 */

?>

<section class="no-results not-found">
	<header class="page-header">
		<h4><?php esc_html_e( 'No posts found', 'firewell' ); ?></h4>
	</header><!-- .page-header -->

	<div class="page-content">

		<form role="search" method="get" class="page-search-form" action="<?php echo home_url( '/' ); ?>">
            <label>
                <span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'firewell' ); ?></span>
                <input type="search" class="search-field" placeholder="<?php esc_html_e( 'Search...', 'firewell' ); ?>" value="" name="s" title="<?php esc_html_e( 'Search for:', 'firewell' ); ?>" />
            </label>
            <input type="submit" class="search-submit" value="<?php esc_html_e( 'Search', 'firewell' ); ?>" />
        </form>
		
	</div><!-- .page-content -->
</section><!-- .no-results -->
