<?php
/**
 * Template Name: Контакты
 *
 * @package StudioKiss
 */

get_header();
$contacts = studiokiss_get_contacts();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Как нас найти</span>
		<h1 class="page-hero__title">Контакты</h1>
		<p class="page-hero__lead">Мы работаем ежедневно без выходных. Напишите или позвоните, чтобы уточнить свободные часы или договориться о просмотре залов.</p>
	</div>
</section>

<section class="section">
	<div class="container contacts-grid">
		<div class="contacts-card">
			<h2>Фотостудия «<?php echo esc_html( $contacts['brand'] ); ?>»</h2>
			<p class="contacts-card__lead">Студия для фото- и видеосъёмок, воркшопов и небольших мероприятий в центре Москвы.</p>

			<dl class="contacts-list">
				<div>
					<dt>Адрес</dt>
					<dd><?php echo esc_html( $contacts['address'] ); ?><br><small><?php echo esc_html( $contacts['metro'] ); ?></small></dd>
				</div>
				<div>
					<dt>Телефоны</dt>
					<dd>
						<a href="tel:<?php echo esc_attr( $contacts['phone_href'] ); ?>"><?php echo esc_html( $contacts['phone'] ); ?></a><br>
						<a href="tel:+79264185509"><?php echo esc_html( $contacts['phone_alt'] ); ?></a>
					</dd>
				</div>
				<div>
					<dt>Электронная почта</dt>
					<dd><a href="mailto:<?php echo esc_attr( $contacts['email'] ); ?>"><?php echo esc_html( $contacts['email'] ); ?></a></dd>
				</div>
				<div>
					<dt>График работы</dt>
					<dd><?php echo esc_html( $contacts['hours'] ); ?></dd>
				</div>
			</dl>

			<div class="requisites-box">
				<h3>Реквизиты организации</h3>
				<p><?php echo esc_html( $contacts['legal_name'] ); ?> · ИНН <?php echo esc_html( $contacts['inn'] ); ?> · КПП <?php echo esc_html( $contacts['kpp'] ); ?><br>ОГРН <?php echo esc_html( $contacts['ogrn'] ); ?> · <?php echo esc_html( $contacts['legal_addr'] ); ?></p>
			</div>
		</div>

		<div class="map-card">
			<div class="map-card__canvas" role="img" aria-label="Схема расположения студии на ул. Малая Дмитровка, 24 стр. 2">
				<div class="map-pin">
					<span class="map-pin__dot"></span>
					<div class="map-pin__label">
						<strong>StudioKiss</strong>
						<span>ул. Малая Дмитровка, 24, стр. 2</span>
					</div>
				</div>
				<div class="map-street map-street--1">ул. Малая Дмитровка</div>
				<div class="map-street map-street--2">Садовое кольцо</div>
				<div class="map-metro map-metro--1">Ⓜ Тверская</div>
				<div class="map-metro map-metro--2">Ⓜ Чеховская</div>
			</div>
			<div class="map-card__footer">
				<p><strong>Парковка:</strong> городская платная парковка вдоль улицы и во дворе по предварительному пропуску.</p>
				<a href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>" class="btn btn--accent">Заказать мероприятие</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
