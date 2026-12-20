<?php
/**
 * Шаблон отдельной записи / услуги.
 *
 * @package StudioKiss
 */

get_header();
while ( have_posts() ) :
	the_post();
	$price = get_post_meta( get_the_ID(), '_sk_price', true );
	?>
	<section class="page-hero">
		<div class="container">
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
			<?php if ( $price ) : ?>
				<p class="page-hero__lead">Стоимость: <strong><?php echo esc_html( $price ); ?></strong></p>
			<?php endif; ?>
		</div>
	</section>
	<section class="section">
		<div class="container content-narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-media"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<div style="margin-top: 32px;">
				<a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>" class="btn btn--accent btn--lg">Заказать</a>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
