 <?php

 if ( ! defined( 'ABSPATH' ) ) {
	die;
}



// plugin shortcode functionality
/*
 * @package    Rocket_books
 * @subpackage Rocket_books/includes
 * @author     Bisma <bismaiftikhar21@gmail.com>
*/

if ( ! class_exists('Rocket_Books_Shortcodes') ) {

      class Rocket_Books_Shortcodes {


      private $plugin_name;


      private $version;
              //    it will be all the css for all shortcodes
      protected $shortcode_css;


      public function __construct( $plugin_name, $version) {
         
            $this->plugin_name = $plugin_name;
            $this->version     = $version;

            $this->setup_hooks();
      }

      //setup action/filter hooks
      public function setup_hooks() {

          add_action( 'wp_enqueue_scripts', array( $this, 'register_style' ) );

          add_action( 'get_footer', array( $this, 'maybe_enqueue_scripts' ) ); 

      }

      // rRegister placeholder style
      public function register_style() {

          wp_register_style(
                 $this->plugin_name.'-shortcodes',
                 ROCKET_BOOKS_PLUGIN_URL . 'public/css/rocket-books-shortcodes.css'
            );

      }


          /*
            // shoortcode for booklists
      public function book_list($atts, $content) {

      $loop_args = array(
            'post_type'      => 'book',
            'posts_per_page' => 4,
      );
          
      $loop = new WP_Query($loop_args);

      ob_start();
               ?>
         <div class="cpt-cards three-column">
            <?php
            //start the loop
            while ($loop->have_posts() ) :
                  $loop->the_post();
	

		 include ROCKET_BOOKS_BASE_DIR . 'templates/archive/content-book.php'; 
             
             //end the loop 
            endwhile;

            //Restore original post
            wp_reset_postdata();
             ?>

               </div>

           <?php
           return ob_get_clean();
      }
                 */

           // shortcode for book list
           public function book_list( $atts = array(), $content = null ) {


      $atts = shortcode_atts(
            array(
                  'limit'   => get_option( 'posts_per_page' ),
                  'column'  => 3,
                  'bgcolor' => '',
                  'color'   => '',
                  'genre'   => ''
            ),
            $atts,
            'book_list'
      );




	$loop_args = array(
		'post_type'      => 'book',
		'posts_per_page' => $atts['limit'],
	);

      if(! empty( $atts['genre'])) {
            $loop_args['tax_query'] = array(
                  array(
                        'taxonomy' => 'genre',
                        'field'    => 'slug',
                        'terms'    => explode( ',' , $atts['genre']),    //unique,test
                  ),
            );
      }








	$loop = new WP_Query( $loop_args );

      $grid_column = rbr_get_column_class($atts['column']);


      //////////////////////////////color//////////////////////////////////////////
      // step 1: Register a placeholder stylesheet ~~
      // step 2: Build upo css
      $this->add_css_books_list( $atts );
    





	ob_start();

	?>


	<div class="books-grid cpt-shortcodes <?php echo sanitize_html_class($grid_column); ?>">

		<?php if ( $loop->have_posts() ) : ?>

			<?php while ( $loop->have_posts() ) : $loop->the_post(); ?>

				<?php
				include ROCKET_BOOKS_BASE_DIR . 'templates/archive/content-book.php';
				?>

			<?php endwhile; ?>

		<?php else : ?>

			<p>No books found</p>

		<?php endif; ?>

	</div>

	<?php

	wp_reset_postdata();

	return ob_get_clean();
            }

     

        // Add css for books_list shortcode

    public function add_css_books_list($atts) {

           $css = '';
           if( ! empty( $atts['bgcolor'] ) ) {
              $css .= ".books-grid.cpt-shortcodes .book-card{background-color:{$atts['bgcolor']};}";
           }
           if( ! empty( $atts['color'] ) ) {
             $css .= ".books-grid.cpt-shortcodes .book-card{color:{$atts['color']};}";  
           }

           $this->shortcode_css = $this->shortcode_css . $css;
       }

          // Enqueue Styles and scripts only if required

     public function maybe_enqueue_scripts() {
        if ( ! empty($this->shortcode_css)) {
                   
           // step 3: add css to placeholder style
           wp_add_inline_style(
            $this->plugin_name . '-shortcodes',
            $this->shortcode_css
           );
          // step 4: enqueue style
          wp_enqueue_style(
          $this->plugin_name . '-shortcodes'
          );


        }
     }


      }
}