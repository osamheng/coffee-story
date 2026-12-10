<?php
/**
 * Products page template (slug: coffee).
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content" class="coffee-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<div class="editable-page-content coffee-page-content entry-content">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
