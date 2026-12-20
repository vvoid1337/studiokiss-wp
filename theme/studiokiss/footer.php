<?php
/**
 * Подвал сайта StudioKiss.
 *
 * @package StudioKiss
 */

$contacts = studiokiss_get_contacts();
?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-col footer-col--brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand brand--light">
				<span class="brand__mark" aria-hidden="true"><svg viewBox="0 0 48 48" width="44" height="44" xmlns="http://www.w3.org/2000/svg" focusable="false"><circle cx="24" cy="24" r="24" fill="#26211f"/><circle cx="24" cy="24" r="20.5" fill="none" stroke="#c9826a" stroke-width="1.4"/><text x="24" y="25.5" text-anchor="middle" dominant-baseline="central" font-family="Cormorant Garamond, Georgia, serif" font-size="20" font-weight="700" letter-spacing="0.5" fill="#faf7f4">SK</text></svg></span>
				<span class="brand__text">
					<strong class="brand__name"><?php echo esc_html( $contacts['brand'] ); ?></strong>
					<small class="brand__tag"><?php echo esc_html( $contacts['tagline'] ); ?></small>
				</span>
			</a>
			<p class="footer-desc">Фотостудия в центре Москвы: три интерьерных зала, коммерческие и частные съёмки, аренда под мероприятия.</p>
			<div class="social-links social-links--light" aria-label="Социальные сети">
				<a href="<?php echo esc_url( $contacts['socials']['vk'] ); ?>" target="_blank" rel="noopener" class="social-link" aria-label="ВКонтакте">VK</a>
				<a href="<?php echo esc_url( $contacts['socials']['telegram'] ); ?>" target="_blank" rel="noopener" class="social-link" aria-label="Telegram">TG</a>
				<a href="<?php echo esc_url( $contacts['socials']['whatsapp'] ); ?>" target="_blank" rel="noopener" class="social-link" aria-label="WhatsApp">WA</a>
			</div>
		</div>

		<div class="footer-col">
			<h3 class="footer-title">Навигация</h3>
			<ul class="footer-menu">
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'home' ) ); ?>">Главная</a></li>
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'about' ) ); ?>">О нас</a></li>
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'gallery' ) ); ?>">Галерея работ</a></li>
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>">Заказать мероприятие</a></li>
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'services' ) ); ?>">Наши услуги</a></li>
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'studios' ) ); ?>">Интерьерные студии</a></li>
				<li><a href="<?php echo esc_url( studiokiss_page_url( 'contacts' ) ); ?>">Контакты</a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h3 class="footer-title">Контакты</h3>
			<ul class="footer-contacts">
				<li><?php echo esc_html( $contacts['address'] ); ?></li>
				<li><a href="tel:<?php echo esc_attr( $contacts['phone_href'] ); ?>"><?php echo esc_html( $contacts['phone'] ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( $contacts['email'] ); ?>"><?php echo esc_html( $contacts['email'] ); ?></a></li>
				<li><?php echo esc_html( $contacts['hours'] ); ?></li>
			</ul>
		</div>

		<div class="footer-col">
			<h3 class="footer-title">Реквизиты организации</h3>
			<ul class="footer-requisites">
				<li><strong><?php echo esc_html( $contacts['legal_name'] ); ?></strong></li>
				<li>ИНН: <?php echo esc_html( $contacts['inn'] ); ?></li>
				<li>КПП: <?php echo esc_html( $contacts['kpp'] ); ?></li>
				<li>ОГРН: <?php echo esc_html( $contacts['ogrn'] ); ?></li>
				<li>Юр. адрес: <?php echo esc_html( $contacts['legal_addr'] ); ?></li>
			</ul>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container footer-bottom__inner">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $contacts['legal_name'] ); ?> — фотостудия «<?php echo esc_html( $contacts['brand'] ); ?>». Все права защищены.</p>
			<p class="footer-bottom__note">Тема WordPress: StudioKiss</p>
		</div>
	</div>
</footer>

<div class="toast" id="sk-toast" role="status" aria-live="polite" hidden></div>

<div class="lightbox" id="sk-lightbox" role="dialog" aria-modal="true" aria-label="Просмотр фотографии" hidden>
	<button type="button" class="lightbox__close" id="sk-lightbox-close" aria-label="Закрыть">&times;</button>
	<figure class="lightbox__figure">
		<img src="" alt="" id="sk-lightbox-img">
		<figcaption id="sk-lightbox-caption"></figcaption>
	</figure>
</div>

<?php wp_footer(); ?>
</body>
</html>
