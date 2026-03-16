# Origin_Data

A Laravel-based PHP web application containerized with Docker. The project follows a clean separation between application source code and infrastructure configuration.

---

## Tech Stack

- **Backend:** PHP (Laravel framework)
- **Templating:** Blade (Laravel's built-in template engine)
- **Containerization:** Docker & Docker Compose

---

## Project Structure

```
Origin_Data/
├── src/                  # Laravel application source code
├── docker/               # Docker configuration files
├── docker-compose.yml    # Docker Compose orchestration
└── .gitignore
```

---

## Requirements

- [Docker](https://www.docker.com/) (v20+)
- [Docker Compose](https://docs.docker.com/compose/) (v2+)

---

## Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/DimaForostenko/Origin_Data.git
cd Origin_Data
```

### 2. Start the application

```bash
docker-compose up -d
```

This command will build and start all required containers in the background.

### 3. Install PHP dependencies (first time only)

```bash
docker-compose exec app composer install
```

### 4. Set up environment variables

```bash
cp src/.env.example src/.env
docker-compose exec app php artisan key:generate
```

### 5. Run database migrations (if applicable)

```bash
docker-compose exec app php artisan migrate
```

---

## Stopping the Application

```bash
docker-compose down
```

---

## Development

To view application logs:

```bash
docker-compose logs -f
```

To access the application container shell:

```bash
docker-compose exec app bash
```

---

## Contributing

1. Fork the repository
2. Create a new branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m 'Add some feature'`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a Pull Request

---

## Author

**Dima Forostenko** — [GitHub](https://github.com/DimaForostenko)

---

## License

This project is open source. See the repository for details.

# Origin_Data

Веб-застосунок на базі Laravel (PHP), контейнеризований за допомогою Docker. Проєкт побудований з чітким розділенням між вихідним кодом застосунку та інфраструктурною конфігурацією.

---

## Технологічний стек

- **Бекенд:** PHP (фреймворк Laravel)
- **Шаблонізатор:** Blade (вбудований рушій шаблонів Laravel)
- **Контейнеризація:** Docker & Docker Compose

---

## Структура проєкту

```
Origin_Data/
├── src/                  # Вихідний код Laravel-застосунку
├── docker/               # Конфігураційні файли Docker
├── docker-compose.yml    # Оркестрація Docker Compose
└── .gitignore
```

---

## Вимоги

- [Docker](https://www.docker.com/) (v20+)
- [Docker Compose](https://docs.docker.com/compose/) (v2+)

---

## Початок роботи

### 1. Клонування репозиторію

```bash
git clone https://github.com/DimaForostenko/Origin_Data.git
cd Origin_Data
```

### 2. Запуск застосунку

```bash
docker-compose up -d
```

Ця команда збере та запустить усі необхідні контейнери у фоновому режимі.

### 3. Встановлення PHP-залежностей (лише перший раз)

```bash
docker-compose exec app composer install
```

### 4. Налаштування змінних середовища

```bash
cp src/.env.example src/.env
docker-compose exec app php artisan key:generate
```

### 5. Запуск міграцій бази даних (за потреби)

```bash
docker-compose exec app php artisan migrate
```

---

## Зупинка застосунку

```bash
docker-compose down
```

---

## Розробка

Перегляд логів застосунку:

```bash
docker-compose logs -f
```

Доступ до оболонки контейнера:

```bash
docker-compose exec app bash
```

---

## Участь у розробці

1. Зробіть форк репозиторію
2. Створіть нову гілку: `git checkout -b feature/назва-функції`
3. Зафіксуйте зміни: `git commit -m 'Додати нову функцію'`
4. Відправте гілку: `git push origin feature/назва-функції`
5. Відкрийте Pull Request

---

## Автор

**Дмитро Форостенко** — [GitHub](https://github.com/DimaForostenko)

---

## Ліцензія

Проєкт є відкритим кодом. Деталі дивіться в репозиторії.
