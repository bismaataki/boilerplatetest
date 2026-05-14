<?php

if ( ! defined( 'ABSPATH' ) ) {
	die;
}



/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://booskills.com/bisma
 * @since      1.0.0
 *
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 * @author     Bisma <bismaiftikhar21@gmail.com>
 */

if(!class_exists('Rocket_books')):
class Rocket_books {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Rocket_books_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'ROCKET_BOOKS_VERSION' ) ) {
			$this->version = ROCKET_BOOKS_VERSION;
		} else {
			$this->version = '1.0.0';
		}

       if ( defined( 'ROCKET_BOOKS_NAME' ) ) {
			$this->plugin_name = ROCKET_BOOKS_NAME;
		} else {
			$this->plugin_name = 'rocket_books';
		}



		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();

		$this->define_post_type_hooks();
        $this->define_shortcode_hooks();

		$this->define_widgets_hooks();

       //////////////////////////////////////////////////
        

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Rocket_books_Loader. Orchestrates the hooks of the plugin.
	 * - Rocket_books_i18n. Defines internationalization functionality.
	 * - Rocket_books_Admin. Defines all hooks for the admin area.
	 * - Rocket_books_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

         //the class holding methods that are shared accross all Classes
	    require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rocket_books-global.php';

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rocket_books-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rocket_books-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-rocket_books-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-rocket_books-public.php';

		// helper functions
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/helper-functions.php';

     ///////////////////////////////////////////////////////////////////////////////////////
		/**
		 * The class responsible for defining all actions for registering custom post type
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rocket_books-post-types.php';

		/**
		 * The class responsible for defining all shortcode related functionality
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rocket_books-shortcodes.php';


        /**
		 * The class responsible for defining all widgets related functionality
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rocket_books-widgets.php';



		$this->loader = new Rocket_books_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Rocket_books_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new Rocket_books_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new Rocket_books_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

      /*
		//Adding plugin admin menu
		$this->loader->add_action(
			'admin_menu', 
			$plugin_admin,
			'add_admin_menu' );


	    //hooks for admin_init
		$this->loader->add_action(
			'admin_init', 
			$plugin_admin,
			'admin_init' 
			);

			//hooks for plugin_action_links
		$this->loader->add_action(
			'plugin_action_links_'. plugin_basename( ROCKET_BOOKS_BASE_FILE ), 
			$plugin_admin,
			'add_plugin_action_links' 
			);
     */


         //Adding plugin admin menu
		$this->loader->add_action(
			'admin_menu', 
			$plugin_admin,
			'plugin_menu_settings_using_helper' );


	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Rocket_books_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

		//////////////////////////////////////////////////////////////////////////////////////////
		//Method 1 CPT
		// 1-
	  //	$this->loader->add_action( 'init', $plugin_public, 'register_book_post_type' );
		// 2-
	  //	$this->loader->add_action( 'init', $plugin_public, 'register_taxonomy_genre' );


	  }

	   /**
	   * Run the loader to execute all of the hooks with WordPress.
	   *
	   * @since    1.0.0
	   */
	  public function run() {
		$this->loader->run();
	  }

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Rocket_books_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}


    ////////////////////////////////////////////////////
    // 3- 
    // defining all action and filter hook for registering CPT

    public function define_post_type_hooks(){

	  $plugin_post_types = new Rocket_books_Post_Types($this->get_plugin_name(), $this->get_version());

      $this->loader->add_action( 'init', $plugin_post_types , 'init' );

	  $this->loader->add_filter( 'the_content', $plugin_post_types , 'content_single_book' );

	  $this->loader->add_filter( 'single_template', $plugin_post_types , 'single_template_book' );

	  $this->loader->add_filter( 'archive_template', $plugin_post_types , 'archive_template_book' );



	    // $this->loader->add_action( 'add_meta_boxes_book', $plugin_post_types , 'register_metabox_book' , 10, 1 );

        //THESE load all post types
	   // $this->loader->add_action( 'do_meta_boxes', $plugin_post_types , 'register_metabox_book' , 10, 1 );
	 

	   // $this->loader->add_action( 'add_meta_boxes', $plugin_post_types , 'register_metabox_book' , 10, 2 );



       // Save metabox for CPT : book
	    $this->loader->add_action( 'save_post_book', $plugin_post_types , 'metabox_save_book' , 10, 3 );


  }




   //  define all SHORCODES for the plugin
    public function define_shortcode_hooks(){  


	   $plugin_shortcodes = new Rocket_Books_Shortcodes(
		     $this->get_plugin_name(),
			 $this->get_version()
	   );

       // adding shortcode
	    add_shortcode( 'book_list', array($plugin_shortcodes, 'book_list'));
   }




    // Controlling Widgets functionality for our plugin

     public function define_widgets_hooks() {

	       $plugin_widgets = new Rocket_Books_Widgets(
			    $this->get_plugin_name(),
				$this->get_version()
		   );

		   $this->loader->add_action('widgets_init', $plugin_widgets, 'register_widgets');
	 }


	
}
endif;