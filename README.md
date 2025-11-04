# Booking Test — Laravel module

Небольшой Laravel-модуль для управления гидами и бронированиями охотничьих туров.

Содержание
- Модели: `Guide`, `HuntingBooking`
- Миграции: создание таблиц `guides` и `hunting_bookings` (есть уникальный индекс по `guide_id,date`)
- API:
  - `GET /api/guides` — список активных гидов (опционально фильтры как `min_experience`)
  - `POST /api/bookings` — создать новое бронирование

Ключевая логика бронирования
- Проверка наличия брони у выбранного гида на ту же дату (валидация + уникальный индекс БД)
- Ограничение `participants_count` <= 10
- Валидация даты — не в прошлом (`date` >= today)

Установка и быстрый старт

1. Клонируйте репозиторий и установите зависимости

```bash
composer install
```

2. Настройте `.env` (скопируйте `.env.example` и укажите параметры БД)

```bash
cp .env.example .env
php artisan key:generate
```

3. Примените миграции

```bash
php artisan migrate
```

API: описание и примеры

1) Получить список активных гидов

- Метод: GET
- URL: `/api/guides`
- Пример ответа: 200 OK, JSON-массив гидов (поля: `id`, `name`, `experience_years`, `is_active`)
- Поддерживаемый фильтр: `min_experience` (integer)


2) Создать новое бронирование

- Метод: POST
- URL: `/api/bookings`
- Тело JSON (пример):

```json
{
  "tour_name": "Morning Hunt",
  "hunter_name": "Ivan",
  "guide_id": 1,



  "date": "2025-11-10",
  "participants_count": 4
}
```

- Правила валидации:
  - `tour_name`: required|string|max:255
  - `hunter_name`: required|string|max:255
  - `guide_id`: required|exists:guides,id
  - `date`: required|date|after_or_equal:today
  - `participants_count`: required|integer|min:1|max:10
  - Дополнительно: проверка, что для `guide_id` нет брони на ту же `date` (валидатор)

- Успешный ответ: 201 Created с данными созданного бронирования
- Ошибки валидации: 422 Unprocessable Entity с полями ошибок


