<?php


if ( ! defined( 'ABSPATH' ) ) {
	die;
}


/**
 * Controlling all the widgets for plugin
 * 
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 * @author     Bisma <bismaiftikhar21@gmail.com>
 * 
 */

 if (! class_exists('Rocket_Books_Widgets')) {

        class Rocket_Books_Widgets {


        private $plugin_name;


        private $version;




        public function __construct($plugin_name, $version) {
            
            $this->plugin_name = $plugin_name;
            $this->version     = $version;
         
        }
      


   


// Register Widgets for plugin

    public function register_widgets() {

         require_once ROCKET_BOOKS_BASE_DIR . 'includes/widgets/class-rocket-books-widgets-books-list.php';

         register_widget( 'Rocket_Books_Widget_Books_List' );

    }




  }
 }


 
?>