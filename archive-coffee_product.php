<?php
/**
 * Archive template for coffee_product (محاصيل البُن).
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content" class="coffee-page">
	<section class="page-hero">
		<div class="container">
			<h1><?php esc_html_e( 'منتجاتنا', 'hikayat-albun' ); ?></h1>
		</div>
	</section>

	<div class="editable-page-content coffee-page-content">
		<p class="section-copy wp-block-paragraph">
			<?php esc_html_e( 'منتجاتنا نافذة على ثقافة اليمن وتراثه العريق. ننتج ونصدر أنواعاً متنوعة من البن اليمني، ونعتني بتجهيزها للحفاظ على جودتها.', 'hikayat-albun' ); ?>
		</p>

		<?php if ( have_posts() ) : ?>
			<div class="coffee-list">
				<?php
				while ( have_posts() ) :
					the_post();
					$region   = hikayat_albun_get_coffee_meta( get_the_ID(), 'region' );
					$type     = hikayat_albun_get_coffee_meta( get_the_ID(), 'type' );
					$drying   = hikayat_albun_get_coffee_meta( get_the_ID(), 'drying' );
					$altitude = hikayat_albun_get_coffee_meta( get_the_ID(), 'altitude' );
					$desc     = has_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() );
					?>
					<article <?php post_class( 'coffee-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="coffee-card-image">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
								</a>
							</figure>
						<?php else : ?>
							<figure class="coffee-card-image">
								<a href="<?php the_permalink(); ?>">
									<img
										src="<?php echo esc_url( get_theme_file_uri( 'assets/images/green-coffee-beans.webp' ) ); ?>"
										alt="<?php the_title_attribute(); ?>"
										loading="lazy"
										decoding="async"
									>
								</a>
							</figure>
						<?php endif; ?>

						<div class="coffee-card-content">
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ( $region ) : ?>
								<p class="coffee-region"><?php echo esc_html( $region ); ?></p>
							<?php endif; ?>
							<?php if ( $desc ) : ?>
								<p class="coffee-description"><?php echo esc_html( $desc ); ?></p>
							<?php endif; ?>

							<ul class="coffee-specs">
								<?php if ( $type ) : ?>
									<li><?php echo esc_html( sprintf( /* translators: %s: coffee type */ __( 'النوع: %s', 'hikayat-albun' ), $type ) ); ?></li>
								<?php endif; ?>
								<?php if ( $drying ) : ?>
									<li><?php echo esc_html( sprintf( /* translators: %s: drying method */ __( 'طريقة التجفيف: %s', 'hikayat-albun' ), $drying ) ); ?></li>
								<?php endif; ?>
								<?php if ( $altitude ) : ?>
									<li><?php echo esc_html( sprintf( /* translators: %s: altitude */ __( 'الارتفاع (م): %s', 'hikayat-albun' ), $altitude ) ); ?></li>
								<?php endif; ?>
								<?php if ( $region ) : ?>
									<li><?php echo esc_html( sprintf( /* translators: %s: region */ __( 'المنطقة: %s', 'hikayat-albun' ), $region ) ); ?></li>
								<?php endif; ?>
							</ul>

							<p class="coffee-order">
								<a class="button" href="<?php echo esc_url( hikayat_albun_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'اطلب المنتج', 'hikayat-albun' ); ?></a>
							</p>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>
		<?php else : ?>
			<p class="section-copy"><?php esc_html_e( 'ستُعرض محاصيل البن هنا بعد إضافتها من لوحة التحكم.', 'hikayat-albun' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
