<?php get_header(); ?>
<main id="main-content">
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="container single-article">
			<span class="post-meta"><?php echo esc_html( get_the_date() ); ?></span>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?><div class="single-featured"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<?php the_post_navigation( array( 'prev_text' => '<span class="post-meta">' . esc_html__( 'السابق', 'hikayat-albun' ) . '</span><br>%title', 'next_text' => '<span class="post-meta">' . esc_html__( 'التالي', 'hikayat-albun' ) . '</span><br>%title' ) ); ?>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
