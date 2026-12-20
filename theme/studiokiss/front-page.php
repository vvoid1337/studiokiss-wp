<?php
/**
 * Главная страница темы StudioKiss.
 *
 * @package StudioKiss
 */

get_header();

// Загружаем до 3 услуг (CPT или fallback).
$services_query = new WP_Query(
	array(
		'post_type'      => 'service',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	)
);

$services_list = array();
if ( $services_query->have_posts() ) {
	while ( $services_query->have_posts() ) {
		$services_query->the_post();
		$terms           = get_the_terms( get_the_ID(), 'service_category' );
		$services_list[] = array(
			'title'    => get_the_title(),
			'price'    => get_post_meta( get_the_ID(), '_sk_price', true ) ?: 'по запросу',
			'duration' => get_post_meta( get_the_ID(), '_sk_duration', true ) ?: '',
			'cat_name' => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Услуга',
			'image'    => get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: STUDIOKISS_THEME_URI . '/assets/images/service-portrait.jpg',
			'url'      => get_permalink(),
		);
	}
	wp_reset_postdata();
} else {
	$services_list = array_slice( studiokiss_default_services(), 0, 3 );
}

// Интерьерные студии.
$studios_query = new WP_Query(
	array(
		'post_type'      => 'studio',
		'posts_per_page' => 6,
		'post_status'    => 'publish',
	)
);

$studios_list = array();
if ( $studios_query->have_posts() ) {
	while ( $studios_query->have_posts() ) {
		$studios_query->the_post();
		$studios_list[] = array(
			'title'   => get_the_title(),
			'price'   => get_post_meta( get_the_ID(), '_sk_price', true ) ?: 'от 2 700 ₽ / час',
			'area'    => get_post_meta( get_the_ID(), '_sk_area', true ) ?: '',
			'excerpt' => wp_trim_words( get_the_excerpt() ?: get_the_content(), 22 ),
			'image'   => get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: STUDIOKISS_THEME_URI . '/assets/images/studio-loft.jpg',
		);
	}
	wp_reset_postdata();
} else {
	$studios_list = studiokiss_default_studios();
}

// Галерея работ.
$gallery_query = new WP_Query(
	array(
		'post_type'      => 'gallery_item',
		'posts_per_page' => 6,
		'post_status'    => 'publish',
	)
);

$gallery_list = array();
if ( $gallery_query->have_posts() ) {
	while ( $gallery_query->have_posts() ) {
		$gallery_query->the_post();
		$gallery_list[] = array(
			'title'    => get_the_title(),
			'category' => get_the_excerpt() ?: 'Портфолио',
			'image'    => get_the_post_thumbnail_url( get_the_ID(), 'full' ) ?: STUDIOKISS_THEME_URI . '/assets/images/hero-studio.jpg',
		);
	}
	wp_reset_postdata();
} else {
	$gallery_list = studiokiss_default_gallery();
}
?>

<section class="hero-slider" data-slider data-autoplay="5500" aria-label="Галерея работ">
	<div class="hero-slider__track">
		<?php foreach ( $gallery_list as $index => $slide ) : ?>
			<article class="hero-slide <?php echo 0 === $index ? 'is-active' : ''; ?>">
				<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" class="hero-slide__img">
				<div class="hero-slide__overlay"></div>
				<div class="container hero-slide__content">
					<span class="eyebrow eyebrow--light">Галерея работ · <?php echo esc_html( $slide['category'] ); ?></span>
					<h1 class="hero-slide__title"><?php echo 0 === $index ? 'Фотостудия StudioKiss в центре Москвы' : esc_html( $slide['title'] ); ?></h1>
					<p class="hero-slide__lead">Три интерьерных зала, штатные фотографы и аренда под съёмки и мероприятия.</p>
					<div class="hero-slide__actions">
						<a href="#order-section" class="btn btn--accent btn--lg">Заказать мероприятие</a>
						<a href="<?php echo esc_url( studiokiss_page_url( 'gallery' ) ); ?>" class="btn btn--outline-light btn--lg">Смотреть галерею</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>

	<button type="button" class="slider-arrow slider-arrow--prev" data-slider-prev aria-label="Предыдущий слайд">‹</button>
	<button type="button" class="slider-arrow slider-arrow--next" data-slider-next aria-label="Следующий слайд">›</button>
	<div class="slider-dots" data-slider-dots role="tablist" aria-label="Выбор слайда"></div>
</section>

<section class="section section--compact quick-nav-section" aria-label="Разделы сайта">
	<div class="container">
		<div class="quick-nav-grid">
			<a href="<?php echo esc_url( studiokiss_page_url( 'about' ) ); ?>" class="quick-card">
				<span class="quick-card__num">01</span>
				<h2 class="quick-card__title">О нас</h2>
				<p class="quick-card__desc">Как устроена студия, кто снимает и какое оборудование доступно.</p>
				<span class="quick-card__arrow">Перейти →</span>
			</a>
			<a href="<?php echo esc_url( studiokiss_page_url( 'services' ) ); ?>" class="quick-card quick-card--accent">
				<span class="quick-card__num">02</span>
				<h2 class="quick-card__title">Наши услуги</h2>
				<p class="quick-card__desc">Портретные, свадебные, семейные и бренд-съёмки — цены и длительность.</p>
				<span class="quick-card__arrow">Смотреть прайс →</span>
			</a>
			<a href="<?php echo esc_url( studiokiss_page_url( 'contacts' ) ); ?>" class="quick-card">
				<span class="quick-card__num">03</span>
				<h2 class="quick-card__title">Контакты</h2>
				<p class="quick-card__desc">Адрес в 5 минутах от метро, график работы, телефоны и схема проезда.</p>
				<span class="quick-card__arrow">Связаться →</span>
			</a>
		</div>
	</div>
</section>

<section class="section" id="services-preview">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow">Что мы снимаем</span>
				<h2 class="section-title">Наши услуги</h2>
			</div>
			<a href="<?php echo esc_url( studiokiss_page_url( 'services' ) ); ?>" class="btn btn--outline">Все услуги и цены</a>
		</div>

		<div class="cards-grid cards-grid--3">
			<?php foreach ( array_slice( $services_list, 0, 3 ) as $service ) : ?>
				<article class="service-card">
					<div class="service-card__media">
						<img src="<?php echo esc_url( $service['image'] ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?>" loading="lazy">
						<span class="service-card__badge"><?php echo esc_html( $service['cat_name'] ); ?></span>
					</div>
					<div class="service-card__body">
						<h3 class="service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
						<div class="service-card__meta">
							<span class="service-card__price"><?php echo esc_html( $service['price'] ); ?></span>
							<a href="<?php echo esc_url( isset( $service['url'] ) ? $service['url'] : studiokiss_page_url( 'services' ) ); ?>" class="btn btn--sm btn--dark">Подробнее</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tinted" id="studios-preview">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow">Залы студии</span>
				<h2 class="section-title">Интерьерные студии</h2>
			</div>
			<a href="<?php echo esc_url( studiokiss_page_url( 'studios' ) ); ?>" class="btn btn--outline">Подробнее о залах</a>
		</div>

		<div class="studio-slider" data-slider data-autoplay="6000">
			<div class="studio-slider__track">
				<?php foreach ( $studios_list as $idx => $studio ) : ?>
					<article class="studio-slide <?php echo 0 === $idx ? 'is-active' : ''; ?>">
						<div class="studio-slide__media">
							<img src="<?php echo esc_url( $studio['image'] ); ?>" alt="<?php echo esc_attr( $studio['title'] ); ?>" loading="lazy">
						</div>
						<div class="studio-slide__content">
							<span class="eyebrow">Интерьерный зал <?php echo $studio['area'] ? '· ' . esc_html( $studio['area'] ) : ''; ?></span>
							<h3 class="studio-slide__title"><?php echo esc_html( $studio['title'] ); ?></h3>
							<p class="studio-slide__desc"><?php echo esc_html( $studio['excerpt'] ); ?></p>
							<div class="studio-slide__footer">
								<div class="studio-slide__price">
									<small>Стоимость аренды</small>
									<strong><?php echo esc_html( $studio['price'] ); ?></strong>
								</div>
								<a href="#order-section" class="btn btn--accent">Забронировать зал</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="studio-slider__controls">
				<button type="button" class="slider-arrow slider-arrow--inline" data-slider-prev aria-label="Предыдущая студия">‹</button>
				<div class="slider-dots slider-dots--dark" data-slider-dots role="tablist" aria-label="Выбор зала"></div>
				<button type="button" class="slider-arrow slider-arrow--inline" data-slider-next aria-label="Следующая студия">›</button>
			</div>
		</div>
	</div>
</section>

<section class="section" id="order-section">
	<div class="container">
		<div class="order-panel">
			<div class="order-panel__intro">
				<span class="eyebrow eyebrow--light">Бронирование и заявки</span>
				<h2 class="section-title section-title--light">Заказать мероприятие</h2>
				<p>Оставьте заявку на съёмку, аренду зала или мероприятие. Проверим свободную дату и посчитаем стоимость.</p>
				<ul class="order-panel__perks">
					<li>Подтверждение бронирования за 30 минут</li>
					<li>Профессиональный свет Profoto включён в аренду</li>
					<li>Гримёрная, чай и кофе для гостей студии</li>
				</ul>
			</div>
			<div class="order-panel__form">
				<?php get_template_part( 'template-parts/order-form' ); ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
