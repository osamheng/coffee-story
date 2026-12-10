<?php
/**
 * Homepage journal / latest posts section.
 *
 * @package Hikayat_Albun
 */

$latest_posts = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

/*
 * Fallback placeholder images for posts without featured images.
 * TODO: journal-cherries-hand.webp (1200×750) — temporary; replace with editorial Coffee Story photography.
 * TODO: journal-drying.webp (1200×750) — temporary; replace with editorial Coffee Story photography.
 * (Mocha card uses official heritage asset 1280px-Mocha1692 — not a temporary placeholder.)
 */
$fallback_images = array(
	get_theme_file_uri( 'assets/placeholders/journal-cherries-hand.webp' ),
	get_theme_file_uri( 'assets/placeholders/journal-drying.webp' ),
	get_theme_file_uri( 'assets/uploads/2026/12/1280px-Mocha1692-1024x677.jpg' ),
);
$fallback_index = 0;
?>
<section class="home-section home-journal" aria-labelledby="home-journal-title">
	<div class="container">
		<header class="section-head section-head--row">
			<div>
				<p class="section-kicker"><?php esc_html_e( 'المدونة', 'hikayat-albun' ); ?></p>
				<h2 class="section-title" id="home-journal-title"><?php esc_html_e( 'حكايات عن البن اليمني', 'hikayat-albun' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php esc_html_e( 'كل المقالات', 'hikayat-albun' ); ?> <span aria-hidden="true">←</span></a>
		</header>

		<?php if ( $latest_posts->have_posts() ) : ?>
			<div class="home-journal-grid">
				<?php
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					$thumb_url = '';
					$thumb_alt = get_the_title();
					if ( has_post_thumbnail() ) {
						$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
						$thumb_id  = get_post_thumbnail_id();
						$alt_text  = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
						if ( $alt_text ) {
							$thumb_alt = $alt_text;
						}
					} else {
						$thumb_url = $fallback_images[ $fallback_index % count( $fallback_images ) ];
						$fallback_index++;
					}
					?>
					<article <?php post_class( 'home-journal-card' ); ?>>
						<a class="home-journal-media" href="<?php the_permalink(); ?>">
							<img
								width="1200"
								height="750"
								src="<?php echo esc_url( $thumb_url ); ?>"
								alt="<?php echo esc_attr( $thumb_alt ); ?>"
								loading="lazy"
								decoding="async"
							>
						</a>
						<div class="home-journal-body">
							<span class="home-journal-meta"><?php echo esc_html( get_the_date() ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المقال', 'hikayat-albun' ); ?> <span aria-hidden="true">←</span></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'ستظهر المقالات الجديدة هنا قريباً.', 'hikayat-albun' ); ?></p>
		<?php endif; ?>
	</div>
</section>
