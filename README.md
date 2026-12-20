# StudioKiss — тема WordPress

Адаптивная тема WordPress для фотостудии StudioKiss (версия `1.0.0`).

## Требования

- WordPress `6.0+`
- PHP `7.4+`

## Структура проекта

```text
theme/studiokiss/
├── style.css                  # Заголовок и метаданные темы
├── screenshot.png             # Превью темы в админке
├── functions.php              # CPT, таксономия, AJAX-заявки, таблица БД, создание страниц
├── header.php                 # Шапка сайта
├── footer.php                 # Подвал сайта
├── front-page.php             # Главная страница
├── page-about.php             # О нас
├── page-services.php          # Наши услуги (фильтр и пагинация)
├── page-gallery.php           # Галерея работ
├── page-studios.php           # Интерьерные студии
├── page-order.php             # Заказать мероприятие
├── page-contacts.php          # Контакты
├── single.php                 # Шаблон записи
├── index.php                  # Fallback-шаблон
├── 404.php                    # Страница 404
├── template-parts/
│   └── order-form.php         # Форма заявки
└── assets/
    ├── css/main.css
    ├── js/main.js
    └── images/                # Изображения темы
```

## Установка и запуск

1. Скопируйте папку `theme/studiokiss` в директорию тем WordPress:
   ```text
   <wordpress>/wp-content/themes/studiokiss
   ```
2. В админке WordPress перейдите в **Внешний вид → Темы** и активируйте **StudioKiss**.

Если удобнее устанавливать через загрузку архива в админке, запакуйте папку `theme/studiokiss` в `.zip` (внутри архива должна быть корневая папка `studiokiss/`) и загрузите через **Внешний вид → Темы → Добавить новую → Загрузить тему**.

## Что создаётся при активации

- 7 страниц: Главная, О нас, Галерея работ, Заказать мероприятие, Наши услуги, Интерьерные студии, Контакты.
- Пользовательские типы записей: `service` (Услуги), `studio` (Интерьерные студии), `gallery_item` (Галерея работ) и таксономия `service_category` (Категории услуг).
- Таблица `{$wpdb->prefix}studiokiss_orders` для хранения заявок с формы.
- Раздел в админке **«Заявки StudioKiss»** (`studiokiss-orders`) для просмотра последних 100 заявок.
