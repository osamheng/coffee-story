<?php
/**
 * 404 template.
 *
 * @package Hikayat_Albun
 */

get_header();
?>
<main id="main-content">
	<section class="error-404">
		<div class="container">
			<p class="error-404__code" aria-hidden="true">404</p>
			<h1><?php esc_html_e( 'الصفحة غير موجودة', 'hikayat-albun' ); ?></h1>
			<p><?php esc_html_e( 'عذراً، لم نتمكن من العثور على الصفحة التي تبحث عنها. قد يكون الرابط قديماً أو أُزيل المحتوى.', 'hikayat-albun' ); ?></p>
			<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة إلى الصفحة الرئيسية', 'hikayat-albun' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
