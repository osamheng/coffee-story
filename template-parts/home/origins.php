<?php
/**
 * Homepage featured origins / products section (dynamic coffee_product query).
 *
 * @package Hikayat_Albun
 */

$origins_query   = hikayat_albun_query_featured_origins( 3 );
$archive_url     = get_post_type_archive_link( 'coffee_product' );
$archive_url     = $archive_url ? $archive_url : home_url( '/coffee/' );
$fallback_images = array(
	'assets/placeholders/origin-mutari-cherries.webp',
	'assets/placeholders/origin-haimi-cherries.webp',
	'assets/placeholders/origin-green-beans.webp',
);
$fallback_index  = 0;
?>
<section class="cs-origins" aria-labelledby="cs-origins-title">
	<div class="cs-origins__inner">
		<header class="cs-origins__head">
			<div>
				<p class="cs-origins__eyebrow"><?php esc_html_e( 'محاصيلنا', 'hikayat-albun' ); ?></p>
				<h2 id="cs-origins-title"><?php esc_html_e( 'من أرض اليمن، محاصيل استثنائية', 'hikayat-albun' ); ?></h2>
				<p class="cs-origins__intro"><?php esc_html_e( 'تشكيلة من محاصيل البن اليمني المختص، تعكس تنوع مناطق المنشأ وأصالة المذاق.', 'hikayat-albun' ); ?></p>
			</div>
			<a class="cs-origins__all" href="<?php echo esc_url( $archive_url ); ?>">
				<?php esc_html_e( 'جميع المحاصيل', 'hikayat-albun' ); ?>
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7M19 12H5"/></svg>
			</a>
		</header>

		<div class="cs-origins__grid">
			<?php if ( $origins_query->have_posts() ) : ?>
				<?php
				while ( $origins_query->have_posts() ) :
					$origins_query->the_post();
					$region = hikayat_albun_get_coffee_meta( get_the_ID(), 'region' );
					$desc   = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 22 );

					if ( has_post_thumbnail() ) {
						$image_html = get_the_post_thumbnail(
							get_the_ID(),
							'large',
							array(
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
					} else {
						/*
						 * TODO: Temporary homepage placeholders (replace with authentic Coffee Story photography).
						 * origin-mutari-cherries.webp 1200×750 | origin-haimi-cherries.webp 1200×750 | origin-green-beans.webp 960×600
						 */
						$fallback_path = $fallback_images[ $fallback_index % count( $fallback_images ) ];
						$fallback_index++;
						$image_html    = sprintf(
							'<img src="%1$s" alt="%2$s" width="1200" height="750" loading="lazy" decoding="async">',
							esc_url( get_theme_file_uri( $fallback_path ) ),
							esc_attr( get_the_title() )
						);
					}
					?>
					<article <?php post_class( 'cs-origins__card' ); ?>>
						<div class="cs-origins__media">
							<?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped WP thumbnail / esc_url/esc_attr above. ?>
						</div>
						<div class="cs-origins__body">
							<?php if ( $region ) : ?>
								<div class="cs-origins__meta">
									<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
									<?php echo esc_html( $region ); ?>
								</div>
							<?php endif; ?>
							<h3><?php the_title(); ?></h3>
							<?php if ( $desc ) : ?>
								<p class="cs-origins__desc"><?php echo esc_html( $desc ); ?></p>
							<?php endif; ?>
							<a class="cs-origins__link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'اكتشف محصول %s', 'hikayat-albun' ), get_the_title() ) ); ?>">
								<?php esc_html_e( 'اكتشف المحصول', 'hikayat-albun' ); ?>
								<span class="cs-origins__arrow"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7M19 12H5"/></svg></span>
							</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			<?php else : ?>
				<article class="cs-origins__card">
					<div class="cs-origins__media">
						<img
							src="<?php echo esc_url( get_theme_file_uri( 'assets/placeholders/origin-green-beans.webp' ) ); ?>"
							alt="<?php esc_attr_e( 'محاصيل مختصة', 'hikayat-albun' ); ?>"
							width="960"
							height="600"
							loading="lazy"
							decoding="async"
						>
					</div>
					<div class="cs-origins__body">
						<div class="cs-origins__meta">
							<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
							<?php esc_html_e( 'محاصيل مختصة', 'hikayat-albun' ); ?>
						</div>
						<h3><?php esc_html_e( 'تنوع محاصيلنا', 'hikayat-albun' ); ?></h3>
						<p class="cs-origins__desc"><?php esc_html_e( 'اكتشف مجموعتنا من محاصيل البن اليمني المختص ومناطق زراعته المتنوعة.', 'hikayat-albun' ); ?></p>
						<a class="cs-origins__link" href="<?php echo esc_url( $archive_url ); ?>">
							<?php esc_html_e( 'عرض المحاصيل', 'hikayat-albun' ); ?>
							<span class="cs-origins__arrow"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7M19 12H5"/></svg></span>
						</a>
					</div>
				</article>
			<?php endif; ?>
		</div>
	</div>
</section>
