<?php
/**
 * Основные функции, типы записей, автоинициализация страниц и обработка заявок темы StudioKiss.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STUDIOKISS_VERSION', '1.0.0' );
define( 'STUDIOKISS_THEME_DIR', get_template_directory() );
define( 'STUDIOKISS_THEME_URI', get_template_directory_uri() );

/**
 * Настройка возможностей темы и регистрация меню навигации.
 */
function studiokiss_setup() {
	load_theme_textdomain( 'studiokiss', STUDIOKISS_THEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 220, 'flex-width' => true, 'flex-height' => true ) );

	register_nav_menus(
		array(
			'primary' => __( 'Главное меню (шапка)', 'studiokiss' ),
			'footer'  => __( 'Меню в подвале', 'studiokiss' ),
			'quick'   => __( 'Быстрый блок меню (главная)', 'studiokiss' ),
		)
	);
}
add_action( 'after_setup_theme', 'studiokiss_setup' );

/**
 * Подключение стилей, шрифтов и скриптов темы.
 */
function studiokiss_enqueue_assets() {
	wp_enqueue_style(
		'studiokiss-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'studiokiss-main',
		STUDIOKISS_THEME_URI . '/assets/css/main.css',
		array(),
		STUDIOKISS_VERSION
	);

	wp_enqueue_script(
		'studiokiss-main',
		STUDIOKISS_THEME_URI . '/assets/js/main.js',
		array(),
		STUDIOKISS_VERSION,
		true
	);

	wp_localize_script(
		'studiokiss-main',
		'StudioKissConfig',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'studiokiss_order_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'studiokiss_enqueue_assets' );

/**
 * Контакты и реквизиты организации (единый источник для шаблонов).
 */
function studiokiss_get_contacts() {
	return array(
		'brand'      => 'StudioKiss',
		'tagline'    => 'Фотостудия и интерьерные залы',
		'phone'      => '+7 (495) 940-28-14',
		'phone_href' => '+74959402814',
		'phone_alt'  => '+7 (926) 418-55-09',
		'email'      => 'hello@studiokiss.ru',
		'address'    => 'г. Москва, ул. Малая Дмитровка, д. 24, стр. 2, этаж 3',
		'metro'      => 'м. Тверская / Чеховская / Пушкинская (5 минут пешком)',
		'hours'      => 'Ежедневно с 09:00 до 23:00',
		'legal_name' => 'ООО «СтудиоКисс»',
		'inn'        => '7707459182',
		'kpp'        => '770701001',
		'ogrn'       => '1217700482910',
		'legal_addr' => '127006, г. Москва, ул. Малая Дмитровка, д. 24, стр. 2',
		'socials'    => array(
			'vk'       => 'https://vk.com/studiokiss',
			'telegram' => 'https://t.me/studiokiss',
			'whatsapp' => 'https://wa.me/79264185509',
		),
	);
}

/**
 * Регистрация пользовательских типов записей и таксономии категорий услуг.
 */
function studiokiss_register_post_types() {
	// Таксономия: категории услуг.
	register_taxonomy(
		'service_category',
		array( 'service' ),
		array(
			'labels'            => array(
				'name'          => 'Категории услуг',
				'singular_name' => 'Категория услуг',
				'all_items'     => 'Все категории',
				'add_new_item'  => 'Добавить категорию',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'service-category' ),
		)
	);

	// Тип записи: Наши услуги.
	register_post_type(
		'service',
		array(
			'labels'       => array(
				'name'          => 'Услуги',
				'singular_name' => 'Услуга',
				'add_new_item'  => 'Добавить услугу',
				'edit_item'     => 'Редактировать услугу',
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-camera-alt',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'service' ),
		)
	);

	// Тип записи: Интерьерные студии.
	register_post_type(
		'studio',
		array(
			'labels'       => array(
				'name'          => 'Интерьерные студии',
				'singular_name' => 'Студия',
				'add_new_item'  => 'Добавить зал',
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-admin-home',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'studio' ),
		)
	);

	// Тип записи: Галерея работ.
	register_post_type(
		'gallery_item',
		array(
			'labels'       => array(
				'name'          => 'Галерея работ',
				'singular_name' => 'Работа',
				'add_new_item'  => 'Добавить работу',
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-format-gallery',
			'supports'     => array( 'title', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'studiokiss_register_post_types' );

/**
 * Метабоксы стоимости/площади/длительности для услуг и студий.
 */
function studiokiss_add_meta_boxes() {
	add_meta_box( 'sk_service_meta', 'Параметры услуги', 'studiokiss_service_meta_html', 'service', 'side' );
	add_meta_box( 'sk_studio_meta', 'Параметры зала', 'studiokiss_studio_meta_html', 'studio', 'side' );
}
add_action( 'add_meta_boxes', 'studiokiss_add_meta_boxes' );

function studiokiss_service_meta_html( $post ) {
	wp_nonce_field( 'sk_save_meta', 'sk_meta_nonce' );
	$price    = get_post_meta( $post->ID, '_sk_price', true );
	$duration = get_post_meta( $post->ID, '_sk_duration', true );
	?>
	<p><label for="sk_price">Стоимость (₽):</label><br>
	<input type="text" id="sk_price" name="sk_price" value="<?php echo esc_attr( $price ); ?>" class="widefat" placeholder="например: 8 500 ₽"></p>
	<p><label for="sk_duration">Длительность:</label><br>
	<input type="text" id="sk_duration" name="sk_duration" value="<?php echo esc_attr( $duration ); ?>" class="widefat" placeholder="например: 2 часа"></p>
	<?php
}

function studiokiss_studio_meta_html( $post ) {
	wp_nonce_field( 'sk_save_meta', 'sk_meta_nonce' );
	$price = get_post_meta( $post->ID, '_sk_price', true );
	$area  = get_post_meta( $post->ID, '_sk_area', true );
	?>
	<p><label for="sk_price">Аренда (₽/час):</label><br>
	<input type="text" id="sk_price" name="sk_price" value="<?php echo esc_attr( $price ); ?>" class="widefat" placeholder="например: 2 900 ₽ / час"></p>
	<p><label for="sk_area">Площадь:</label><br>
	<input type="text" id="sk_area" name="sk_area" value="<?php echo esc_attr( $area ); ?>" class="widefat" placeholder="например: 95 м²"></p>
	<?php
}

function studiokiss_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['sk_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sk_meta_nonce'] ) ), 'sk_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'sk_price', 'sk_duration', 'sk_area' ) as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'save_post', 'studiokiss_save_meta_boxes' );

/**
 * Создание таблицы заявок на мероприятия и демо-страниц при активации темы.
 */
function studiokiss_activate_theme() {
	global $wpdb;

	$table_name      = $wpdb->prefix . 'studiokiss_orders';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		event_type varchar(150) NOT NULL,
		full_name varchar(150) NOT NULL,
		phone varchar(50) NOT NULL,
		email varchar(120) NOT NULL,
		event_date date NOT NULL,
		created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY (id)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	// Автосоздание страниц из карты сайта (если ещё не созданы).
	$pages = array(
		'home'     => array( 'title' => 'Главная', 'template' => '' ),
		'about'    => array( 'title' => 'О нас', 'template' => 'page-about.php' ),
		'gallery'  => array( 'title' => 'Галерея работ', 'template' => 'page-gallery.php' ),
		'order'    => array( 'title' => 'Заказать мероприятие', 'template' => 'page-order.php' ),
		'services' => array( 'title' => 'Наши услуги', 'template' => 'page-services.php' ),
		'studios'  => array( 'title' => 'Интерьерные студии', 'template' => 'page-studios.php' ),
		'contacts' => array( 'title' => 'Контакты', 'template' => 'page-contacts.php' ),
	);

	$created_ids = array();
	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_title'  => $data['title'],
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
				)
			);
			if ( ! is_wp_error( $page_id ) && $data['template'] ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}
			$created_ids[ $slug ] = $page_id;
		} else {
			$created_ids[ $slug ] = $existing->ID;
		}
	}

	if ( ! empty( $created_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_ids['home'] );
	}

	// Регистрация категорий услуг по умолчанию.
	$cats = array(
		'portrait' => 'Портретная съёмка',
		'wedding'  => 'Свадебная съёмка',
		'family'   => 'Семейные и Love Story',
		'content'  => 'Бренд и контент',
		'events'   => 'Мероприятия',
	);
	foreach ( $cats as $slug => $name ) {
		if ( ! term_exists( $slug, 'service_category' ) ) {
			wp_insert_term( $name, 'service_category', array( 'slug' => $slug ) );
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'studiokiss_activate_theme' );

/**
 * Fallback-данные для услуг (используются, если в WP ещё не заполнены записи CPT).
 */
function studiokiss_default_services() {
	$img = STUDIOKISS_THEME_URI . '/assets/images/';
	return array(
		array(
			'id'       => 1,
			'title'    => 'Индивидуальная портретная съёмка',
			'category' => 'portrait',
			'cat_name' => 'Портретная съёмка',
			'price'    => '8 500 ₽',
			'duration' => '2 часа',
			'image'    => $img . 'service-portrait.jpg',
			'excerpt'  => 'Портреты с естественным или студийным светом, помощь с позированием, 25 фото в ретуши.',
		),
		array(
			'id'       => 2,
			'title'    => 'Свадебная фотосессия в студии',
			'category' => 'wedding',
			'cat_name' => 'Свадебная съёмка',
			'price'    => '18 900 ₽',
			'duration' => '3 часа',
			'image'    => $img . 'service-wedding.jpg',
			'excerpt'  => 'Светлый зал с арочными окнами, съёмка утра невесты и пары, цветокоррекция всей серии и 50 кадров в ретуши.',
		),
		array(
			'id'       => 3,
			'title'    => 'Love Story в интерьерном зале',
			'category' => 'family',
			'cat_name' => 'Семейные и Love Story',
			'price'    => '11 500 ₽',
			'duration' => '2 часа',
			'image'    => $img . 'studio-velvet.jpg',
			'excerpt'  => 'Съёмка для пары в зале «Velvet», смена двух образов и отбор всех удачных кадров.',
		),
		array(
			'id'       => 4,
			'title'    => 'Контент-съёмка для бренда и соцсетей',
			'category' => 'content',
			'cat_name' => 'Бренд и контент',
			'price'    => '14 000 ₽',
			'duration' => '3 часа',
			'image'    => $img . 'studio-loft.jpg',
			'excerpt'  => 'Создание визуального контента на месяц: лукбук, детали, предметные кадры и портреты эксперта на циклораме.',
		),
		array(
			'id'       => 5,
			'title'    => 'Семейная фотосессия',
			'category' => 'family',
			'cat_name' => 'Семейные и Love Story',
			'price'    => '10 900 ₽',
			'duration' => '1,5 часа',
			'image'    => $img . 'hero-studio.jpg',
			'excerpt'  => 'Спокойная семейная съёмка без жёсткого позирования — подходит для детей любого возраста.',
		),
		array(
			'id'       => 6,
			'title'    => 'Репортаж закрытого мероприятия',
			'category' => 'events',
			'cat_name' => 'Мероприятия',
			'price'    => '22 000 ₽',
			'duration' => '4 часа',
			'image'    => $img . 'about-team.jpg',
			'excerpt'  => 'Фотосопровождение презентаций, бранчей, воркшопов и камерных праздников. Первые 15 фото для соцсетей — в день события.',
		),
		array(
			'id'       => 7,
			'title'    => 'Fashion-портфолио и модельные тесты',
			'category' => 'portrait',
			'cat_name' => 'Портретная съёмка',
			'price'    => '9 900 ₽',
			'duration' => '2 часа',
			'image'    => $img . 'service-portrait.jpg',
			'excerpt'  => 'Чистый студийный свет, базовые снэпы и редакционные портреты на сером, белом и тёплом фактурном фоне.',
		),
		array(
			'id'       => 8,
			'title'    => 'Имиджевый репортаж свадебного дня',
			'category' => 'wedding',
			'cat_name' => 'Свадебная съёмка',
			'price'    => '45 000 ₽',
			'duration' => '8 часов',
			'image'    => $img . 'service-wedding.jpg',
			'excerpt'  => 'Полное сопровождение от сборов до первого танца, съёмка на две камеры и готовая онлайн-галерея через 14 дней.',
		),
		array(
			'id'       => 9,
			'title'    => 'Каталожная и предметная съёмка',
			'category' => 'content',
			'cat_name' => 'Бренд и контент',
			'price'    => '12 500 ₽',
			'duration' => '3 часа',
			'image'    => $img . 'studio-loft.jpg',
			'excerpt'  => 'Съёмка косметики, аксессуаров, одежды и предметов интерьера для маркетплейсов и интернет-магазинов.',
		),
	);
}

/**
 * Fallback-данные для интерьерных студий.
 */
function studiokiss_default_studios() {
	$img = STUDIOKISS_THEME_URI . '/assets/images/';
	return array(
		array(
			'title'   => 'Зал «Ателье»',
			'area'    => '110 м²',
			'price'   => '3 200 ₽ / час',
			'image'   => $img . 'hero-studio.jpg',
			'excerpt' => 'Арочные окна, льняные шторы, подиумы из травертина и ровный дневной свет с утра до вечера.',
		),
		array(
			'title'   => 'Зал «Loft & Циклорама»',
			'area'    => '95 м²',
			'price'   => '2 900 ₽ / час',
			'image'   => $img . 'studio-loft.jpg',
			'excerpt' => 'Белоснежная угловая циклорама 6×5 м, фактурная штукатурка, бетонный пол и комплект импульсного света Profoto.',
		),
		array(
			'title'   => 'Зал «Velvet»',
			'area'    => '72 м²',
			'price'   => '2 700 ₽ / час',
			'image'   => $img . 'studio-velvet.jpg',
			'excerpt' => 'Небольшой зал с терракотовым бархатным диваном, латунным торшером и мягким закатным светом.',
		),
	);
}

/**
 * Fallback-данные для галереи работ.
 */
function studiokiss_default_gallery() {
	$img = STUDIOKISS_THEME_URI . '/assets/images/';
	return array(
		array( 'title' => 'Утренний свет в зале «Ателье»', 'category' => 'Интерьер', 'image' => $img . 'hero-studio.jpg' ),
		array( 'title' => 'Свадебная история Анны и Максима', 'category' => 'Свадьба', 'image' => $img . 'service-wedding.jpg' ),
		array( 'title' => 'Editorial-портрет для бренда одежды', 'category' => 'Портрет', 'image' => $img . 'service-portrait.jpg' ),
		array( 'title' => 'Зал «Loft & Циклорама» для лукбуков', 'category' => 'Интерьер', 'image' => $img . 'studio-loft.jpg' ),
		array( 'title' => 'Вечерний свет в зале «Velvet»', 'category' => 'Интерьер', 'image' => $img . 'studio-velvet.jpg' ),
		array( 'title' => 'Работа команды над коммерческим проектом', 'category' => 'Закулисье', 'image' => $img . 'about-team.jpg' ),
	);
}

/**
 * Получение URL страницы по slug с безопасным fallback.
 */
function studiokiss_page_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Обработка отправки формы «Заказать мероприятие» (AJAX и обычный POST).
 */
function studiokiss_handle_order_submission() {
	check_ajax_referer( 'studiokiss_order_nonce', 'nonce' );

	$event_type = isset( $_POST['event_type'] ) ? sanitize_text_field( wp_unslash( $_POST['event_type'] ) ) : '';
	$full_name  = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$event_date = isset( $_POST['event_date'] ) ? sanitize_text_field( wp_unslash( $_POST['event_date'] ) ) : '';

	if ( ! $event_type || ! $full_name || ! $phone || ! is_email( $email ) || ! $event_date ) {
		wp_send_json_error( array( 'message' => 'Пожалуйста, корректно заполните все обязательные поля формы.' ), 400 );
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'studiokiss_orders';

	$inserted = $wpdb->insert(
		$table_name,
		array(
			'event_type' => $event_type,
			'full_name'  => $full_name,
			'phone'      => $phone,
			'email'      => $email,
			'event_date' => $event_date,
		),
		array( '%s', '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted ) {
		wp_send_json_error( array( 'message' => 'Не удалось сохранить заявку. Попробуйте позже или позвоните нам.' ), 500 );
	}

	// Уведомление администратора по email (не блокирует ответ при отсутствии SMTP).
	$admin_email = get_option( 'admin_email' );
	$subject     = 'Новая заявка StudioKiss: ' . $event_type;
	$body        = "Мероприятие: {$event_type}\nФИО: {$full_name}\nТелефон: {$phone}\nEmail: {$email}\nДата: {$event_date}\n";
	@wp_mail( $admin_email, $subject, $body );

	wp_send_json_success(
		array(
			'message' => 'Спасибо! Заявка успешно отправлена. Мы свяжемся с вами в течение 30 минут.',
		)
	);
}
add_action( 'wp_ajax_studiokiss_order', 'studiokiss_handle_order_submission' );
add_action( 'wp_ajax_nopriv_studiokiss_order', 'studiokiss_handle_order_submission' );

/**
 * Пункт в админ-панели WordPress для просмотра заявок на мероприятия.
 */
function studiokiss_register_orders_admin_page() {
	add_menu_page(
		'Заявки StudioKiss',
		'Заявки StudioKiss',
		'manage_options',
		'studiokiss-orders',
		'studiokiss_render_orders_admin_page',
		'dashicons-calendar-alt',
		26
	);
}
add_action( 'admin_menu', 'studiokiss_register_orders_admin_page' );

function studiokiss_render_orders_admin_page() {
	global $wpdb;
	$table_name = $wpdb->prefix . 'studiokiss_orders';
	$orders     = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY created_at DESC LIMIT 100" );
	?>
	<div class="wrap">
		<h1>Заявки на мероприятия — StudioKiss</h1>
		<table class="widefat striped" style="margin-top: 16px;">
			<thead>
				<tr>
					<th>ID</th>
					<th>Мероприятие</th>
					<th>ФИО</th>
					<th>Телефон</th>
					<th>Email</th>
					<th>Предполагаемая дата</th>
					<th>Получена</th>
				</tr>
			</thead>
			<tbody>
				<?php if ( $orders ) : ?>
					<?php foreach ( $orders as $order ) : ?>
						<tr>
							<td><?php echo esc_html( $order->id ); ?></td>
							<td><?php echo esc_html( $order->event_type ); ?></td>
							<td><?php echo esc_html( $order->full_name ); ?></td>
							<td><?php echo esc_html( $order->phone ); ?></td>
							<td><?php echo esc_html( $order->email ); ?></td>
							<td><?php echo esc_html( $order->event_date ); ?></td>
							<td><?php echo esc_html( $order->created_at ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="7">Заявок пока нет.</td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}
