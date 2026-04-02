# Laravel REST API - Products & Orders

Простой REST API для управления товарами и заказами.

## Stack

- PHP / Laravel 13
- Docker & Docker Compose
- MySQL 8
- Redis
- Nginx

## Структура проекта

```text
.
├── api/                  # Laravel API, основное приложение
├── nginx/default.conf    # Конфигурация Nginx для проксирования в PHP-FPM
├── .gitattributes        # Нормализация EOL для entrypoint.sh
├── .gitignore            # Исключения для Git
├── Dockerfile            # Сборка контейнера с PHP-FPM и зависимостями проекта
├── docker-compose.yml    # Оркестрация сервисов (app, nginx, mysql, redis)
├── entrypoint.sh         # Скрипт инициализации контейнера c Laravel API
├── README.md             # Документация проекта
```

## Установка и запуск

```bash
git clone https://github.com/vincent-code/laravel-api.git
cd laravel-api
docker compose up
```

Приложение доступно по адресу:
```bash
http://localhost
```

При первом запуске автоматически выполняется:

- установка зависимостей (composer install)
- создание .env
- генерация APP_KEY
- запуск миграций (php artisan migrate)
- запуск сидеров (php artisan db:seed)
- создание symlink storage (php artisan storage:link)


## Очереди (Queue Worker)

Проект использует Redis для обработки очередей.

### Запуск воркера вручную

Подключиться к контейнеру app:
```bash
docker exec -it app bash
```
Запустить воркер:
```bash
php artisan queue:work -v
```

## API Документация

В проекте реализована автоматическая документация API на основе стандарта **OpenAPI (Swagger)**  
с использованием пакета dedoc/scramble.

### Swagger UI

Документация доступна по адресу:

```bash
http://localhost/docs
```
Здесь вы можете:

- просматривать все доступные endpoints
- видеть параметры запросов
- изучать структуру ответов
- тестировать API из браузера

### OpenAPI JSON

Спецификация доступна по адресу:

```bash
http://localhost/docs/api.json
```

## Информация о работе приложения

```bash
http://localhost/telescope
```

## Полезные команды

Войти в MySQL консоль (как autoparts_user)

```bash
docker exec -it mysql mysql -uautoparts_user -psecret
```

Войти в Redis CLI

```bash
docker exec -it redis redis-cli
```

Войти в контейнер nginx
```bash
docker exec -it nginx sh
```

## Возможные ошибки

### Проблема с CRLF в entrypoint.sh

```bash
app | exec /entrypoint.sh: no such file or directory
app exited with code 255
```

Если файл entrypoint.sh был создан на Windows с окончаниями строк CRLF (\r\n), 
а Docker пытается выполнить его в Linux-контейнере, shell может выдать ошибку.

Проверить окончания строк в файле:

```bash
file entrypoint.sh
# Вывод: entrypoint.sh: POSIX shell script, Unicode text, UTF-8 text executable 
```

Если в выводе присутствует "with CRLF line terminators", выполнить:

```bash
dos2unix entrypoint.sh
```