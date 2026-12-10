<?php
/**
 * Theme setup and starter content.
 */

require_once get_template_directory() . '/inc/cpt-coffee.php';

function hikayat_albun_setup() {
	load_theme_textdomain( 'hikayat-albun', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية', 'hikayat-albun' ),
			'footer'  => __( 'روابط التذييل', 'hikayat-albun' ),
		)
	);
}
add_action( 'after_setup_theme', 'hikayat_albun_setup' );

function hikayat_albun_enqueue_assets() {
	wp_enqueue_style( 'hikayat-albun-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'hikayat-albun-site', get_template_directory_uri() . '/assets/js/site.js', array(), wp_get_theme()->get( 'Version' ), true );
	wp_script_add_data( 'hikayat-albun-site', 'strategy', 'defer' );
}
add_action( 'wp_enqueue_scripts', 'hikayat_albun_enqueue_assets' );

function hikayat_albun_menu_fallback() {
	$menu_pages = array(
		'story'   => __( 'من نحن', 'hikayat-albun' ),
		'coffee'  => __( 'منتجاتنا', 'hikayat-albun' ),
		'journey' => __( 'من البذرة إلى التصدير', 'hikayat-albun' ),
		'journal' => __( 'المدونة', 'hikayat-albun' ),
		'contact' => __( 'تواصل بنا', 'hikayat-albun' ),
	);
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'hikayat-albun' ) . '</a></li>';
	foreach ( $menu_pages as $slug => $label ) {
		echo '<li><a href="' . esc_url( hikayat_albun_page_url( $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function hikayat_albun_page_url( $slug ) {
	$slug = trim( (string) $slug, '/' );
	if ( 'coffee' === $slug ) {
		$archive = get_post_type_archive_link( 'coffee_product' );
		return $archive ? $archive : home_url( '/coffee/' );
	}

	$page = get_page_by_path( $slug, OBJECT, 'page' );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function hikayat_albun_seed_page( $title, $slug, $content = '' ) {
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $existing ) {
		return $existing->ID;
	}

	return wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);
}

function hikayat_albun_seed_post( $title, $slug, $excerpt, $content, $category_id ) {
	if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
		return;
	}
	wp_insert_post(
		array(
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_excerpt'  => $excerpt,
			'post_content'  => $content,
			'post_status'   => 'publish',
			'post_type'     => 'post',
			'post_category' => array( $category_id ),
		)
	);
}

function hikayat_albun_seed_content() {
	$starter_post = get_post( 1 );
	if ( $starter_post && 'post' === $starter_post->post_type && 'أهلاً بالعالم !' === $starter_post->post_title && false !== strpos( $starter_post->post_content, 'مرحباً بك في ووردبريس' ) ) {
		wp_trash_post( $starter_post->ID );
	}

	$home_id = hikayat_albun_seed_page( 'الرئيسية', 'home' );
	hikayat_albun_seed_page( 'من نحن', 'story' );
	// Products live under CPT archive /coffee/ — do not seed a conflicting page.
	hikayat_albun_resolve_coffee_slug_conflict();
	hikayat_albun_seed_page( 'من البذرة إلى التصدير', 'journey' );
	$journal_id = hikayat_albun_seed_page( 'المدونة', 'journal' );
	$contact_id = hikayat_albun_seed_page( 'تواصل بنا', 'contact' );
	if ( $contact_id && ! is_wp_error( $contact_id ) ) {
		update_post_meta( $contact_id, '_wp_page_template', 'page-contact.php' );
	}

	if ( $home_id && ! is_wp_error( $home_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $journal_id && ! is_wp_error( $journal_id ) ) {
		update_option( 'page_for_posts', $journal_id );
	}

	$category = term_exists( 'حكايات القهوة', 'category' );
	if ( ! $category ) {
		$category = wp_insert_term( 'حكايات القهوة', 'category', array( 'slug' => 'coffee-stories' ) );
	}
	if ( is_wp_error( $category ) ) {
		return;
	}
	$category_id = is_array( $category ) ? (int) $category['term_id'] : (int) $category;

	hikayat_albun_seed_post(
		'البن المطري: كنز اليمن في عالم القهوة',
		'bun-mutari',
		'البن المطري من أنواع البن اليمني الفاخر، ويتميز بجودته العالية ونكهاته الغنية والمعقدة.',
		'<p>البن المطري هو أحد أنواع البن اليمني الفاخر الذي يتميز بجودته العالية ونكهاته الغنية والمعقدة. ينتج في مديرية بني مطر بمحافظة صنعاء، وتوفر تربتها الخصبة ومناخها والأمطار الموسمية ظروفاً مناسبة لزراعته.</p><h2>توارث زراعة البن</h2><p>يحافظ المزارعون في بني مطر على أساليب الزراعة والمعالجة المتوارثة، ويعتنون بالثمار والتجفيف الطبيعي لإنتاج محصول يعكس تراث المنطقة.</p>',
		$category_id
	);
	hikayat_albun_seed_post(
		'البن الحيمي: جواهر القهوة اليمنية',
		'bun-haimi',
		'البن الحيمي من أجود أنواع البن اليمني، وينمو في مناطق الحيمتين بمحافظة صنعاء.',
		'<p>البن الحيمي هو واحد من أجود أنواع البن اليمني، ويشتهر بنكهته الغنية والمعقدة. ينمو في مناطق الحيمة الداخلية والخارجية، ويعكس التاريخ والتراث العريق لزراعة البن في اليمن.</p><h2>بيئة زراعية مميزة</h2><p>تساعد الجبال والوديان الخصبة وتوافر المياه والظروف المناخية المناسبة على نمو أشجار البن وإنتاج محصول عالي الجودة.</p>',
		$category_id
	);
	hikayat_albun_seed_post(
		'ميناء المخاء وتاريخه في تصدير البن اليمني',
		'mocha-port-coffee-history',
		'اشتهر ميناء المخاء بتصدير البن اليمني، وكان محطة رئيسية للتجارة على ساحل البحر الأحمر.',
		'<p>كان ميناء المخاء محطة رئيسية لتجارة البن اليمني، وساهم في انتشار ثقافة القهوة في أنحاء العالم. ارتبط اسم الميناء بالقهوة اليمنية حتى عُرفت قهوة الموكا باسمه.</p><h2>المخاء وتجارة البن</h2><p>يقع الميناء على ساحل البحر الأحمر، وكان من أهم موانئ التجارة في المنطقة. يحمل تاريخه جزءاً مهماً من ذاكرة البن اليمني ورحلته إلى الأسواق العالمية.</p>',
		$category_id
	);
	hikayat_albun_seed_post(
		'ما الذي يجعل البن اليمني مميزاً؟',
		'what-makes-yemeni-coffee-special',
		'تاريخ زراعة البن اليمني وتنوع مناطقه وطرق العناية به تمنحه مكانة خاصة.',
		'<p>يتميز البن اليمني بخصائصه الفريدة وجودته، وبصلة وثيقة بتاريخ اليمن وثقافته. وتؤثر التربة والمناخ وطرق الزراعة والمعالجة في اختلاف المحاصيل من منطقة إلى أخرى.</p><h2>تنوع المناطق</h2><p>تزرع حبوب البن في مناطق يمنية متعددة، ومنها الحيمة وحراز وريمة، وتضيف كل منطقة خصائصها إلى المحصول.</p>',
		$category_id
	);
	hikayat_albun_seed_post(
		'توسع في زراعة البن في الحيمة الخارجية',
		'coffee-cultivation-in-al-haymah',
		'يتوسع المزارعون في زراعة البن بالحيمة الخارجية ويستبدلون زراعة القات بأشجار البن.',
		'<p>يتوسع المزارعون في زراعة البن في الحيمة الخارجية بوتيرة عالية، حيث يقومون باستبدال زراعة القات بأشجار البن.</p><p>تدعم هذه المبادرات انتشار زراعة البن اليمني وتوفر فرصاً جديدة للمزارعين والمجتمعات الزراعية.</p>',
		$category_id
	);
}
add_action( 'after_switch_theme', 'hikayat_albun_seed_content' );

/**
 * Contact form recipient: admin email, with info@cseyp.com as fallback.
 *
 * @return string
 */
function hikayat_albun_contact_recipient() {
	$admin_email = sanitize_email( get_option( 'admin_email' ) );
	if ( is_email( $admin_email ) ) {
		return $admin_email;
	}
	return 'info@cseyp.com';
}

/**
 * Redirect helper after contact form handling.
 *
 * @param string $status success|error|invalid|nonce.
 */
function hikayat_albun_contact_redirect( $status ) {
	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = hikayat_albun_page_url( 'contact' );
	}
	$redirect = remove_query_arg( 'contact', $redirect );
	$redirect = add_query_arg( 'contact', sanitize_key( $status ), $redirect );
	wp_safe_redirect( $redirect );
	exit;
}

/**
 * Process contact form via admin-post.php (logged-in and guests).
 */
function hikayat_albun_process_contact_form() {
	if ( empty( $_POST['coffee_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['coffee_contact_nonce'] ) ), 'coffee_contact' ) ) {
		hikayat_albun_contact_redirect( 'nonce' );
	}

	$name    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
	$email   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
	$subject = isset( $_POST['contact_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_subject'] ) ) : '';
	$message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $subject || '' === $message ) {
		hikayat_albun_contact_redirect( 'invalid' );
	}

	$body = sprintf(
		"%s\n\n%s: %s\n%s: %s\n%s: %s\n\n%s\n%s",
		__( 'رسالة جديدة من نموذج التواصل في موقع حكاية بُن.', 'hikayat-albun' ),
		__( 'الاسم', 'hikayat-albun' ),
		$name,
		__( 'البريد الإلكتروني', 'hikayat-albun' ),
		$email,
		__( 'الموضوع', 'hikayat-albun' ),
		$subject,
		__( 'الرسالة', 'hikayat-albun' ),
		$message
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$mail_subject = sprintf(
		/* translators: %s: contact form subject */
		__( '[حكاية بُن] %s', 'hikayat-albun' ),
		$subject
	);

	$sent = wp_mail( hikayat_albun_contact_recipient(), $mail_subject, $body, $headers );

	hikayat_albun_contact_redirect( $sent ? 'success' : 'error' );
}
add_action( 'admin_post_nopriv_coffee_contact', 'hikayat_albun_process_contact_form' );
add_action( 'admin_post_coffee_contact', 'hikayat_albun_process_contact_form' );
