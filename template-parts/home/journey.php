<?php
/**
 * Homepage journey / process section.
 *
 * @package Hikayat_Albun
 */
?>
<section class="home-section home-journey" aria-labelledby="home-journey-title">
	<div class="container">
		<header class="section-head section-head--row">
			<div>
				<p class="section-kicker"><?php esc_html_e( 'الرحلة', 'hikayat-albun' ); ?></p>
				<h2 class="section-title" id="home-journey-title"><?php esc_html_e( 'من البذرة إلى التصدير', 'hikayat-albun' ); ?></h2>
				<p class="section-copy"><?php esc_html_e( 'يتم الاعتناء بالبن بكل مراحله من الجني والتجفيف والتغليف.', 'hikayat-albun' ); ?></p>
			</div>
			<a class="button button--outline" href="<?php echo esc_url( hikayat_albun_page_url( 'journey' ) ); ?>"><?php esc_html_e( 'اكتشف المراحل', 'hikayat-albun' ); ?></a>
		</header>
		<figure class="home-journey-visual">
			<?php
			/*
			 * TODO: Replace temporary placeholder process-drying.webp (1200×750)
			 * with Coffee Story drying/processing photography before production.
			 * See docs/PLACEHOLDER-IMAGES.md
			 */
			?>
			<img
				src="<?php echo esc_url( get_theme_file_uri( 'assets/placeholders/process-drying.webp' ) ); ?>"
				alt="<?php esc_attr_e( 'تجفيف حبوب البن تحت الشمس — صورة مؤقتة للتصميم', 'hikayat-albun' ); ?>"
				width="1200"
				height="750"
				loading="lazy"
				decoding="async"
			>
		</figure>
		<ol class="home-journey-list">
			<li class="home-journey-step">
				<span class="home-journey-icon" aria-hidden="true">
					<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M12 34c4-7 9-12 14-15 5 3 10 8 14 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="26" cy="18" r="4" stroke="currentColor" stroke-width="2"/><path d="M18 22c2 1 4 1.5 6 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				</span>
				<span class="home-journey-num">١</span>
				<h3><?php esc_html_e( 'قطاف الثمار الناضجة', 'hikayat-albun' ); ?></h3>
				<p><?php esc_html_e( 'نختار حبات البن الحمراء الناضجة تماماً، لضمان محصول مناسب لمراحل المعالجة التالية.', 'hikayat-albun' ); ?></p>
			</li>
			<li class="home-journey-step">
				<span class="home-journey-icon" aria-hidden="true">
					<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><circle cx="24" cy="14" r="5" stroke="currentColor" stroke-width="2"/><path d="M10 34h28" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M14 34c1-4 4-7 10-7s9 3 10 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M18 28l2 6M24 26v8M30 28l-2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				</span>
				<span class="home-journey-num">٢</span>
				<h3><?php esc_html_e( 'التجفيف حسب المواصفات', 'hikayat-albun' ); ?></h3>
				<p><?php esc_html_e( 'تُفرد حبوب البن تحت أشعة الشمس باستخدام طرق تجفيف طبيعية تقليدية.', 'hikayat-albun' ); ?></p>
			</li>
			<li class="home-journey-step">
				<span class="home-journey-icon" aria-hidden="true">
					<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><rect x="12" y="18" width="24" height="16" rx="1.5" stroke="currentColor" stroke-width="2"/><path d="M12 24h24M20 18v16M28 18v16" stroke="currentColor" stroke-width="2"/><path d="M16 14h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				</span>
				<span class="home-journey-num">٣</span>
				<h3><?php esc_html_e( 'التغليف والتصدير', 'hikayat-albun' ); ?></h3>
				<p><?php esc_html_e( 'نستخدم مواد تغليف متخصصة للمساعدة في الحفاظ على نكهة البن ورائحته وجودته.', 'hikayat-albun' ); ?></p>
			</li>
		</ol>
	</div>
</section>
