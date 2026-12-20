<?php
/**
 * Базовый fallback-шаблон темы StudioKiss.
 *
 * @package StudioKiss
 */

get_header();
?>
<section class="section">
	<div class="container content-narrow">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article style="margin-bottom: 40px;">
					<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
					<div><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<h1>Материалы не найдены</h1>
			<p>Перейдите на <a href="<?php echo esc_url( home_url( '/' ) ); ?>">главную страницу</a>.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
