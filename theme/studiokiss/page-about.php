<?php
/**
 * Template Name: О нас
 *
 * @package StudioKiss
 */

get_header();
$about_img = STUDIOKISS_THEME_URI . '/assets/images/about-team.jpg';
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow">О студии</span>
		<h1 class="page-hero__title">О нас</h1>
		<p class="page-hero__lead">Три светлых зала на Малой Дмитровке с оборудованием Profoto, гримёрной и командой фотографов.</p>
	</div>
</section>

<section class="section">
	<div class="container about-grid">
		<div class="about-media">
			<img src="<?php echo esc_url( $about_img ); ?>" alt="Команда фотостудии StudioKiss за работой">
		</div>
		<div class="about-content">
			<span class="eyebrow">История</span>
			<h2>Снимаем спокойно и по делу</h2>
			<p>Мы открыли StudioKiss в 2019 году на Малой Дмитровке. Хотели сделать студию без суеты: с хорошим дневным светом, понятным расписанием и аккуратными залами.</p>
			<p>Сейчас у нас три зала общей площадью 277 м², 6 штатных фотографов, визажистов и сет-дизайнеров, свет Profoto и постоянные LED-источники.</p>

			<div class="stats-row">
				<div class="stat-item">
					<strong>7+</strong>
					<span>лет работы</span>
				</div>
				<div class="stat-item">
					<strong>3</strong>
					<span>интерьерных зала</span>
				</div>
				<div class="stat-item">
					<strong>4 200+</strong>
					<span>успешных съёмок</span>
				</div>
			</div>

			<a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>" class="btn btn--accent btn--lg">Забронировать съёмку</a>
		</div>
	</div>
</section>

<section class="section section--tinted">
	<div class="container">
		<h2 class="section-title" style="margin-bottom: 32px;">Почему выбирают StudioKiss</h2>
		<div class="cards-grid cards-grid--3">
			<article class="info-card">
				<span class="info-card__num">01</span>
				<h3>Естественный свет весь день</h3>
				<p>Высокие арочные окна выходят на юго-восток — ровный дневной свет с утра до заката.</p>
			</article>
			<article class="info-card">
				<span class="info-card__num">02</span>
				<h3>Всё для комфорта команды</h3>
				<p>Отдельная гримёрная на 4 рабочих места, отпариватель, рейлы для одежды, быстрый Wi-Fi и свежесваренный кофе.</p>
			</article>
			<article class="info-card">
				<span class="info-card__num">03</span>
				<h3>Съёмки и мероприятия</h3>
				<p>Организуем индивидуальные и свадебные фотосессии, контент-дни для брендов, воркшопы и камерные праздники.</p>
			</article>
		</div>
	</div>
</section>

<?php
get_footer();
