<?php

// allow oembeds in widgets
add_filter( 'widget_text', array( $wp_embed, 'run_shortcode' ), 8 );
add_filter( 'widget_text', array( $wp_embed, 'autoembed'), 8 );

function kr_register_genesis_widget_areas( $name, $count = 1 ) {

	$domain = sanitize_title( wp_get_theme() );
	
	$counter = 1;
	
	$id = sanitize_title( $name );
	
	if( $count == 1 ) {
		
		genesis_register_sidebar(
			array(
				'id'               => $id,
				'name'             => __( $name , $domain ),
				'description'      => __( $name . ' widget area.', $domain ),
				'_genesis_builtin' => true,
			)
		);
		
		return;

	}

	while ( $counter <= $count ) {
		genesis_register_sidebar(
			array(
				'id'               => sprintf( $id . '-%d', $counter ),
				'name'             => sprintf( __( $name . ' %d', $domain ), $counter ),
				'description'      => sprintf( __( $name . ' %d widget area.', $domain ), $counter ),
				'_genesis_builtin' => true,
			)
		);

		$counter++;
	}

}


//* Setup widget counts
function mg_count_widgets( $id ) {
	global $sidebars_widgets;

	if ( isset( $sidebars_widgets[ $id ] ) ) {
		return count( $sidebars_widgets[ $id ] );
	}

}

function mg_widget_area_class( $id ) {
	
	$count = mg_count_widgets( $id );

	$classes = array();
	
	return '';
	
	/*
	if( $count == 1 ) {
		$classes[]= 'large-12';
	} elseif( $count % 3 == 1 ) {
		$classes[]= 'large-4';
	} elseif( $count % 4 == 1 ) {
		$classes[]= 'large-3';
	} elseif( $count % 2 == 0 ) {
		$classes[]= 'large-6';
	} else {	
		$classes[]= 'large-6';
	}
	
	$classes[] = 'columns';
	*/
	
	$classes[] = 'row';
	
	return ' ' . implode( ' ', $classes );
	
}

//add_filter('widget_text', 'kr_widget_content_wrap');
function kr_widget_content_wrap($content) {
    $content = '<div class="widget-content">'.$content.'</div>';
    return $content;
}
