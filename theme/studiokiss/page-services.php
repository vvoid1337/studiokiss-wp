<?php
/**
 * Template Name: Наши услуги
 * Страница с фильтрацией по категориям и пагинацией.
 *
 * @package StudioKiss
 */

get_header();

$selected_cat = isset( $_GET['category'] ) ? sanitize_key( wp_unslash( $_GET['category'] ) ) : 'all';
$current_page = max( 1, get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : ( isset( $_GET['pg'] ) ? intval( $_GET['pg'] ) : 1 ) );
$per_page     = 3;

// Проверяем, заполнены ли услуги в админке WP.
$has_cpt = wp_count_posts( 'service' )->publish > 0;

$categories = array(
	'all'      => 'Все категории',
	'portrait' => 'Портретная съёмка',
	'wedding'  => 'Свадебная съёмка',
	'family'   => 'Семейные и Love Story',
	'content'  => 'Бренд и контент',
	'events'   => 'Мероприятия',
);

if ( $has_cpt ) {
	$terms = get_terms( array( 'taxonomy' => 'service_category', 'hide_empty' => false ) );
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$categories = array( 'all' => 'Все категории' );
		foreach ( $terms as $term ) {
			$categories[ $term->slug ] = $term->name;
		}
	}

	$query_args = array(
		'post_type'      => 'service',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $current_page,
	);
	if ( 'all' !== $selected_cat ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'service_category',
				'field'    => 'slug',
				'terms'    => $selected_cat,
			),
		);
	}
	$wp_services = new WP_Query( $query_args );
	$total_pages = max( 1, intval( $wp_services->max_num_pages ) );
	$items       = array();
	while ( $wp_services->have_posts() ) {
		$wp_services->the_post();
		$t       = get_the_terms( get_the_ID(), 'service_category' );
		$items[] = array(
			'title'    => get_the_title(),
			'cat_name' => ( $t && ! is_wp_error( $t ) ) ? $t[0]->name : 'Услуга',
			'price'    => get_post_meta( get_the_ID(), '_sk_price', true ) ?: 'по запросу',
			'duration' => get_post_meta( get_the_ID(), '_sk_duration', true ) ?: '',
			'excerpt'  => wp_trim_words( get_the_excerpt() ?: get_the_content(), 28 ),
			'image'    => get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: STUDIOKISS_THEME_URI . '/assets/images/service-portrait.jpg',
			'url'      => get_permalink(),
		);
	}
	wp_reset_postdata();
} else {
	$all_services = studiokiss_default_services();
	$filtered     = ( 'all' === $selected_cat )
		? $all_services
		: array_values( array_filter( $all_services, function ( $s ) use ( $selected_cat ) { return $s['category'] === $selected_cat; } ) );

	$total_pages  = max( 1, (int) ceil( count( $filtered ) / $per_page ) );
	$current_page = min( $current_page, $total_pages );
	$offset       = ( $current_page - 1 ) * $per_page;
	$items        = array_slice( $filtered, $offset, $per_page );
}
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Прайс-лист</span>
		<h1 class="page-hero__title">Наши услуги</h1>
		<p class="page-hero__lead">Выберите подходящую категорию съёмки. В каждую услугу входит помощь с позированием и профессиональная цветокоррекция.</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<nav class="filter-bar" aria-label="Фильтр услуг по категориям">
			<?php foreach ( $categories as $slug => $label ) : ?>
				<?php
				$url = add_query_arg(
					array(
						'category' => 'all' === $slug ? false : $slug,
						'pg'       => false,
					),
					get_permalink()
				);
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="filter-chip <?php echo $selected_cat === $slug ? 'is-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="services-list-grid">
				<?php foreach ( $items as $item ) : ?>
					<article class="service-detail-card">
						<div class="service-detail-card__media">
							<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
							<span class="service-card__badge"><?php echo esc_html( $item['cat_name'] ); ?></span>
						</div>
						<div class="service-detail-card__body">
							<h2><?php echo esc_html( $item['title'] ); ?></h2>
							<p><?php echo esc_html( $item['excerpt'] ); ?></p>
							<div class="service-detail-card__meta">
								<div>
									<strong class="service-card__price"><?php echo esc_html( $item['price'] ); ?></strong>
									<?php if ( ! empty( $item['duration'] ) ) : ?>
										<span class="service-detail-card__dur">· <?php echo esc_html( $item['duration'] ); ?></span>
									<?php endif; ?>
								</div>
								<a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>" class="btn btn--accent btn--sm">Заказать</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( $total_pages > 1 ) : ?>
				<nav class="pagination" aria-label="Пагинация услуг">
					<?php if ( $current_page > 1 ) : ?>
						<a class="pagination__link" href="<?php echo esc_url( add_query_arg( array( 'category' => 'all' === $selected_cat ? false : $selected_cat, 'pg' => $current_page - 1 ), get_permalink() ) ); ?>">← Назад</a>
					<?php endif; ?>

					<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
						<a class="pagination__link <?php echo $i === $current_page ? 'is-current' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'category' => 'all' === $selected_cat ? false : $selected_cat, 'pg' => $i ), get_permalink() ) ); ?>"><?php echo esc_html( $i ); ?></a>
					<?php endfor; ?>

					<?php if ( $current_page < $total_pages ) : ?>
						<a class="pagination__link" href="<?php echo esc_url( add_query_arg( array( 'category' => 'all' === $selected_cat ? false : $selected_cat, 'pg' => $current_page + 1 ), get_permalink() ) ); ?>">Далее →</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<div class="empty-state">
				<p>В выбранной категории пока нет услуг. Попробуйте выбрать другую категорию.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
