<?php get_header(); ?>
<main id="main-content">
	<section class="archive-heading"><div class="container">
		<?php if ( is_home() ) : ?>
			<?php $journal_page = get_post( get_option( 'page_for_posts' ) ); ?>
			<h1><?php echo $journal_page ? esc_html( get_the_title( $journal_page ) ) : esc_html__( 'المدونة', 'hikayat-albun' ); ?></h1>
			<?php if ( $journal_page && '' !== trim( $journal_page->post_content ) ) : ?>
				<div class="archive-page-content"><?php echo wp_kses_post( apply_filters( 'the_content', $journal_page->post_content ) ); ?></div>
			<?php else : ?>
				<p class="section-copy"><?php esc_html_e( 'مقالات عن أنواع البن اليمني ومناطق زراعته وتاريخه ورحلته إلى الأسواق العالمية.', 'hikayat-albun' ); ?></p>
			<?php endif; ?>
		<?php else : ?>
			<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<p class="section-copy"><?php esc_html_e( 'مقالات عن أنواع البن اليمني ومناطق زراعته وتاريخه ورحلته إلى الأسواق العالمية.', 'hikayat-albun' ); ?></p>
		<?php endif; ?>
	</div></section>
	<section class="archive-content"><div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="post-card">
						<a class="post-card-image" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); else : ?>
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/company-coffee-packaging.webp' ); ?>" alt="<?php esc_attr_e( 'تعبئة البن اليمني للتصدير', 'hikayat-albun' ); ?>" loading="lazy">
							<?php endif; ?>
						</a>
						<div class="post-card-body"><span class="post-meta"><?php echo esc_html( get_the_date() ); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المقال', 'hikayat-albun' ); ?> <span aria-hidden="true">←</span></a></div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination( array( 'prev_text' => __( 'السابق', 'hikayat-albun' ), 'next_text' => __( 'التالي', 'hikayat-albun' ) ) ); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'لا توجد مقالات للعرض حالياً.', 'hikayat-albun' ); ?></p>
		<?php endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
