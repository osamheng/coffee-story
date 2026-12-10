<?php
/**
 * Template Name: صفحة التواصل
 * Contact page template with WordPress mail handler.
 *
 * @package Hikayat_Albun
 */

get_header();

$contact_status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
?>
<main id="main-content">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="content-section">
			<div class="container contact-grid">
				<aside class="contact-details entry-content">
					<?php
					$content = trim( get_the_content() );
					if ( '' !== $content ) {
						the_content();
					} else {
						?>
						<h2 class="wp-block-heading"><?php esc_html_e( 'بيانات التواصل', 'hikayat-albun' ); ?></h2>
						<p class="wp-block-paragraph"><?php esc_html_e( 'للاستفسارات حول البن اليمني المختص والتصدير والشراكات، يسعدنا تواصلكم.', 'hikayat-albun' ); ?></p>
						<p class="about-kicker wp-block-paragraph"><?php esc_html_e( 'العنوان', 'hikayat-albun' ); ?></p>
						<p class="wp-block-paragraph"><?php esc_html_e( 'صنعاء – شارع بغداد – جوار اللجنة العليا للانتخابات', 'hikayat-albun' ); ?></p>
						<p class="about-kicker wp-block-paragraph"><?php esc_html_e( 'تلفون', 'hikayat-albun' ); ?></p>
						<p class="wp-block-paragraph">
							<a href="tel:+967774841698">00967774841698</a><br>
							<a href="tel:+967783404028">00967783404028</a><br>
							<a href="tel:+967773004854">00967773004854</a>
						</p>
						<p class="about-kicker wp-block-paragraph"><?php esc_html_e( 'البريد الإلكتروني', 'hikayat-albun' ); ?></p>
						<p class="wp-block-paragraph"><a href="mailto:info@cseyp.com">info@cseyp.com</a></p>
						<p class="about-kicker wp-block-paragraph"><?php esc_html_e( 'تابعونا', 'hikayat-albun' ); ?></p>
						<p class="wp-block-paragraph">
							<a href="https://www.facebook.com/cseyp1" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'فيسبوك', 'hikayat-albun' ); ?></a>
							·
							<a href="https://www.instagram.com/cseyp1" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'إنستجرام', 'hikayat-albun' ); ?></a>
							·
							<a href="https://x.com/cseyp1" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'إكس', 'hikayat-albun' ); ?></a>
						</p>
						<?php
					}
					?>
				</aside>
				<div>
					<?php if ( 'success' === $contact_status ) : ?>
						<div class="form-notice" role="status"><?php esc_html_e( 'وصلتنا رسالتك، شكراً لتواصلك معنا.', 'hikayat-albun' ); ?></div>
					<?php elseif ( 'error' === $contact_status ) : ?>
						<div class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'لم نتمكن من إرسال الرسالة حالياً. يرجى المحاولة لاحقاً أو التواصل عبر البريد مباشرة.', 'hikayat-albun' ); ?></div>
					<?php elseif ( 'invalid' === $contact_status ) : ?>
						<div class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'يرجى إدخال الاسم والبريد الإلكتروني والموضوع والرسالة بشكل صحيح.', 'hikayat-albun' ); ?></div>
					<?php elseif ( 'nonce' === $contact_status ) : ?>
						<div class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'تعذر التحقق من الطلب. حدّث الصفحة ثم حاول مجدداً.', 'hikayat-albun' ); ?></div>
					<?php endif; ?>

					<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="coffee_contact">
						<?php wp_nonce_field( 'coffee_contact', 'coffee_contact_nonce' ); ?>

						<label for="contact-name"><?php esc_html_e( 'الاسم', 'hikayat-albun' ); ?></label>
						<input id="contact-name" name="contact_name" type="text" autocomplete="name" required>

						<label for="contact-email"><?php esc_html_e( 'البريد الإلكتروني', 'hikayat-albun' ); ?></label>
						<input id="contact-email" name="contact_email" type="email" autocomplete="email" required>

						<label for="contact-subject"><?php esc_html_e( 'الموضوع', 'hikayat-albun' ); ?></label>
						<input id="contact-subject" name="contact_subject" type="text" required>

						<label for="contact-message"><?php esc_html_e( 'رسالتك', 'hikayat-albun' ); ?></label>
						<textarea id="contact-message" name="contact_message" required></textarea>

						<button class="button" type="submit"><?php esc_html_e( 'إرسال الرسالة', 'hikayat-albun' ); ?></button>
					</form>
				</div>
			</div>
		</section>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
