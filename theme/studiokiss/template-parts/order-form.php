<?php
/**
 * Переиспользуемая форма «Заказать мероприятие».
 *
 * @package StudioKiss
 */

$uid = wp_unique_id( 'sk-' );
?>
<form class="order-form" data-order-form novalidate>
	<div class="form-grid">
		<div class="form-field form-field--full">
			<label for="<?php echo esc_attr( $uid . '-event-type' ); ?>">Мероприятие <span class="req">*</span></label>
			<select id="<?php echo esc_attr( $uid . '-event-type' ); ?>" name="event_type" required>
				<option value="">Выберите тип мероприятия или съёмки</option>
				<option value="Свадебная фотосессия">Свадебная фотосессия</option>
				<option value="Индивидуальная портретная съёмка">Индивидуальная портретная съёмка</option>
				<option value="Love Story / Семейная съёмка">Love Story / Семейная съёмка</option>
				<option value="Бренд-съёмка / Лукбук">Бренд-съёмка / Лукбук</option>
				<option value="День рождения / Камерный праздник">День рождения / Камерный праздник</option>
				<option value="Воркшоп / Презентация / Бранч">Воркшоп / Презентация / Бранч</option>
				<option value="Аренда интерьерного зала">Аренда интерьерного зала</option>
			</select>
		</div>

		<div class="form-field">
			<label for="<?php echo esc_attr( $uid . '-full-name' ); ?>">ФИО <span class="req">*</span></label>
			<input type="text" id="<?php echo esc_attr( $uid . '-full-name' ); ?>" name="full_name" placeholder="Иванова Анна Сергеевна" required>
		</div>

		<div class="form-field">
			<label for="<?php echo esc_attr( $uid . '-phone' ); ?>">Телефон <span class="req">*</span></label>
			<input type="tel" id="<?php echo esc_attr( $uid . '-phone' ); ?>" name="phone" placeholder="+7 (999) 123-45-67" required>
		</div>

		<div class="form-field">
			<label for="<?php echo esc_attr( $uid . '-email' ); ?>">Электронная почта <span class="req">*</span></label>
			<input type="email" id="<?php echo esc_attr( $uid . '-email' ); ?>" name="email" placeholder="example@mail.ru" required>
		</div>

		<div class="form-field">
			<label for="<?php echo esc_attr( $uid . '-event-date' ); ?>">Предполагаемая дата <span class="req">*</span></label>
			<input type="date" id="<?php echo esc_attr( $uid . '-event-date' ); ?>" name="event_date" required>
		</div>
	</div>

	<div class="form-actions">
		<button type="submit" class="btn btn--accent btn--lg">Отправить</button>
		<p class="form-note">Нажимая «Отправить», вы соглашаетесь на обработку персональных данных для связи по заявке.</p>
	</div>

	<div class="form-status" data-form-status role="alert" hidden></div>
</form>
