# Библиотека — ЛПР 18–20

Алдажаров Диас Андреевич, П-24-68б, вариант №1. Laravel 12, PHP 8.3+, Composer 2, MySQL 8 / MariaDB 10.6+.

## Запуск на OSPanel 6

1. Откройте консоль OSPanel с PHP 8.3/8.4 и запущенным модулем MySQL.
2. Перейдите в папку проекта. Если проекта ещё нет:
   `git clone https://github.com/astkadr/lpr-aldazharov.git`.
3. Если проект уже скачан, выполните `git pull` (сначала сохраните свои изменения).
4. Если .env ещё нет, выполните `copy .env.example .env`.
5. В .env настройте DB_HOST (127.0.0.1 или имя модуля, например MySQL-8.4), DB_PORT, DB_USERNAME и DB_PASSWORD согласно OSPanel. DB_DATABASE=lpr_aldazharov.
6. Если APP_KEY пуст, после установки библиотек выполните `php artisan key:generate`.
7. В .env запишите полученный от преподавателя LAB_CODE.

```bat
composer install
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan serve --port=8101
```

При первом migrate согласитесь создать БД, если Laravel предложит это. Или создайте пустую БД lpr_aldazharov в phpMyAdmin/HeidiSQL самостоятельно. Сидер запускайте один раз на пустых таблицах. Для чистой учебной БД можно выполнить `php artisan migrate:fresh --seed`, но команда **удаляет все таблицы и данные**; не используйте её с важными данными.

Откройте http://127.0.0.1:8101/books.

Если composer.lock уже создан при ЛПР 18 и Composer сообщает о недостающем fakerphp/faker, выполните `composer update` в учебном проекте.

## Веб-страницы

- /books — CRUD, 4 книги на страницу, сортировка по названию, поиск и фильтры.
- /books/create — форма добавления; /books/{id}/edit — редактирование.
- /authors — список авторов, число книг, добавление, каскадное удаление с предупреждением.
- /catalog — прежний каталог ЛПР 18, теперь использует те же данные MySQL.
- /catalog/stats — статистика, /feedback — форма обратной связи.

Миграции создают 4 автора и 13 книг через отдельный сидер; genre и book_genre реализуют связь многие-ко-многим. ISBN в фабриках учебные. Для ЛПР18 статический набор сохранён в истории Git; README-LPR18.md и ОТЧЁТ.md относятся именно к той версии.

Отчёт №19: ОТЧЁТ-19.md. Реальные наблюдения, ошибки и контрольные точки заполняются после запуска на вашем ПК.

## ЛПР 20 — REST API

Коды с доски:
- ЛПР18: U5-WGTH
- ЛПР19: L4-GBDA
- ЛПР20: K9-SWAT

В актуальной версии нужен `LAB_CODE=K9-SWAT` в **.env**, а не только .env.example. Для проверки более ранних отчётов используйте соответствующие коды и версии проекта из истории Git.

После обновления из ЛПР 19 выполните в консоли OSPanel (существующая БД останется):
```bat
composer update
php artisan config:clear
php artisan migrate
php artisan db:seed --class=ApiUserSeeder
php artisan serve --port=8101
```
Если БД новая и книги ещё не создавались, вместо отдельного ApiUserSeeder выполните `php artisan db:seed` один раз.

Учебная локальная авторизация: student@example.test / Library-Lab20! (только local). Это демонстрационный пароль, не реальный секрет; не используйте его в опубликованном приложении. Можно изменить LAB_API_EMAIL и LAB_API_PASSWORD в .env и заново выполнить ApiUserSeeder, затем изменить переменные в Postman. Токены не хранятся в Git.

В Postman импортируйте оба JSON из папки postman, выберите Environment LPR20 aldazharov, затем Run collection. Коллекция сама получает токен, выбирает автора, создаёт тестовую книгу, меняет и удаляет её. Повторный запуск не должен создавать дубликаты. Запуск требует хотя бы одного автора.

| Метод | URL | Код |
|---|---|---|
| GET | /api/ping | 200 |
| GET | /api/books?q=...&sort=-pages&per_page=2 | 200 |
| GET | /api/books/{book} | 200 / 404 |
| POST | /api/login | 200 / 401 / 422 |
| POST | /api/books | 201 / 401 / 422 |
| PATCH | /api/books/{book} | 200 / 401 / 404 / 422 |
| PUT | /api/books/{book} | 200 / 401 / 404 / 422 |
| DELETE | /api/books/{book} | 204 / 401 / 404 |
| GET | /api/books-stats | 200 |
| GET | /api/authors | 200 |

Изменяющие запросы требуют Bearer token. В JSON используется формат A (snake_case, true/false, meta.student, meta.lesson; при 422 — errors). DELETE 204 без тела, идентификаторы — в X-Student и X-Lesson. Статистика: max(pages) по всем книгам и по авторам. Журнал api_logs хранит метод, путь, код, длительность и время, но не токены и не тела запросов. Middleware зарегистрировано глобально с проверкой префикса api для регистрации 404/405, включая адреса без совпавших маршрутов.

Отчёт: ОТЧЁТ-20.md. Реальные результаты фиксируйте при запуске, без выдуманных скриншотов.
