# Геологический музей

Учебный проект (курсовая работа): сайт-витрина геологического музея на PHP и PostgreSQL.
Запускается в Docker.

## Запуск с нуля

Нужен установленный и запущенный Docker (Docker Desktop).

```
git clone https://github.com/VentidarimKin/BackendCourseWorkGeoMuseum.git
cd BackendCourseWorkGeoMuseum
docker compose up --build
```

Сайт откроется по адресу http://localhost:8080 .
Остановить: `Ctrl+C`, затем `docker compose down`.

## Сброс базы данных

Скрипты из `db/init` выполняются только при первом запуске с пустой базой. Чтобы применить
изменения схемы или демо-данных, удалите том базы и запустите заново:

```
docker compose down -v
docker compose up --build
```

## Структура

| Каталог | Назначение |
|---------|------------|
| `src/Domain` | сущности и интерфейсы хранилищ (внутренний слой) |
| `src/Application` | сценарии использования |
| `src/Infrastructure` | подключение к PostgreSQL, реализация хранилищ (PDO) |
| `src/Presentation` | маршрутизатор, контроллеры, вывод страниц |
| `templates` | HTML-шаблоны |
| `public` | корень сайта: точка входа `index.php`, стили, скрипты, загрузки |
| `db/init` | схема базы данных и демонстрационные данные |
| `docker` | настройки Apache и PHP |

Все объекты создаются и связываются в одном месте: `src/bootstrap.php`.

## Настройки

Параметры подключения к базе заданы в `compose.yaml` значениями по умолчанию. Чтобы изменить,
создайте файл `.env` с переменными `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

Перед сдачей проекта в `Dockerfile` заменить `php.ini-development` на `php.ini-production`.
