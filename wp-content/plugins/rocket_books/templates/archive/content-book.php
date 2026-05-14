<?php
/**
 * Single Book Card Template
 */
?>

<article <?php post_class('book-card'); ?>>

	<a href="<?php the_permalink(); ?>">

		<h2 class="book-title">
			<?php the_title(); ?>
		</h2>

		<div class="book-image">

			<?php if ( has_post_thumbnail() ) : ?>

				<?php the_post_thumbnail('medium'); ?>

			<?php endif; ?>

		</div>

		<div class="book-entry-content">

			<?php
			include ROCKET_BOOKS_BASE_DIR . 'templates/book-meta.php';
			?>

		</div>

		<footer class="book-entry-footer">

			<?php
			edit_post_link(
				sprintf(
					__('Edit "%s"', 'astra'),
					get_the_title()
				)
			);
			?>

		</footer>

	</a>

</article>