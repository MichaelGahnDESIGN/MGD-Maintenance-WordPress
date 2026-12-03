<?php
// Farbregel - eigene Dateien nur Schwarz/Weiss/Rot, bunt nur Hinweistafel
$root  = dirname( __DIR__ ) . '/mg-maintenance-studio';
$files = array_merge(
	glob( $root . '/assets/*.{css,js,svg}', GLOB_BRACE ),
	glob( $root . '/presets/*.json' ),
	glob( $root . '/includes/*.php' ),
	glob( $root . '/templates/*.php' )
);
// gelbe Warnbox
$hinweis = array( '#dba617', '#fcf9e8' );
$bad     = array();
foreach ( $files as $file ) {
	preg_match_all( '/#([0-9a-fA-F]{8}|[0-9a-fA-F]{6}|[0-9a-fA-F]{3})(?![0-9a-zA-Z_-])/', file_get_contents( $file ), $m );
	foreach ( $m[1] as $hex ) {
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$hex = strtolower( substr( $hex, 0, 6 ) );
		if ( in_array( '#' . $hex, $hinweis, true ) ) {
			continue;
		}
		list( $r, $g, $b ) = array_map( 'hexdec', str_split( $hex, 2 ) );
		$max    = max( $r, $g, $b );
		$spread = $max - min( $r, $g, $b );
		// Grau (leicht kühl ok)
		if ( $spread <= 14 ) {
			continue;
		}
		$hue = $max === $r ? 60 * fmod( ( $g - $b ) / $spread, 6 ) : ( $max === $g ? 60 * ( ( $b - $r ) / $spread + 2 ) : 60 * ( ( $r - $g ) / $spread + 4 ) );
		$hue = fmod( $hue + 360, 360 );
		if ( $hue > 8 && $hue < 345 ) {
			$bad[] = basename( $file ) . ' #' . $hex;
		}
	}
}
if ( $bad ) {
	fwrite( STDERR, "FAIL Farben ausserhalb Schwarz/Weiss/Rot:\n" . implode( "\n", array_unique( $bad ) ) . "\n" );
	exit( 1 );
}
echo "PASS Farben nur Schwarz, Weiss, Rot (+ Warnbox)\n";
