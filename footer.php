<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-about">
				<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/coffee-story-logo.png' ) ); ?>" alt="<?php esc_attr_e( 'حكاية بُن - Coffee Story', 'hikayat-albun' ); ?>" width="120" height="48">
				</a>
				<p class="footer-about__text"><?php esc_html_e( 'مؤسسة يمنية متخصصة في إنتاج وتصدير البن اليمني المختص، بالشراكة مع المزارعين من البذرة حتى الوصول إلى العالم.', 'hikayat-albun' ); ?></p>
				<p class="footer-tagline"><?php esc_html_e( 'لكل حبة بُن حكاية', 'hikayat-albun' ); ?></p>
				<ul class="footer-social" aria-label="<?php esc_attr_e( 'وسائل التواصل الاجتماعي', 'hikayat-albun' ); ?>">
					<li>
						<a href="https://www.facebook.com/cseyp1" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'فيسبوك', 'hikayat-albun' ); ?>">
							<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M14 9h3V6h-3c-1.7 0-3 1.3-3 3v2H8v3h3v7h3v-7h3l1-3h-4V9c0-.6.4-1 1-1z"/></svg>
						</a>
					</li>
					<li>
						<a href="https://www.instagram.com/cseyp1" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'إنستجرام', 'hikayat-albun' ); ?>">
							<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm10 2H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm-5 3.5A3.5 3.5 0 1 1 8.5 12 3.5 3.5 0 0 1 12 8.5zm0 2A1.5 1.5 0 1 0 13.5 12 1.5 1.5 0 0 0 12 10.5zM17.2 6.8a1 1 0 1 1-1 1 1 1 0 0 1 1-1z"/></svg>
						</a>
					</li>
					<li>
						<a href="https://x.com/cseyp1" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'إكس', 'hikayat-albun' ); ?>">
							<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M4 4l6.7 8.4L4.4 20H7l4.6-5.5L16.8 20H20l-6.9-8.7L19.4 4H17l-4.3 5.1L8.2 4z"/></svg>
						</a>
					</li>
					<li>
						<a href="https://wa.me/967774841698" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'واتساب', 'hikayat-albun' ); ?>">
							<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M12 3.2A8.3 8.3 0 0 0 5.1 15.7L4 20l4.4-1.1A8.3 8.3 0 1 0 12 3.2zm0 15.1c-1.3 0-2.5-.3-3.6-.9l-.3-.2-2.6.7.7-2.5-.2-.3a6.6 6.6 0 1 1 6 3.2zm3.6-4.9c-.2-.1-1.2-.6-1.4-.7s-.3-.1-.5.1-.5.7-.7.8-.3.2-.5.1a5.4 5.4 0 0 1-1.6-1 5.8 5.8 0 0 1-1.1-1.4c-.1-.2 0-.3.1-.5l.4-.4c.1-.2.1-.3 0-.5l-.7-1.6c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.5.1-.7.3s-1 1-1 2.4 1 2.8 1.2 3a8.4 8.4 0 0 0 3.3 2.7c.4.2.8.3 1.1.4.5.2.9.1 1.2.1.4-.1 1.2-.5 1.4-1s.2-.9.1-1-.2-.2-.4-.3z"/></svg>
						</a>
					</li>
				</ul>
			</div>
			<div class="footer-links">
				<h3><?php esc_html_e( 'روابط سريعة', 'hikayat-albun' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => 'hikayat_albun_menu_fallback',
					)
				);
				?>
			</div>
			<div class="footer-journey">
				<h3><?php esc_html_e( 'رحلة البن والمنتجات', 'hikayat-albun' ); ?></h3>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/journey/' ) ); ?>"><?php esc_html_e( 'من البذرة إلى التصدير', 'hikayat-albun' ); ?></a></li>
					<li><a href="<?php echo esc_url( hikayat_albun_page_url( 'coffee' ) ); ?>"><?php esc_html_e( 'منتجاتنا', 'hikayat-albun' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/bun-mutari/' ) ); ?>"><?php esc_html_e( 'البن المطري', 'hikayat-albun' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/bun-haimi/' ) ); ?>"><?php esc_html_e( 'البن الحيمي', 'hikayat-albun' ); ?></a></li>
				</ul>
			</div>
			<div class="footer-contact">
				<h3><?php esc_html_e( 'معلومات التواصل', 'hikayat-albun' ); ?></h3>
				<div class="footer-contact-list">
					<address>
						<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
						<?php esc_html_e( 'صنعاء – شارع بغداد – جوار اللجنة العليا للانتخابات', 'hikayat-albun' ); ?>
					</address>
					<a href="tel:+967774841698">
						<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5l1.5-2 4 1.5v3a2 2 0 0 1-2 2A15.5 15.5 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg>
						00967774841698
					</a>
					<a href="mailto:info@cseyp.com">
						<svg width="17" height="17" viewBox="0 0 24 24" focusable="false" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4.5 7.5 7.5 6 7.5-6"/></svg>
						info@cseyp.com
					</a>
				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<div class="footer-policies">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'سياسة الخصوصية', 'hikayat-albun' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'الشروط والأحكام', 'hikayat-albun' ); ?></a>
			</div>
			<div><?php echo esc_html( sprintf( __( '© %1$s مؤسسة حكاية بُن - جميع الحقوق محفوظة.', 'hikayat-albun' ), gmdate( 'Y' ) ) ); ?></div>
		</div>
	</div>
</footer>
<button class="back-to-top" type="button" data-back-to-top aria-label="<?php esc_attr_e( 'العودة للأعلى', 'hikayat-albun' ); ?>">
	<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5"/><path d="m6 11 6-6 6 6"/></svg>
</button>
<?php wp_footer(); ?>
</body>
</html>
