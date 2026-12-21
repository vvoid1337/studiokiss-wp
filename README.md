# StudioKiss

Адаптивная тема WordPress (v1.0.0) для фотостудии StudioKiss. Делалась под WordPress 6.0+ и PHP 7.4+.

## Установка

1. Скопируйте папку `theme/studiokiss` в `<wordpress>/wp-content/themes/studiokiss` (либо запакуйте в zip и загрузите через админку WordPress).
2. Перейдите в **Внешний вид -> Темы** и активируйте **StudioKiss**.

## Что создаётся после активации

- 7 страниц: Главная, О нас, Галерея работ, Заказать мероприятие, Наши услуги, Интерьерные студии, Контакты.
- 3 типа записей (CPT): `service` (услуги), `studio` (интерьерные залы), `gallery_item` (галерея).
- Таксономия `service_category` для фильтрации услуг.
- Таблица `{$wpdb->prefix}studiokiss_orders` для заявок с формы.
- Раздел «Заявки StudioKiss» (`studiokiss-orders`) в админке, показывает последние 100 заявок.

## Основные файлы (`theme/studiokiss/`)

- `style.css` — заголовок и метаданные темы
- `screenshot.png` — превью в админке
- `functions.php` — регистрация CPT и таксономии, создание страниц и таблицы, AJAX-обработчик заявок
- `header.php`, `footer.php`, `front-page.php`, `single.php`, `index.php`, `404.php`
- `page-about.php`, `page-services.php`, `page-gallery.php`, `page-studios.php`, `page-order.php`, `page-contacts.php`
- `template-parts/order-form.php` — форма заказа
- `assets/` — стили (`css/main.css`), скрипты (`js/main.js`) и картинки (`images/`)
