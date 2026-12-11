<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Firewell
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			<section class="error-404 not-found">
				<header class="page-header">
					<h1 class="page-title"><?php esc_html_e( 'Sorry, that page can’t be found.', 'firewell' ); ?></h1>
				</header><!-- .page-header -->

				<div class="page-content">
					<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'firewell' ); ?></p>
                    
               
	                    <form role="search" method="get" class="page-search-form" action="<?php echo home_url( '/' ); ?>">
	                        <label>
	                            <span class="screen-reader-text">Search for:</span>
	                            <input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search...', 'firewell' ); ?>" value="<?php echo esc_attr( $search ); ?>" name="s" title="Search for:" />
	                        </label>
	                        <input type="submit" class="search-submit" value="<?php esc_attr_e( 'Search', 'firewell' ); ?>" />
	                    </form>


	             
						
				</div><!-- .page-content -->
			</section><!-- .error-404 -->

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();
