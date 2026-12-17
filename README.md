# BeautyMax Azərbaycan

Сайт BeautyMax для Азербайджана на PHP с админ-панелью. Без фреймворков и без Composer; база данных — SQLite (файл, отдельный сервер БД не нужен).

## Требования к хостингу

- PHP 8.1+ с расширениями `pdo_sqlite`, `mbstring`, `fileinfo`, `gd` (с WebP)
- Apache с `mod_rewrite` (на nginx — см. ниже)
- Права на запись для `storage/` и `public/uploads/products/`

## Структура папок

```
app/                  код приложения (недоступен из веба)
  admin/              контроллеры админ-панели и авторизация
  seed/               начальные данные: товары и страницы
  bootstrap.php       точка инициализации
  config.php          настройки по умолчанию (переопределяются в app/config.local.php)
  db.php              схема SQLite и первичное заполнение
  helpers.php         общие функции: вывод, товары, страницы, заголовки безопасности
  site.php            маршрутизация сайта, sitemap.xml, robots.txt, API заявок
templates/            шаблоны (недоступны из веба)
  pages/              страницы сайта
  partials/           шапка, подвал, карточки товаров, <head>
  admin/              шаблоны админ-панели
  product.php         страница товара (генерируется из базы)
public/               КОРЕНЬ САЙТА (document root)
  index.php           фронт-контроллер
  admin/              вход в админ-панель: /admin/
  assets/             CSS, JS, шрифты, изображения
  uploads/products/   фото, загруженные через админку (выполнение скриптов запрещено)
storage/              база данных и логи (недоступны из веба, не хранятся в git)
```

## Установка

1. Загрузите проект на хостинг.
2. **Укажите корнем сайта (document root) папку `public/`.** Если хостинг не позволяет поменять корень, корневой `.htaccess` сам перенаправит запросы в `public/` и закроет остальные папки.
3. Дайте права на запись: `storage/`, `storage/logs/`, `public/uploads/products/`.
4. Сразу откройте `https://ваш-домен/admin/` и создайте администратора (e-mail и пароль). Пока администратор не создан, эту форму может открыть любой, поэтому не откладывайте этот шаг.
5. В админке → «Настройки» проверьте контакты и основной адрес сайта (`site_url`): от него строятся canonical, sitemap и Open Graph.
6. После установки SSL раскомментируйте в `public/.htaccess` блок перенаправления на HTTPS и www.

## Локальный запуск

```
php -S 127.0.0.1:8000 -t public public/index.php
```

## Админ-панель (/admin/)

- **Товары** — добавление, редактирование, скрытие, удаление, порядок вывода, фото (лицевая сторона, обратная сторона, фото для карточки). Каталог, фильтры, счётчик товаров, форма заявки и sitemap обновляются автоматически.
- **Страницы** — SEO-заголовок и описание каждой страницы; полный текст страниц «Haqqımızda», KVKK/конфиденциальность, cookies и «Ekspert qeydləri».
- **Заявки** — запросы на поставку и заявки на дилерство с сайта, статусы, экспорт в CSV.
- **Настройки** — телефон, WhatsApp, e-mail, адрес, ссылка на карту, Google Tag Manager, e-mail для уведомлений.
- **Профиль** — смена e-mail и пароля.

## Безопасность

- Код, шаблоны и база вынесены из корня сайта; во всех служебных папках стоит дополнительный запрет `Require all denied`.
- Пароли хранятся через `password_hash`; вход ограничен (5 неудачных попыток за 15 минут с одного IP).
- Сессия админки: cookie `HttpOnly`, `SameSite=Strict`, `Secure` по HTTPS, новый ID сессии при входе, выход по бездействию через 2 часа.
- CSRF-токен на всех формах админки; строгий Content-Security-Policy, `X-Frame-Options: DENY`, `noindex` для админки.
- Загрузка изображений: проверяются MIME и размер, файл перекодируется через GD в WebP со случайным именем; в `uploads/` выполнение скриптов запрещено.
- Все запросы к базе — подготовленные выражения (prepared statements); весь вывод экранируется.
- API заявок: проверка Origin, honeypot против ботов, лимит 5 заявок за 10 минут с одного IP.
- HTML редактируемых страниц очищается от `<script>`, `iframe`, обработчиков `on*` и ссылок `javascript:`.

## SEO

- Адреса страниц сохранены (`/urunler.html`, `/beautymax-fine.html` …); старые адреса `/az/...` отдают 301-редирект на новые.
- Динамические `sitemap.xml` и `robots.txt`.
- Свои title и description у каждой страницы и товара; canonical, Open Graph, разметка `Product` и `BreadcrumbList` (JSON-LD) на страницах товаров.
- Настоящий код ответа 404 для несуществующих страниц.

## nginx

```
root /path/to/project/public;
location / { try_files $uri /index.php?$query_string; }
location = /admin/ { try_files /admin/index.php =404; }
location ~ \.php$ { include fastcgi_params; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; fastcgi_pass unix:/run/php/php-fpm.sock; }
location ^~ /uploads/ { location ~ \.php$ { deny all; } }
```
