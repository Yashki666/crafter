# ⚒ Crafter — Инвентарь с крафтом предметов

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php)](https://www.php.net)
[![Tests](https://img.shields.io/badge/tests-7%20passing-brightgreen?style=flat-square)](tests/Feature/CraftTest.php)
[![License](https://img.shields.io/badge/license-MIT-blue?style=flat-square)](LICENSE)

Лабораторная работа №5. Laravel-приложение для учёта инвентаря игрока с возможностью создания предметов по рецептам. Крафт списывает ресурсы и добавляет результат в одной транзакции.

---

## 📸 Скриншоты

| Список рецептов | Карточка рецепта | Форма создания |
|---|---|---|
| ![Список рецептов](docs/screenshots/01-recipes-index.png) | ![Карточка](docs/screenshots/02-recipe-show.png) | ![Форма](docs/screenshots/03-recipe-create.png) |

| Инвентарь | Успешный крафт | Ошибка нехватки ресурсов |
|---|---|---|
| ![Инвентарь](docs/screenshots/04-inventory.png) | ![Крафт](docs/screenshots/05-craft-success.png) | ![Ошибка](docs/screenshots/06-craft-error.png) |

> Скриншоты положить в папку `docs/screenshots/` перед публикацией.

---

## ✨ Возможности

- 📋 Полный CRUD рецептов (создание, просмотр, редактирование, удаление)
- ⚙️ Крафт предметов с атомарным списанием ресурсов
- 🧪 Валидация с замыканиями и `Rule::exists()->where()`
- 🔄 Транзакции с `lockForUpdate` для защиты от гонок
- 🌱 Идемпотентные сидеры (повторный запуск не плодит дубли)
- 🧰 Фабрики с состояниями и `afterCreating`
- ✅ 7 Feature-тестов, покрывающих все бизнес-правила

---

## 🛠 Требования

- PHP ≥ 8.3
- Composer
- MySQL 8 (OSPanel 6) или любая другая СУБД
- Node.js (опционально, для сборки ассетов)

---

## 🚀 Установка

```bash
# 1. Клонируем репозиторий
git clone https://github.com/Yashi666/crafter.git
cd crafter

# 2. Устанавливаем зависимости
composer install

# 3. Создаём файл окружения
cp .env.example .env

# 4. Настраиваем подключение к БД в .env
#    DB_HOST=MySQL-8.2    # имя модуля в OSPanel 6, не localhost!
#    DB_DATABASE=crafter

# 5. Генерируем ключ приложения
php artisan key:generate

# 6. Создаём базу данных crafter (через phpMyAdmin / HeidiSQL)

# 7. Миграции + сидеры
php artisan migrate:fresh --seed

# 8. Запуск (выбрать одно)
php artisan serve                    # встроенный сервер
# или настроить домен в OSPanel 6 через .osp/project.ini
