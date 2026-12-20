<?php
/**
 * Template Name: Интерьерные студии
 *
 * @package StudioKiss
 */

get_header();
$studios = studiokiss_default_studios();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Три зала</span>
		<h1 class="page-hero__title">Интерьерные студии</h1>
		<p class="page-hero__lead">В каждом зале есть естественный свет, сменная мебель и комплект оборудования.</p>
	</div>
</section>

<section class="section">
	<div class="container studios-stack">
		<?php foreach ( $studios as $studio ) : ?>
			<article class="studio-row">
				<div class="studio-row__media">
					<img src="<?php echo esc_url( $studio['image'] ); ?>" alt="<?php echo esc_attr( $studio['title'] ); ?>" loading="lazy">
				</div>
				<div class="studio-row__body">
					<span class="eyebrow">Площадь <?php echo esc_html( $studio['area'] ); ?></span>
					<h2><?php echo esc_html( $studio['title'] ); ?></h2>
					<p><?php echo esc_html( $studio['excerpt'] ); ?></p>
					<ul class="studio-features">
						<li>Импульсный и постоянный свет включён в аренду</li>
						<li>Бесплатная гримёрная за час до съёмки</li>
						<li>Отдельный санузел и зона ожидания</li>
					</ul>
					<div class="studio-slide__footer">
						<div class="studio-slide__price">
							<small>Стоимость аренды</small>
							<strong><?php echo esc_html( $studio['price'] ); ?></strong>
						</div>
						<a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>" class="btn btn--accent">Забронировать зал</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<?php
get_footer();
