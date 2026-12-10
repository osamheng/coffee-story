<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" sizes="214x233" href="<?php echo esc_url( get_theme_file_uri( 'assets/images/coffee-story-icon.png' ) ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'تجاوز إلى المحتوى', 'hikayat-albun' ); ?></a>
<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'حكاية بُن - الرئيسية', 'hikayat-albun' ); ?>">
			<img class="brand-image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/coffee-story-logo.png' ) ); ?>" alt="<?php esc_attr_e( 'حكاية بُن - Coffee Story', 'hikayat-albun' ); ?>" width="168" height="48">
		</a>
		<nav class="primary-navigation" id="primary-menu" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'hikayat-albun' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'hikayat_albun_menu_fallback',
					'menu_id'        => 'primary-menu-list',
				)
			);
			?>
		</nav>
		<div class="header-tools">
			<button class="lang-switch" type="button" data-lang-switch aria-label="Switch to English">EN</button>
			<a class="header-cta" href="<?php echo esc_url( hikayat_albun_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'تواصل بنا', 'hikayat-albun' ); ?></a>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e( 'فتح القائمة', 'hikayat-albun' ); ?>">
				<span class="menu-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="menu-toggle__label"><?php esc_html_e( 'القائمة', 'hikayat-albun' ); ?></span>
			</button>
		</div>
	</div>
</header>
<div class="nav-overlay" data-nav-overlay></div>
