<?php
/**
 * Шапка сайта StudioKiss.
 *
 * @package StudioKiss
 */

$contacts = studiokiss_get_contacts();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( STUDIOKISS_THEME_URI . '/assets/images/favicon.svg' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
	<div class="header-topbar">
		<div class="container header-topbar__inner">
			<div class="header-contacts">
				<a href="tel:<?php echo esc_attr( $contacts['phone_href'] ); ?>" class="header-contacts__link">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					<span><?php echo esc_html( $contacts['phone'] ); ?></span>
				</a>
				<a href="mailto:<?php echo esc_attr( $contacts['email'] ); ?>" class="header-contacts__link">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
					<span><?php echo esc_html( $contacts['email'] ); ?></span>
				</a>
			</div>

			<div class="social-links" aria-label="Социальные сети">
				<a href="<?php echo esc_url( $contacts['socials']['vk'] ); ?>" target="_blank" rel="noopener" class="social-link" aria-label="ВКонтакте" title="ВКонтакте">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.785 16.241s.288-.032.436-.194c.136-.148.132-.427.132-.427s-.02-1.304.587-1.496c.598-.188 1.366 1.259 2.18 1.816.616.422 1.084.33 1.084.33l2.177-.03s1.139-.07.599-.964c-.044-.073-.314-.66-1.618-1.869-1.365-1.265-1.182-1.06.462-3.248 1.001-1.332 1.402-2.145 1.277-2.494-.12-.332-.855-.244-.855-.244l-2.45.015s-.182-.025-.317.056c-.131.079-.216.264-.216.264s-.388 1.032-.906 1.91c-1.093 1.855-1.53 1.953-1.709 1.838-.415-.269-.312-1.077-.312-1.652 0-1.796.272-2.544-.531-2.737-.266-.064-.462-.106-1.143-.113-.873-.009-1.612.003-2.031.208-.278.136-.493.44-.362.457.162.022.528.098.722.362.25.341.241 1.106.241 1.106s.144 2.11-.336 2.371c-.329.18-.781-.187-1.75-1.865-.497-.86-.872-1.81-.872-1.81s-.072-.177-.202-.272c-.156-.115-.375-.152-.375-.152l-2.327.015s-.349.01-.477.162c-.114.135-.009.413-.009.413s1.823 4.265 3.887 6.415c1.894 1.972 4.045 1.842 4.045 1.842h.974z"/></svg>
				</a>
				<a href="<?php echo esc_url( $contacts['socials']['telegram'] ); ?>" target="_blank" rel="noopener" class="social-link" aria-label="Telegram" title="Telegram">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
				</a>
				<a href="<?php echo esc_url( $contacts['socials']['whatsapp'] ); ?>" target="_blank" rel="noopener" class="social-link" aria-label="WhatsApp" title="WhatsApp">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
				</a>
			</div>
		</div>
	</div>

	<div class="header-main">
		<div class="container header-main__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( $contacts['brand'] ); ?>">
				<span class="brand__mark" aria-hidden="true">
					<svg viewBox="0 0 48 48" width="44" height="44" xmlns="http://www.w3.org/2000/svg" focusable="false">
						<circle cx="24" cy="24" r="24" fill="#1b1817"/>
						<circle cx="24" cy="24" r="19.5" fill="none" stroke="#c9826a" stroke-width="1.25"/>
						<text x="24" y="25.5" text-anchor="middle" dominant-baseline="central" font-family="Cormorant Garamond, Georgia, serif" font-size="20" font-weight="700" letter-spacing="0.5" fill="#faf7f4">SK</text>
					</svg>
				</span>
				<span class="brand__text">
					<strong class="brand__name"><?php echo esc_html( $contacts['brand'] ); ?></strong>
					<small class="brand__tag"><?php echo esc_html( $contacts['tagline'] ); ?></small>
				</span>
			</a>

			<button class="nav-toggle" id="nav-toggle" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="main-nav">
				<span></span><span></span><span></span>
			</button>

			<nav class="main-nav" id="main-nav" aria-label="Основное меню">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'main-nav__list',
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<ul class="main-nav__list">
						<li><a href="<?php echo esc_url( studiokiss_page_url( 'home' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Главная</a></li>
						<li><a href="<?php echo esc_url( studiokiss_page_url( 'about' ) ); ?>" class="<?php echo is_page( 'about' ) ? 'is-active' : ''; ?>">О нас</a></li>
						<li><a href="<?php echo esc_url( studiokiss_page_url( 'gallery' ) ); ?>" class="<?php echo is_page( 'gallery' ) ? 'is-active' : ''; ?>">Галерея работ</a></li>
						<li><a href="<?php echo esc_url( studiokiss_page_url( 'services' ) ); ?>" class="<?php echo is_page( 'services' ) ? 'is-active' : ''; ?>">Наши услуги</a></li>
						<li><a href="<?php echo esc_url( studiokiss_page_url( 'studios' ) ); ?>" class="<?php echo is_page( 'studios' ) ? 'is-active' : ''; ?>">Интерьерные студии</a></li>
						<li><a href="<?php echo esc_url( studiokiss_page_url( 'contacts' ) ); ?>" class="<?php echo is_page( 'contacts' ) ? 'is-active' : ''; ?>">Контакты</a></li>
					</ul>
					<?php
				}
				?>
				<a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>" class="btn btn--accent btn--sm header-cta">Заказать мероприятие</a>
			</nav>
		</div>
	</div>
</header>

<main class="site-main" id="main-content">
