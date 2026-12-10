<?php
/**
 * Homepage hero section.
 *
 * @package Hikayat_Albun
 */
?>
<section class="hero" aria-label="<?php esc_attr_e( 'مقدمة حكاية بُن', 'hikayat-albun' ); ?>">
	<div class="hero-media" aria-hidden="true">
		<?php
		/*
		 * TODO: Replace temporary placeholder hero-coffee-cherries.webp (1800×1200)
		 * with official Coffee Story harvest/origin photography before production.
		 * See docs/PLACEHOLDER-IMAGES.md
		 */
		?>
		<img
			class="hero-image"
			src="<?php echo esc_url( get_theme_file_uri( 'assets/placeholders/hero-coffee-cherries.webp' ) ); ?>"
			alt=""
			width="1800"
			height="1200"
			decoding="async"
			fetchpriority="high"
		>
	</div>
	<div class="container hero-inner">
		<div class="hero-content">
			<p class="hero-eyebrow"><?php esc_html_e( 'بن يمني مختص • أصالة المنشأ', 'hikayat-albun' ); ?></p>
			<h1><?php esc_html_e( 'لكل حبة بُن حكاية', 'hikayat-albun' ); ?></h1>
			<p class="hero-lead"><?php esc_html_e( 'من مزارع اليمن إلى العالم، ننتج ونصدر البن اليمني المختص، بالشراكة مع المزارعين وباهتمام يمتد من الزراعة حتى التصدير.', 'hikayat-albun' ); ?></p>
			<div class="hero-actions">
				<a class="button" href="<?php echo esc_url( hikayat_albun_page_url( 'coffee' ) ); ?>"><?php esc_html_e( 'اكتشف محاصيلنا', 'hikayat-albun' ); ?></a>
				<a class="button button--outline" href="<?php echo esc_url( home_url( '/story/' ) ); ?>"><?php esc_html_e( 'تعرّف على حكايتنا', 'hikayat-albun' ); ?></a>
			</div>
		</div>
	</div>
</section>
