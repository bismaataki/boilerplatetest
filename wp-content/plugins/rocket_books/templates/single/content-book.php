<?php 

/**
 * Template part for displaying single posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Astra
 * @since 1.0.0
 */

?>

<?php astra_entry_before(); ?>

<article
<?php
		echo wp_kses_post(
			astra_attr(
				'article-single',
				array(
					'id'    => 'post-' . get_the_id(),
					'class' => join( ' ', get_post_class('single-book-container') ),
				)
			)
		);
		?>
>

   <div class="book-meta-container">

          <div class="book-entry-img">
               <?php the_post_thumbnail(); ?>
          </div>

  
<?php
 include ROCKET_BOOKS_BASE_DIR . 'templates/book-meta.php';
?>



   </div>


<div class="book-entry-content">

		<h1 class="book-entry-title">
			<?php the_title(); ?>
		</h1>

		<?php 
		the_content(); ?>

	</div>

	<footer class="book-entry-footer">

		<!-- Footer content here -->

	</footer>

</article><!-- #post-## -->

<?php astra_entry_after(); ?>
