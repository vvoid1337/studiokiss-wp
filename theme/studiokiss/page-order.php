<?php
/**
 * Template Name: Заказать мероприятие
 *
 * @package StudioKiss
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Онлайн-заявка</span>
		<h1 class="page-hero__title">Заказать мероприятие</h1>
		<p class="page-hero__lead">Заполните короткую форму — мы проверим расписание залов и перезвоним для уточнения деталей.</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="order-panel">
			<div class="order-panel__intro">
				<span class="eyebrow eyebrow--light">Поддержка 7 дней в неделю</span>
				<h2 class="section-title section-title--light">Детали заявки</h2>
				<p>Подберём зал, фотографа, декоратора, кейтеринг и удобное время для съёмки.</p>
				<ul class="order-panel__perks">
					<li>Ответ менеджера в течение 30 минут</li>
					<li>Гибкие условия переноса даты</li>
					<li>Бесплатный предварительный просмотр залов</li>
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
