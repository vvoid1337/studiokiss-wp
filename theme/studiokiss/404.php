<?php
/**
 * Страница 404.
 *
 * @package StudioKiss
 */

get_header();
?>
<section class="section" style="text-align: center; padding: 120px 0;">
	<div class="container">
		<span class="eyebrow">Ошибка 404</span>
		<h1 style="font-size: 3rem; margin: 12px 0;">Страница не найдена</h1>
		<p style="margin-bottom: 28px; color: var(--muted);">Возможно, ссылка устарела или страница была перемещена.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--accent btn--lg">Вернуться на главную</a>
	</div>
</section>
<?php
get_footer();
