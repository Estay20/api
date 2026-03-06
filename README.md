# API Project

**Проект API с CRUD-операциями** на PHP (Laravel).
Позволяет создавать, читать, обновлять и удалять данные через REST API.

---

## 🚀 Возможности

* Создание (Create) ресурсов
* Чтение (Read) данных
* Обновление (Update) ресурсов
* Удаление (Delete) ресурсов
* Работа с базой данных MySQL
* Аутентификация пользователей (опционально)

---

## 🛠 Стек технологий

**Backend:** PHP, Laravel, MySQL, REST API
**Версионный контроль:** Git / GitLab

---

## 📂 Структура проекта

```id="api-structure"
app/                # Контроллеры и модели
routes/             # Web и API маршруты
database/migrations/ # Миграции базы данных
```

---

## ⚙️ Установка

1. Клонировать проект:

```bash
git clone https://github.com/Estay20/api.git
```

2. Перейти в папку проекта:

```bash
cd api
```

3. Установить зависимости:

```bash
composer install
```

4. Настроить `.env`:

```bash
cp .env.example .env
```

5. Сгенерировать ключ приложения:

```bash
php artisan key:generate
```

6. Выполнить миграции базы данных:

```bash
php artisan migrate
```

7. Запустить локальный сервер:

```bash
php artisan serve
```

---

## 👨‍💻 Автор

Estay
GitHub: https://github.com/Estay20
