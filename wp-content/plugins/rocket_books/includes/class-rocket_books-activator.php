<?php


if ( ! defined( 'ABSPATH' ) ) {
	die;
}
/**
 * Fired during plugin activation
 *
 * @link       https://booskills.com/bisma
 * @since      1.0.0
 *
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 * @author     Bisma <bismaiftikhar21@gmail.com>
 */


if(!class_exists('Rocket_books_Activator')):
class Rocket_books_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	
	public static function activate() {

	require_once ROCKET_BOOKS_BASE_DIR . 'includes/class-rocket_books-post-types.php';

	// register CPT

	$plugin_post_type = new Rocket_books_Post_Types(ROCKET_BOOKS_NAME, ROCKET_BOOKS_VERSION);

	$plugin_post_type->init();


	// flush Permalinks
        flush_rewrite_rules();
	}

}
endif;