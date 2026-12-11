<?php
// parse attributes
function parse_data_attribute( $val, $groupby = ':', $separator = ', ' ) {
	
	if( is_array( $val ) ) {
		$t = array();
		foreach( $val as $k => $v ) {
			if( !empty( $v ) ) {
				$t[] = sprintf('%s%s"%s"', $k, $groupby, $v);
			}
		}
		
		return implode( $separator, $t );
	}
	else {
		return $val;	
	}
	
}