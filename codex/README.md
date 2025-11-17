# Codex для Bitrix-проекта

Эта папка `codex/` — универсальный набор инструментов, который позволяет:

- брать техническое задание в формате Markdown,
- описывать доменную модель и структуру БД,
- планировать работу через батчи со статусами,
- запускать Codex, который:
  - пишет код строго по стандартам,
  - создаёт/обновляет юнит-тесты,
  - помогает довести проект до зелёных тестов, чистого PHPStan и стиля,
  - отмечает выполненные батчи и сохраняет отчёты.

Папка `codex/` кладётся в корень Bitrix-проекта рядом с `/bitrix`, `/local`, `composer.json` и т.д.

## Быстрый старт

1. Склонируй проект и перейди в корень Bitrix.
2. Выполни `./codex/bin/codex-init` — он проверит PHP/composer, подтянет зависимости, положит шаблонные тесты и создаст `codex/.env.local`.
3. Заполни `codex/.env.local` (BITRIX_ROOT, ключ модели) и выполни `source codex/.env.local`. Дополнительно настроить можно через `codex/config/codex-model.yaml`.
4. Заполни `codex/inputs/requirements.md` и (при необходимости) `codex/specs/*`.
5. Запусти первый батч: `./codex/bin/codex-orchestrate --stage=generate` (для демо можно использовать `./codex/bin/demo.sh` — он включает mock-провайдера).
6. Повторяй цикл `tests → fix_* → snapshot`, пока все батчи не станут `done`.

## Что здесь есть

Основные файлы и директории:

- `codex/CODEX-PLAYBOOK.md` — пошаговый сценарий действий для разработчика.
- `codex/BATCHES.md` — как описывать батчи и статусы в `codex/batches/pipeline.json`.
- `codex/DoD.md` — Definition of Done для задач в Bitrix-проекте.
- `codex/CR_CHECKLIST.md` — чек-лист ревью для кода, который прошёл через Codex.
- `codex/config/` — конфиги для:
  - PHPUnit (`phpunit.xml`),
  - PHPStan (`phpstan.neon`),
  - PHP-CS-Fixer (`rules.php-cs-fixer.php`),
  - snapshot (`includes.txt`, `excludes.txt`),
  - модели (`codex-model.yaml`),
  - пайплайна (`codex.yaml`).
- `codex/inputs/`:
  - `requirements.md` — техническое задание (обязательный вход).
  - `specs/` — доменная модель, OpenAPI и др. расширенные спецификации.
  - `prompts/` — промпты для Codex, включая `orchestrator_prompt.md`.
- `codex/batches/`:
  - `pipeline.json` — список батчей с их статусами.
  - `*.yaml` — конфиги батчей для раннера (команды и стадии).
- `codex/results/`:
  - `checks/` — отчёты phpunit/phpstan/php-cs-fixer.
  - `batches/` — отчёты по батчам (опционально).
  - `snapshot/` — снапшоты состояния проекта.
- `codex/bin/`:
  - `codex-init` — подготовка окружения (composer, шаблоны, каталоги результатов).
  - `codex-model` — единая точка входа к LLM (OpenAI или mock).
  - `codex-run` — раннер батча (строит промпт, применяет патчи, обновляет статусы).
  - `codex-orchestrate` — выбирает нужный батч из `pipeline.json`.
  - `codex-snapshot` — создаёт снапшоты.
  - `demo.sh` — быстрый запуск с mock-провайдером (без обращения к реальной модели).

## Как пользоваться

Если ты разработчик Bitrix-проекта и хочешь использовать Codex:

1. Прочитай `codex/CODEX-PLAYBOOK.md`  
   Это основной документ, описывающий шаги «от ТЗ до всех батчей со статусом done».

2. Запусти `./codex/bin/codex-init`
   - инструмент проверит PHP/composer,
   - установит dev-зависимости через Composer,
   - скопирует `local/phpunit` шаблоны и создаст каталоги `codex/results`.

3. Настрой доступ к модели
   - отредактируй `codex/config/codex-model.yaml` (модель, endpoint, провайдер),
   - заполни `codex/.env.local` и выполни `source codex/.env.local` (там можно объявить `CODEX_MODEL_API_KEY` или `OPENAI_API_KEY`).

4. Подготовь входные данные
   - заполни `codex/inputs/requirements.md` своим ТЗ,
   - при необходимости опиши домен/БД в `codex/specs/domain.md`,
   - при наличии HTTP API — обнови `codex/specs/api.openapi.yaml`.

5. Опиши батчи
   - составь план батчей в `codex/batches/pipeline.json` (формат описан в `codex/BATCHES.md`),
   - при необходимости создай/отредактируй `codex/batches/*.yaml` под свои задачи.

6. Запусти Codex-оркестратор
   - `./codex/bin/codex-orchestrate --stage=generate` автоматически выберет первый pending батч,
   - при падении тестов запускай `--stage=fix_tests|fix_static|fix_style`,
   - для демонстрации без реального API используй `./codex/bin/demo.sh` (mock-ответ модели).

7. Следуй циклу
   - Codex на каждом запуске выбирает первый `pending` батч, выполняет его, обновляет статус и при необходимости создаёт отчёт,
   - ты применяешь изменения в коде, при надобности правишь руками,
   - повторяешь запуск, пока все важные батчи не станут `done` и не выполнен `DoD`.

## FAQ

- **Где хранить ключ модели?**  
  Добавь его в `codex/.env.local` (переменная `CODEX_MODEL_API_KEY` или `OPENAI_API_KEY`) и выполни `source codex/.env.local` перед запуском.

- **Как сменить модель или endpoint?**  
  Обнови `codex/config/codex-model.yaml` (поля `provider`, `model`, `base_url`, `temperature`). Можно временно указать `CODEX_MODEL_CMD` или запускать `codex-model --provider mock` для офлайн-тестов.

- **Что делать, если модель не вернула diff?**  
  Проверь содержимое `codex/results/artifacts/*.response.txt`. Убедись, что промпт включает инструкцию про диффы (см. `codex/inputs/prompts/*`). При необходимости перезапусти стадию с уточнённым ТЗ или вручную исправь код и продолжи.

- **Есть ли пример CI?**  
  См. `.github/workflows/codex.yml`: он показывает, как запускать `codex-init`, orchestrate и проверки с mock-провайдером.

Детальный пошаговый сценарий смотри в `codex/CODEX-PLAYBOOK.md`.  
Описание формата батчей и статусов — в `codex/BATCHES.md`.
