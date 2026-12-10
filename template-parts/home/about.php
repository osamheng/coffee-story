<?php
/**
 * Homepage about / intro section.
 *
 * @package Hikayat_Albun
 */
?>
<section class="home-section home-intro" aria-labelledby="home-intro-title">
	<div class="container home-intro-grid">
		<figure class="home-intro-media">
			<?php
			/*
			 * TODO: Replace temporary placeholder intro-coffee-harvest.webp (853×1067)
			 * with Coffee Story agriculture/harvest photography before production.
			 * See docs/PLACEHOLDER-IMAGES.md
			 */
			?>
			<img
				src="<?php echo esc_url( get_theme_file_uri( 'assets/placeholders/intro-coffee-harvest.webp' ) ); ?>"
				alt="<?php esc_attr_e( 'حصاد ثمار البن في المزرعة — صورة مؤقتة للتصميم', 'hikayat-albun' ); ?>"
				width="853"
				height="1067"
				loading="lazy"
				decoding="async"
			>
		</figure>
		<div class="home-intro-copy">
			<p class="section-kicker"><?php esc_html_e( 'من نحن', 'hikayat-albun' ); ?></p>
			<h2 class="section-title" id="home-intro-title"><?php esc_html_e( 'مؤسسة لإنتاج وتصدير البن اليمني المختص', 'hikayat-albun' ); ?></h2>
			<p class="home-intro-lead"><?php esc_html_e( 'مؤسسة حكاية بُن لإنتاج وتصدير البن اليمني المختص إلى أنحاء العالم، بالشراكة مع مزارعي البن اليمنيين.', 'hikayat-albun' ); ?></p>
			<p><?php esc_html_e( 'تُزرع حبوب البن اليمنية في بيئة طبيعية نظيفة، بعيداً عن المبيدات الحشرية والأسمدة الكيميائية، مما يضمن جودتها ونقاءها.', 'hikayat-albun' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( home_url( '/story/' ) ); ?>"><?php esc_html_e( 'المزيد عن حكايتنا', 'hikayat-albun' ); ?> <span aria-hidden="true">←</span></a>
		</div>
	</div>
</section>
