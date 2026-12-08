<?php
/**
 * Fresh Consultant functions and definitions.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.0.0' );
define( 'FC_DIR', get_template_directory() );
define( 'FC_URI', get_template_directory_uri() );

require_once FC_DIR . '/inc/setup.php';
require_once FC_DIR . '/inc/template-tags.php';
require_once FC_DIR . '/inc/post-types.php';
require_once FC_DIR . '/inc/meta-boxes.php';
require_once FC_DIR . '/inc/customizer.php';
require_once FC_DIR . '/inc/forms.php';
require_once FC_DIR . '/inc/demo-content.php';
