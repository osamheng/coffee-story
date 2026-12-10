<?php
/**
 * Single coffee product template.
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content" class="coffee-page">
	<?php
	while ( have_posts() ) :
		the_post();
		$region   = hikayat_albun_get_coffee_meta( get_the_ID(), 'region' );
		$type     = hikayat_albun_get_coffee_meta( get_the_ID(), 'type' );
		$drying   = hikayat_albun_get_coffee_meta( get_the_ID(), 'drying' );
		$altitude = hikayat_albun_get_coffee_meta( get_the_ID(), 'altitude' );
		?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
				<?php if ( $region ) : ?>
					<p><?php echo esc_html( $region ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<article <?php post_class( 'container single-article' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-featured"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>

				<ul class="coffee-specs">
					<?php if ( $type ) : ?>
						<li><?php echo esc_html( sprintf( __( 'النوع: %s', 'hikayat-albun' ), $type ) ); ?></li>
					<?php endif; ?>
					<?php if ( $drying ) : ?>
						<li><?php echo esc_html( sprintf( __( 'طريقة التجفيف: %s', 'hikayat-albun' ), $drying ) ); ?></li>
					<?php endif; ?>
					<?php if ( $altitude ) : ?>
						<li><?php echo esc_html( sprintf( __( 'الارتفاع (م): %s', 'hikayat-albun' ), $altitude ) ); ?></li>
					<?php endif; ?>
					<?php if ( $region ) : ?>
						<li><?php echo esc_html( sprintf( __( 'المنطقة: %s', 'hikayat-albun' ), $region ) ); ?></li>
					<?php endif; ?>
				</ul>

				<p class="coffee-order">
					<a class="button" href="<?php echo esc_url( hikayat_albun_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'اطلب المنتج', 'hikayat-albun' ); ?></a>
					<a class="button button--outline" href="<?php echo esc_url( get_post_type_archive_link( 'coffee_product' ) ); ?>"><?php esc_html_e( 'كل المحاصيل', 'hikayat-albun' ); ?></a>
				</p>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
