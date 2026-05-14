<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$archive_columns = get_option('rbr_archive_column');

$archive_columns = (!empty($archive_columns)) ? $archive_columns : 'column-two';

get_header();
?>

<div class="cpt-cards <?php echo sanitize_html_class( $archive_columns ) ?>">
	

	<?php if ( astra_page_layout() === 'left-sidebar' ) { ?>
		<?php get_sidebar(); ?>
		
	<?php } ?>

	<div id="primary" <?php astra_primary_class(); ?>>

		<?php astra_primary_content_top(); ?>

		<?php astra_archive_header(); ?>

		<div class="books-grid">

			<?php if ( have_posts() ) : ?>

				<?php while ( have_posts() ) : the_post(); ?>

					<?php
					include ROCKET_BOOKS_BASE_DIR . 'templates/archive/content-book.php';
					?>

				<?php endwhile; ?>

			<?php endif; ?>

		</div>

		<?php astra_pagination(); ?>

		<?php astra_primary_content_bottom(); ?>

	</div>

	<?php if ( astra_page_layout() === 'right-sidebar' ) { ?>
		<?php get_sidebar(); ?>
	<?php } ?>

</div>

<?php get_footer(); ?>