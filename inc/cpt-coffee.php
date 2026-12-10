<?php
/**
 * Custom Post Type: coffee_product + product specification meta box.
 *
 * @package Hikayat_Albun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register coffee_product post type.
 */
function hikayat_albun_register_coffee_product() {
	$labels = array(
		'name'                  => __( 'محاصيل البُن', 'hikayat-albun' ),
		'singular_name'         => __( 'محصول بُن', 'hikayat-albun' ),
		'menu_name'             => __( 'محاصيل البُن', 'hikayat-albun' ),
		'name_admin_bar'        => __( 'محصول بُن', 'hikayat-albun' ),
		'add_new'               => __( 'إضافة جديد', 'hikayat-albun' ),
		'add_new_item'          => __( 'إضافة محصول بُن جديد', 'hikayat-albun' ),
		'new_item'              => __( 'محصول جديد', 'hikayat-albun' ),
		'edit_item'             => __( 'تعديل محصول البُن', 'hikayat-albun' ),
		'view_item'             => __( 'عرض المحصول', 'hikayat-albun' ),
		'view_items'            => __( 'عرض المحاصيل', 'hikayat-albun' ),
		'all_items'             => __( 'كل المحاصيل', 'hikayat-albun' ),
		'search_items'          => __( 'بحث في المحاصيل', 'hikayat-albun' ),
		'parent_item_colon'     => __( 'المحصول الأب:', 'hikayat-albun' ),
		'not_found'             => __( 'لا توجد محاصيل.', 'hikayat-albun' ),
		'not_found_in_trash'    => __( 'لا توجد محاصيل في سلة المهملات.', 'hikayat-albun' ),
		'featured_image'        => __( 'صورة المحصول', 'hikayat-albun' ),
		'set_featured_image'    => __( 'تعيين صورة المحصول', 'hikayat-albun' ),
		'remove_featured_image' => __( 'إزالة صورة المحصول', 'hikayat-albun' ),
		'use_featured_image'    => __( 'استخدام كصورة للمحصول', 'hikayat-albun' ),
		'archives'              => __( 'أرشيف محاصيل البُن', 'hikayat-albun' ),
		'attributes'            => __( 'خصائص المحصول', 'hikayat-albun' ),
		'insert_into_item'      => __( 'إدراج في المحصول', 'hikayat-albun' ),
		'uploaded_to_this_item' => __( 'مرفوع إلى هذا المحصول', 'hikayat-albun' ),
		'filter_items_list'     => __( 'تصفية قائمة المحاصيل', 'hikayat-albun' ),
		'items_list_navigation' => __( 'تنقل قائمة المحاصيل', 'hikayat-albun' ),
		'items_list'            => __( 'قائمة المحاصيل', 'hikayat-albun' ),
	);

	register_post_type(
		'coffee_product',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-palmtree',
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'coffee',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'hikayat_albun_register_coffee_product' );

/**
 * Spec field definitions matching coffee.html cards.
 *
 * @return array<string,array{label:string,placeholder:string}>
 */
function hikayat_albun_coffee_spec_fields() {
	return array(
		'region'   => array(
			'label'       => __( 'المنطقة', 'hikayat-albun' ),
			'placeholder' => 'مثال: AlHaima State / Bani Matar',
		),
		'type'     => array(
			'label'       => __( 'النوع', 'hikayat-albun' ),
			'placeholder' => 'مثال: specialty coffee / fine coffee / Commercial',
		),
		'drying'   => array(
			'label'       => __( 'طريقة التجفيف', 'hikayat-albun' ),
			'placeholder' => 'مثال: Anaerobic / Natural',
		),
		'altitude' => array(
			'label'       => __( 'الارتفاع (م)', 'hikayat-albun' ),
			'placeholder' => 'مثال: 2,300 أو 1,700–2,300',
		),
	);
}

/**
 * Get a single coffee product meta value.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key without prefix.
 * @return string
 */
function hikayat_albun_get_coffee_meta( $post_id, $key ) {
	$value = get_post_meta( $post_id, '_coffee_' . $key, true );
	return is_string( $value ) ? $value : '';
}

/**
 * Whether a product is marked as featured origin.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function hikayat_albun_is_coffee_featured( $post_id ) {
	return '1' === (string) get_post_meta( $post_id, '_coffee_featured', true );
}

/**
 * Register meta box.
 */
function hikayat_albun_coffee_meta_box() {
	add_meta_box(
		'hikayat_albun_coffee_specs',
		__( 'مواصفات المحصول', 'hikayat-albun' ),
		'hikayat_albun_render_coffee_meta_box',
		'coffee_product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hikayat_albun_coffee_meta_box' );

/**
 * Render meta box fields.
 *
 * @param WP_Post $post Current post.
 */
function hikayat_albun_render_coffee_meta_box( $post ) {
	wp_nonce_field( 'hikayat_albun_save_coffee_specs', 'hikayat_albun_coffee_specs_nonce' );

	$featured = hikayat_albun_is_coffee_featured( $post->ID );
	?>
	<style>
		.hikayat-coffee-meta { display: grid; gap: 14px; margin-top: 8px; }
		.hikayat-coffee-meta label { display: block; font-weight: 600; margin-bottom: 4px; }
		.hikayat-coffee-meta input[type="text"] { width: 100%; max-width: 480px; }
		.hikayat-coffee-meta .featured-row { display: flex; align-items: center; gap: 8px; }
		.hikayat-coffee-meta .featured-row label { margin: 0; font-weight: 600; }
		.hikayat-coffee-meta .description { color: #646970; margin: 4px 0 0; }
	</style>
	<div class="hikayat-coffee-meta">
		<?php foreach ( hikayat_albun_coffee_spec_fields() as $key => $field ) : ?>
			<p>
				<label for="coffee_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
				<input
					type="text"
					id="coffee_<?php echo esc_attr( $key ); ?>"
					name="coffee_<?php echo esc_attr( $key ); ?>"
					value="<?php echo esc_attr( hikayat_albun_get_coffee_meta( $post->ID, $key ) ); ?>"
					placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
				>
			</p>
		<?php endforeach; ?>
		<p class="featured-row">
			<input type="checkbox" id="coffee_featured" name="coffee_featured" value="1" <?php checked( $featured ); ?>>
			<label for="coffee_featured"><?php esc_html_e( 'عرض في الصفحة الرئيسية (Featured Origin)', 'hikayat-albun' ); ?></label>
		</p>
		<p class="description"><?php esc_html_e( 'عند التفعيل يظهر هذا المحصول ضمن قسم المحاصيل في الصفحة الرئيسية (.cs-origins).', 'hikayat-albun' ); ?></p>
	</div>
	<?php
}

/**
 * Save coffee product meta securely.
 *
 * @param int $post_id Post ID.
 */
function hikayat_albun_save_coffee_specs( $post_id ) {
	if ( ! isset( $_POST['hikayat_albun_coffee_specs_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['hikayat_albun_coffee_specs_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'hikayat_albun_save_coffee_specs' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( 'coffee_product' !== get_post_type( $post_id ) ) {
		return;
	}

	foreach ( array_keys( hikayat_albun_coffee_spec_fields() ) as $key ) {
		$field = 'coffee_' . $key;
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_coffee_' . $key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		} else {
			delete_post_meta( $post_id, '_coffee_' . $key );
		}
	}

	$featured = isset( $_POST['coffee_featured'] ) ? '1' : '0';
	update_post_meta( $post_id, '_coffee_featured', $featured );
}
add_action( 'save_post_coffee_product', 'hikayat_albun_save_coffee_specs' );

/**
 * Default archive ordering by menu_order then date.
 *
 * @param WP_Query $query Query.
 */
function hikayat_albun_coffee_archive_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'coffee_product' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'hikayat_albun_coffee_archive_order' );

/**
 * Query featured (or latest) coffee products for the homepage.
 *
 * @param int $limit Number of products.
 * @return WP_Query
 */
function hikayat_albun_query_featured_origins( $limit = 3 ) {
	$featured = new WP_Query(
		array(
			'post_type'           => 'coffee_product',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'orderby'             => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'meta_key'            => '_coffee_featured',
			'meta_value'          => '1',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $featured->have_posts() ) {
		return $featured;
	}

	return new WP_Query(
		array(
			'post_type'           => 'coffee_product',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'orderby'             => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Free the /coffee/ slug for the CPT archive by renaming any conflicting page.
 */
function hikayat_albun_resolve_coffee_slug_conflict() {
	$page = get_page_by_path( 'coffee', OBJECT, 'page' );
	if ( ! $page ) {
		return;
	}

	// Keep the page content available under a non-conflicting slug if needed.
	wp_update_post(
		array(
			'ID'        => $page->ID,
			'post_name' => 'coffee-overview',
		)
	);
}

/**
 * Flush rewrites and resolve slug conflict after theme switch.
 */
function hikayat_albun_coffee_theme_activation() {
	hikayat_albun_register_coffee_product();
	hikayat_albun_resolve_coffee_slug_conflict();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hikayat_albun_coffee_theme_activation', 20 );

/**
 * One-time rewrite flush after CPT is introduced on an already-active theme.
 */
function hikayat_albun_maybe_flush_coffee_rewrites() {
	if ( get_option( 'hikayat_albun_coffee_rewrite_flushed' ) ) {
		return;
	}
	hikayat_albun_resolve_coffee_slug_conflict();
	flush_rewrite_rules( false );
	update_option( 'hikayat_albun_coffee_rewrite_flushed', '1.0' );
}
add_action( 'init', 'hikayat_albun_maybe_flush_coffee_rewrites', 99 );
