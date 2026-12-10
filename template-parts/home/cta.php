<?php
/**
 * Homepage inquiry / CTA section.
 *
 * @package Hikayat_Albun
 */
?>
<section class="home-inquiry" aria-labelledby="home-inquiry-title">
	<div class="container home-inquiry-inner">
		<div class="home-inquiry-copy">
			<p class="section-kicker home-inquiry-kicker"><?php esc_html_e( 'الشراكات والاستفسارات التجارية', 'hikayat-albun' ); ?></p>
			<h2 class="section-title" id="home-inquiry-title"><?php esc_html_e( 'البن اليمني المختص، من المنشأ إلى أسواق العالم', 'hikayat-albun' ); ?></h2>
			<p><?php esc_html_e( 'نتطلع إلى بناء شراكات تجارية مستدامة مع المستوردين والمحامص حول العالم.', 'hikayat-albun' ); ?></p>
		</div>
		<div class="home-inquiry-actions">
			<a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'تواصل معنا', 'hikayat-albun' ); ?></a>
			<a class="button button--outline home-inquiry-outline" href="mailto:info@cseyp.com">info@cseyp.com</a>
		</div>
	</div>
</section>
