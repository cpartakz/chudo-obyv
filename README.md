# Новостной сайт на Laravel

## Как запустить проект:
1. Скопируйте `.env.example` в `.env`
2. Настройте подключение к базе данных PostgreSQL в `.env`
3. Выполните `composer install`
4. Выполните `php artisan key:generate`
5. Выполните `php artisan migrate` (создаст таблицы)
6. Запустите `php artisan serve`