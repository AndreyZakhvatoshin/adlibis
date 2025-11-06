# Adlibis - Проект на Laravel

## Описание проекта

Веб-приложение, разработанное на фреймворке Laravel (версия 12). Проект представляет собой современное веб-приложение, использующее лучшие практики разработки и современные технологии.

## Архитектура проекта

- **Backend**: Laravel 12 (PHP 8.2+)
- **База данных**: MySQL 8.0
- **Контейнеризация**: Docker
- **API**: Laravel Sanctum для аутентификации API

## Технологии

- **PHP 8.2+** - Язык программирования
- **Laravel 12** - Фреймворк веб-приложения
- **Laravel Sanctum** - Аутентификация API
- **MySQL 8.0** - Реляционная база данных
- **Nginx** - Веб-сервер
- **Docker** - Контейнеризация
- **Spatie Laravel Data** - Управление данными

## Структура проекта

```
.
├── compose.yml          # Конфигурация Docker Compose
├── backend/            # Основной код Laravel-приложения
└── docker/             # Docker-файлы и конфигурации
```

## Установка и запуск

### Требования

- Docker
- Docker Compose

### Запуск с помощью Docker

1. Клонируйте репозиторий:
   ```bash
   git clone https://github.com/AndreyZakhvatoshin/adlibis.git
   cd adlibis
   ```

2. Запустите контейнеры:
   ```bash
   docker compose up -d
   ```

3. Установите зависимости и выполните миграции:
   ```bash
   cp .env.example .env
   
   # Установите зависимости Composer
   docker-compose exec php composer install
   
   # Сгенерируйте ключ приложения
   docker-compose exec php php artisan key:generate
   
   # Выполните миграции базы данных
   docker-compose exec php php artisan migrate
   ```

4. Приложение будет доступно по адресу: http://localhost:8000

## Конфигурация сервисов

### База данных (MySQL)
- Хост: `localhost`
- Порт: `3306`
- Имя базы данных: `laravel_db`
- Пользователь: `laravel`
- Пароль: `laravel`
- Root пароль: `root`

### Веб-сервер (Nginx)
- Порт: `8000`
- Доступ: http://localhost:8000

## Структура Docker-контейнеров

- **php**: Контейнер Laravel приложения
- **nginx**: Веб-сервер
- **db**: База данных MySQL
