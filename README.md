# Kinotower: админка и REST API

Laravel 12 · PHP 8.4 · MySQL 8.4 · OSPanel.

Три этапа: база, модели и авторизация администратора; CRUD админки;
REST API с каталогом, справочниками, регистрацией, токенами и личными отзывами/оценками.

[Инструкция и все эндпоинты](docs/CLASSROOM.md).

Запуск: `php artisan migrate --seed`, затем `php artisan serve`.
Админка: http://127.0.0.1:8000/admin/login
API: http://127.0.0.1:8000/api/v1/films

Для новой копии сначала установите зависимости Composer, настройте собственный `.env`
и выполните `php artisan key:generate`.

Проверки: `php artisan test`. Тестовая база изолирована от рабочей.
