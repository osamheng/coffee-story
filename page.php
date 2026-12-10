<?php
/**
 * Default page template for standard WordPress pages.
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content" class="standard-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<article <?php post_class( 'editable-page-content entry-content' ); ?>>
			<?php the_content(); ?>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
