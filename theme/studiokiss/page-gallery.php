<?php
/**
 * Template Name: Галерея работ
 *
 * @package StudioKiss
 */

get_header();
$gallery = studiokiss_default_gallery();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Портфолио</span>
		<h1 class="page-hero__title">Галерея работ</h1>
		<p class="page-hero__lead">Избранные серии, снятые в наших интерьерных залах. Нажмите на любой снимок, чтобы рассмотреть детали.</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="gallery-grid">
			<?php foreach ( $gallery as $item ) : ?>
				<figure class="gallery-item" data-lightbox-src="<?php echo esc_url( $item['image'] ); ?>" data-lightbox-caption="<?php echo esc_attr( $item['title'] ); ?>">
					<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
					<figcaption>
						<span><?php echo esc_html( $item['category'] ); ?></span>
						<strong><?php echo esc_html( $item['title'] ); ?></strong>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
