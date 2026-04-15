<?php
/**
 * PHPStan bootstrap file.
 *
 * @package ime-ready-taxonomy
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/wp/' );
}

if ( ! defined( 'WPINC' ) ) {
	define( 'WPINC', 'wp-includes' );
}

if ( ! defined( 'IRT_VERSION' ) ) {
	define( 'IRT_VERSION', 'phpstan' );
}
