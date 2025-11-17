# Отчёты по батчам (`codex/results/batches/`)

В этой директории удобно хранить отчёты по выполнению батчей из `codex/batches/pipeline.json`.

Рекомендуемый формат имени файла:

- `codex/results/batches/{id}.md` — если тебе удобнее Markdown,
- или `codex/results/batches/{id}.json` — если хочешь использовать структуру данных.

Где `{id}` — это `id` батча из `pipeline.json`, например:

- `001-generate-entities.md`
- `010-generate-services.md`

Пример содержимого для Markdown:

```md
# Батч 001-generate-entities

Статус: done  
Дата: 2025-11-13

## Что сделано

- Созданы D7 ORM-сущности для:
  - Ticket
  - TicketMessage
  - TicketCategory
- Сгенерированы миграции для таблиц:
  - sf_support_tickets
  - sf_support_tickets_messages
  - sf_support_tickets_categories

## Изменённые файлы

- `local/modules/vendor.module/lib/Entity/TicketTable.php`
- `local/modules/vendor.module/lib/Entity/TicketMessageTable.php`
- `local/modules/vendor.module/lib/Entity/TicketCategoryTable.php`
- `local/php_interface/migrations/Version20251113090000.php`

## Проверки

- phpunit:
  - команда: `vendor/bin/phpunit --configuration codex/config/phpunit.xml`
  - результат: зелёный
- phpstan:
  - команда: `vendor/bin/phpstan analyse -c codex/config/phpstan.neon`
  - результат: критичных ошибок нет
- php-cs-fixer:
  - команда: `vendor/bin/php-cs-fixer fix --config=codex/config/rules.php-cs-fixer.php --dry-run --diff`
  - результат: замечаний нет

## Комментарии

- При дальнейшем расширении домена не забудь обновить сущности и миграции.
- Логика бизнес-прав находится в сервисах (см. батч 010-generate-services).
````

Codex может предлагать содержимое таких отчётов, а ты — сохранять их для истории и последующих итераций.
