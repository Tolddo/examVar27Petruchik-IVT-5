# Экзамен; Билет 27; Петручик Вадим; ИВТ-5;

Теория (Ответы даны в письменной форме):

1) Что такое SSR и как Laravel может быть использован с Nuxt или Inertia.js?
2) Преимущества REST API и GraphQL.

Практическое задание:

1) Реализуйте API с аутентификацией Sanctum и защитой CORS, который используется внешним фронтендом.

## Что реализовано

- регистрация пользователя через API;
- вход пользователя и выдача токена Laravel Sanctum;
- выход пользователя с удалением текущего токена;
- защищенный маршрут профиля пользователя;
- защищенный CRUD для таблицы автомобилей;
- CORS для запросов с внешнего фронтенда;
- отдельный frontend на Node.js;
- миграции и заполнение базы тестовыми данными;
- Form Request для валидации автомобилей;
- API Resource для JSON-ответов;
- feature-тесты для проверки API, Sanctum и CORS.

## Требования

- PHP 8.3;
- Composer;
- MySQL;
- Node.js;

Проект проверялся на локальном сервере с MySQL на `127.0.0.1:3306`.
Laravel API запускался на `http://127.0.0.1:8000`, внешний frontend запускался на `http://127.0.0.1:5173`.

## Структура проекта

- `app\Http\Controllers\Api\AuthController.php` - регистрация, вход, профиль и выход;
- `app\Http\Controllers\Api\CarController.php` - CRUD автомобилей;
- `app\Http\Requests\CarRequest.php` - правила валидации автомобиля;
- `app\Http\Resources\CarResource.php` - формат ответа для автомобиля;
- `database\migrations` - миграции таблиц;
- `database\seeders\DatabaseSeeder.php` - тестовый пользователь и автомобили;
- `routes\api.php` - API-маршруты;
- `config\cors.php` - настройки CORS;
- `frontend` - внешний клиент;
- `tests\Feature\SanctumApiTest.php` - тесты API.

## Подготовка базы данных

Создал базу данных MySQL:

```sql
CREATE DATABASE exam_var27_petruchik_ivt5
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

## Настройка backend

Открыл PowerShell и перешел в папку проекта:

```powershell
cd I:\WEBProgr\examVar27Petruchik-IVT-5
```

Установил зависимости Laravel:

```powershell
composer install
```

Создал файл `.env` на основе примера:

```powershell
copy .env.example .env
```

В файле `.env` указал подключение к базе данных:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=exam_var27_petruchik_ivt5
DB_USERNAME=root
DB_PASSWORD=ваш_пароль
```

Также в `.env` указал адрес внешнего фронтенда:

```env
FRONTEND_URL=http://127.0.0.1:5173,http://localhost:5173
```

Сгенерировал ключ приложения:

```powershell
php artisan key:generate
```

Создал таблицы и заполнил базу тестовыми данными:

```powershell
php -d sys_temp_dir=C:\Users\Toldo\AppData\Local\Temp artisan migrate:fresh --seed
```

Запустил backend:

```powershell
php -d sys_temp_dir=C:\Users\Toldo\AppData\Local\Temp artisan serve
```

Backend доступен по адресу:

```text
http://127.0.0.1:8000
```

## Запуск frontend

Открыл второе окно PowerShell:

```powershell
cd I:\WEBProgr\examVar27Petruchik-IVT-5\frontend
node server.js
```

Frontend доступен по адресу:

```text
http://127.0.0.1:5173
```

Через эту страницу проверил регистрацию, вход, просмотр профиля и операции с автомобилями.

## Тестовый пользователь

После выполнения сидера доступен пользователь:

```text
email: student@example.com
password: password
```

Или уже мною созданный

```text
email: Vadim@gmail.com
password: qwerty
```


Можно использовать его для входа или зарегистрировать нового пользователя через форму.

## Основные API-маршруты

Публичные маршруты:

```text
GET  /api/ping
POST /api/register
POST /api/login
```

Защищенные маршруты:

```text
GET    /api/profile
POST   /api/logout
GET    /api/cars
POST   /api/cars
GET    /api/cars/{id}
PUT    /api/cars/{id}
PATCH  /api/cars/{id}
DELETE /api/cars/{id}
```

Для доступа к защищенным маршрутам передается заголовок:

```text
Authorization: Bearer TOKEN
```

## Проверка CORS

Backend и frontend работают на разных адресах:

```text
backend:  http://127.0.0.1:8000
frontend: http://127.0.0.1:5173
```

При запросах с frontend в DevTools можно увидеть:

- `Origin: http://127.0.0.1:5173`;
- `Authorization: Bearer ...`;
- `Access-Control-Allow-Origin: http://127.0.0.1:5173`.

Это показывает, что внешний фронтенд обращается к API, а CORS разрешает такой запрос.

## Проверка через PowerShell

Вход:

```powershell
$login = Invoke-RestMethod `
  -Uri http://127.0.0.1:8000/api/login `
  -Method Post `
  -ContentType "application/json" `
  -Body '{"email":"student@example.com","password":"password","device_name":"external-frontend"}'

$token = $login.access_token
```

Профиль:

```powershell
Invoke-RestMethod `
  -Uri http://127.0.0.1:8000/api/profile `
  -Headers @{ Authorization = "Bearer $token" }
```

Список автомобилей:

```powershell
Invoke-RestMethod `
  -Uri http://127.0.0.1:8000/api/cars `
  -Headers @{ Authorization = "Bearer $token" }
```

## Тесты

Для проверки работы API выполнил команду:

```powershell
php -d sys_temp_dir=C:\Users\Toldo\AppData\Local\Temp artisan test
```

Тесты проверяют регистрацию, вход, закрытые маршруты, CRUD автомобилей и CORS.
Тесты прошли успешно, результат выполнения команды вставил в конец видео.

