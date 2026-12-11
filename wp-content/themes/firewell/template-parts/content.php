<?php
/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Firewell
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
			if ( is_single() ) {
				the_title( '<h1 class="entry-title">', '</h1>' );
			} else {
				the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			}

		if ( 'post' === get_post_type() ) : 
		
		
		?>
		<div class="entry-meta">
			<?php firewell_posted_on(); ?>

			<?php 

			/* translators: used between list items, there is a space after the comma */
		$categories_list = get_the_category_list( esc_html__( ', ', 'firewell' ) );
		if ( $categories_list && firewell_categorized_blog() ) {
			printf( '<span class="cat-links">' . esc_html__( '%1$s', 'firewell' ) . '</span>', $categories_list ); // WPCS: XSS OK.
		}

			?>

			<?php 

			/* translators: used between list items, there is a space after the comma */
		$tags_list = get_the_tag_list( '', esc_html__( ', ', 'firewell' ) );
		if ( $tags_list ) {
						printf( '<span class="tags-links">' . esc_html__( '%1$s', 'firewell' ) . '</span>', $tags_list ); // WPCS: XSS OK.
		}

			?>

		</div><!-- .entry-meta -->
		<?php
		
		if( is_single() ) {
			the_post_thumbnail( 'large' );
		}
		
		endif; ?>
	</header><!-- .entry-header -->

	<div class="entry-content">
		<?php
		// add event details
		if( is_single() ) {
			
			//the_post_thumbnail( 'large' );
			
			the_content();
			
			$event_link = get_post_meta( get_the_ID(), 'event_link', true );
			if( $event_link ) {
				printf( '<p><a href="%s" class="event-details">' . esc_html__( 'Event Details', 'firewell' ) . '</a></p>', $event_link );
			}
		}
		else {
			
			$thumbnail = sprintf( '<a href="%s">%s</a>', get_permalink(), get_the_post_thumbnail( get_the_ID(), 'medium', '' ) );
			$excerpt = firewell_excerpt();
			printf( '%s<div class="excerpt">%s</div>', $thumbnail, $excerpt );	
		}
			

		wp_link_pages( array(
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'firewell' ),
			'after'  => '</div>',
		) );
		?>
	</div><!-- .entry-content -->
	
	<?php
	// view all and social share
	$posts_page_id = get_option( 'page_for_posts');
	$archive_link = get_permalink( $posts_page_id );
	$share = addtoany_share_icons();
	
	if( is_single() )
		printf( '<div class="posts-footer"><a href="%s">%s</a>%s</div>', 
        $archive_link, __( 'View All News & Upcoming Events', 'firewell' ), $share );
	?>

	<footer class="entry-footer">
		<?php //firewell_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-## -->
