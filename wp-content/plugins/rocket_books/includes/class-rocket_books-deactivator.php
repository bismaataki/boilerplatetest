<?php

if ( ! defined( 'ABSPATH' ) ) {
	die;
}


/**
 * Fired during plugin deactivation
 *
 * @link       https://booskills.com/bisma
 * @since      1.0.0
 *
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 * @author     Bisma <bismaiftikhar21@gmail.com>
 */

if(!class_exists('Rocket_books_Deactivator')):
class Rocket_books_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
 
	// UN register CPT

	unregister_post_type('book');

	// UN register Taxonomy
	unregister_taxonomy('genre');

	// flush rewrite rule
	flush_rewrite_rules();



	}

}
endif;