<?php
/**
 * Single Book Card Template
 */
?>

<article <?php post_class('book-cardd-widget'); ?>>

	<a href="<?php the_permalink(); ?>">

	

		<div class="book-entryy-image">

			<?php if ( has_post_thumbnail() ) : ?>

				<?php the_post_thumbnail('thumbnail'); ?>

			<?php endif; ?>

		</div>

		<div class="book-entryy-content">
	<h2 class="book-entryy-title">
			<?php the_title(); ?>
		</h2>


			<?php
			include ROCKET_BOOKS_BASE_DIR . 'templates/book-meta.php';
			?>

		</div>


	</a>

</article>