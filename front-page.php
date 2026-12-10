<?php
/**
 * Front page template — assembled from template-parts/home/.
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/values' );
	get_template_part( 'template-parts/home/about' );
	get_template_part( 'template-parts/home/origins' );
	get_template_part( 'template-parts/home/journey' );
	get_template_part( 'template-parts/home/partnership' );
	get_template_part( 'template-parts/home/journal' );
	get_template_part( 'template-parts/home/cta' );
	?>
</main>
<?php
get_footer();
