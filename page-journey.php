<?php
/**
 * Journey page template (slug: journey).
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content" class="journey-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<div class="editable-page-content journey-page-content entry-content">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
