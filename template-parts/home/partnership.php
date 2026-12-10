<?php
/**
 * Homepage partnership / quality section.
 *
 * @package Hikayat_Albun
 */
?>
<section class="home-section home-section--cream home-partnership" aria-labelledby="home-partnership-title">
	<div class="container home-partnership-grid">
		<div class="home-partnership-copy">
			<p class="section-kicker"><?php esc_html_e( 'الجودة والشراكة', 'hikayat-albun' ); ?></p>
			<h2 class="section-title" id="home-partnership-title"><?php esc_html_e( 'شراكة مع المزارعين واهتمام بالجودة', 'hikayat-albun' ); ?></h2>
			<p class="home-partnership-lead"><?php esc_html_e( 'نعمل كشركاء مع مزارعي البن بما يضمن جودة عالية حسب مواصفات البن المختص.', 'hikayat-albun' ); ?></p>
			<p><?php esc_html_e( '١٠٠٪ بن يمني مختص، نعتني به من المزرعة إلى التصدير.', 'hikayat-albun' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( home_url( '/journey/' ) ); ?>"><?php esc_html_e( 'تعرّف على مسار الجودة', 'hikayat-albun' ); ?> <span aria-hidden="true">←</span></a>
		</div>
		<figure class="home-partnership-media">
			<?php
			/*
			 * TODO: Replace temporary placeholder partnership-harvest.webp (1400×932)
			 * with authentic Coffee Story farmer partnership photography before production.
			 * See docs/PLACEHOLDER-IMAGES.md
			 */
			?>
			<img
				src="<?php echo esc_url( get_theme_file_uri( 'assets/placeholders/partnership-harvest.webp' ) ); ?>"
				alt="<?php esc_attr_e( 'حصاد ثمار البن في المزرعة — صورة مؤقتة للتصميم وليست تصويراً لمزارع مؤسسة حكاية بُن', 'hikayat-albun' ); ?>"
				width="1400"
				height="932"
				loading="lazy"
				decoding="async"
			>
		</figure>
	</div>
</section>
