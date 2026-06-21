# Видеохостинг

Студенческий проект видеохостинга с микросервисной архитектурой, real-time обновлениями через WebSocket и OAuth-авторизацией через GitHub.

---

## Архитектура

```
┌──────────┐     ┌─────────────┐     ┌──────────────────┐
│  Браузер │────▶│    Nginx     │────▶│  Laravel (SSR)   │
│          │     │   :443 HTTPS │     │  php-fpm:9000    │
│  React   │     │              │     │  Авторизация     │
│  WebSocket│    │              │     │  CRUD видео      │
└──────────┘     │              │     │  Redis Publish   │
                 └──────┬───────┘     └────────┬─────────┘
                        │                      │
                        │                      ▼
                        │              ┌───────────────┐
                        │              │     Redis     │
                        │              │   Pub/Sub     │
                        │              └───────┬───────┘
                        │                      │
                        ▼                      ▼
                 ┌──────────────┐     ┌──────────────────┐
                 │   FastAPI    │◀────│   Redis Subscribe │
                 │   :8000      │     └──────────────────┘
                 │   REST API   │
                 │   WebSocket  │──────────▶ Браузер (React)
                 └──────┬───────┘
                        │
                        ▼
                 ┌──────────────┐
                 │    MySQL     │
                 │    :3306     │
                 └──────────────┘
```

---

## Стек технологий

| Слой | Технология | Назначение |
|------|------------|------------|
| Reverse Proxy | Nginx (Alpine) | HTTPS, маршрутизация, WebSocket proxy |
| SSR + Логика | Laravel 13 + PHP-FPM 8.2 | Авторизация, CRUD, Redis publish |
| API + Real-time | FastAPI (Python 3.11) + Uvicorn | REST API, WebSocket, Redis subscribe |
| База данных | MySQL 8.0 | Хранение всех данных |
| Брокер | Redis 7 (Alpine) | Pub/Sub между сервисами |
| Фронтенд | Blade + Tailwind CSS + React | SSR + реактивные компоненты |
| Контейнеризация | Docker Compose | 5 изолированных сервисов |

---

## Функционал

### 🔐 Аутентификация
- Регистрация и вход по email/паролю (Laravel Breeze)
- OAuth-авторизация через GitHub (Laravel Socialite)
- Гостевой пользователь не видит защищённые страницы

### 🎬 Видео
- Загрузка видео с превью (до 10 ГБ)
- Просмотр видео с кастомным плеером
- Real-time счётчики просмотров, лайков (React + WebSocket)
- Редактирование и удаление только своих видео (Policy)
- Рандомизированная лента на главной

### 👥 Социальное
- Комментарии через REST API (FastAPI)
- Лайки с real-time обновлением
- Подписка/отписка на каналы
- Страница канала пользователя

### ⚡ Real-time
- Просмотры обновляются мгновенно у всех зрителей
- Лайки обновляются мгновенно
- Цепочка: **Laravel → Redis Publish → FastAPI Subscribe → WebSocket → React**

---

## Быстрый запуск

### Требования
- Docker и Docker Compose
- WSL (для Windows) или Linux

### 1. Клонирование и настройка

```bash
git clone <repo-url>
cd videohosting
cp .env.example laravel/.env
```

### 2. Настройка hosts

Добавить в `C:\Windows\System32\drivers\etc\hosts` (Windows) или `/etc/hosts` (Linux/Mac):

```
127.0.0.1 vh.khalitov.ai-info.ru
127.0.0.1 api.vh.khalitov.ai-info.ru
```

### 3. Генерация SSL-сертификатов

```bash
cd nginx/certs

openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout vh.khalitov.ai-info.ru.key \
  -out vh.khalitov.ai-info.ru.crt \
  -subj "/CN=vh.khalitov.ai-info.ru"

openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout api.vh.khalitov.ai-info.ru.key \
  -out api.vh.khalitov.ai-info.ru.crt \
  -subj "/CN=api.vh.khalitov.ai-info.ru"

cd ../..
```

### 4. Запуск

```bash
docker compose up -d --build
```

### 5. Миграции и сидеры

```bash
docker compose exec laravel php artisan migrate
docker compose exec laravel php artisan db:seed
```

### 6. Сборка фронтенда

```bash
docker compose exec laravel npm run build
```

### 7. Доступ

| Ресурс | URL |
|--------|-----|
| Сайт | https://vh.khalitov.ai-info.ru |
| API | https://api.vh.khalitov.ai-info.ru/health |
| Тестовый аккаунт | `test@example.com` / `password` |

> ⚠️ При первом открытии браузер предупредит о недоверенном сертификате — нажмите «Дополнительно» → «Всё равно перейти».

---

## Структура проекта

```
videohosting/
├── docker-compose.yml           # 5 сервисов: nginx, laravel, fastapi, mysql, redis
├── .env.example                 # Пример переменных окружения
├── .gitignore                   # Исключения Git
├── README.md                    # Документация
│
├── nginx/                       # Конфигурация Nginx
│   ├── nginx.conf               # 2 server-блока, HTTPS, WebSocket proxy
│   └── certs/                   # SSL-сертификаты
│
├── laravel/                     # Laravel-приложение
│   ├── Dockerfile               # PHP-FPM + Node.js + Composer
│   ├── entrypoint.sh            # Скрипт запуска
│   ├── php.ini                  # Настройки PHP
│   └── ...                      # Стандартная структура Laravel
│
├── fastapi/                     # FastAPI-приложение
│   ├── Dockerfile               # Python 3.11 + Uvicorn
│   ├── requirements.txt         # Python-зависимости
│   ├── main.py                  # Точка входа, CORS, lifespan
│   ├── database.py              # Подключение к MySQL (async)
│   ├── models.py                # SQLAlchemy модели
│   ├── redis_subscriber.py      # Подписка на Redis каналы
│   └── routers/                 # API-роутеры
│       ├── __init__.py
│       ├── videos.py            # REST: видео, лайки, комментарии
│       └── ws.py                # WebSocket-менеджер
│
└── mysql/                       # Данные MySQL (volume)
```

---

## База данных

### ER-диаграмма

```
┌──────────┐     ┌──────────┐     ┌──────────────┐
│  users   │────▶│  videos  │────▶│   comments   │
│          │ 1:N │          │ 1:N │              │
│  id (PK) │     │  id (PK) │     │  id (PK)     │
│  name    │     │  user_id │     │  user_id (FK)│
│  email   │     │  title   │     │  video_id(FK)│
│  channel │     │  file    │     │  body        │
└────┬─────┘     └────┬─────┘     └──────────────┘
     │                │
     │         ┌──────┴──────┐     ┌──────────────┐
     │         │    likes    │     │subscriptions │
     │         │  user_id    │     │ subscriber_id│
     └─────────│  video_id   │     │ channel_id   │
               │  UNIQUE     │     │  UNIQUE      │
               └─────────────┘     └──────────────┘
```

### Таблицы и связи

| Таблица | Поля | Связи |
|---------|------|-------|
| **users** | id, name, email, password, github_id, channel_name, avatar | 1:N videos, 1:N comments, 1:N likes |
| **videos** | id, user_id (FK), title, description, file_path, thumbnail_path, views_count | 1:N comments, 1:N likes |
| **comments** | id, user_id (FK), video_id (FK), body | — |
| **likes** | id, user_id (FK), video_id (FK), UNIQUE(user_id, video_id) | — |
| **subscriptions** | id, subscriber_id (FK→users), channel_id (FK→users), UNIQUE | — |

Все таблицы нормализованы, внешние ключи проиндексированы.

---

## API FastAPI

### REST-эндпоинты

| Метод | Эндпоинт | Описание | Статусы |
|-------|----------|----------|---------|
| `GET` | `/api/v1/videos?page=1&limit=12` | Список видео с пагинацией | 200 |
| `GET` | `/api/v1/videos/{id}?user_id=1` | Детали видео + лайки + флаг `liked_by_me` | 200, 404 |
| `POST` | `/api/v1/videos/{id}/like?user_id=1` | Лайк/дизлайк видео | 200 |
| `GET` | `/api/v1/videos/{id}/comments` | Список комментариев с именами | 200 |
| `POST` | `/api/v1/videos/{id}/comments?user_id=1&body=текст` | Добавить комментарий | 200 |

### WebSocket

| Эндпоинт | Описание |
|----------|----------|
| `wss://api.vh.khalitov.ai-info.ru/ws/video/{id}` | Real-time обновления просмотров и лайков |

**Формат сообщений:**
```json
{"event": "video.updated", "video_id": 1, "views_count": 42}
{"event": "video.liked", "video_id": 1, "likes_count": 15}
```

---

## Real-time цепочка

```
Действие в браузере
    │
    ▼
Laravel Controller (store, show)
    │
    ▼
Redis::publish('video.updated', {...})
    │
    ▼
Redis Pub/Sub
    │
    ▼
FastAPI redis_subscriber.py (listen)
    │
    ▼
WebSocketManager.broadcast()
    │
    ▼
Все WebSocket-клиенты на странице видео
    │
    ▼
React setStats() → обновление DOM
```
