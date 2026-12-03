# Чеклист переноса zhiraf-ufa.ru — **вариант A (БД стейджа)**

**Решение:** на боевом сайте — **целиком БД с `b2b-tour.ru`** после search-replace домена на `zhiraf-ufa.ru` (+ тема и uploads по плану).  
**Это не команда на деплой.** Переезд на REG.RU — только после секретов и **явного разрешения владельца** (в т.ч. merge **PR #212**).

## Связанные артефакты

| Артефакт | Назначение |
|----------|------------|
| `zhiraf-ufa-prod-legacy-redirects.csv` | 301 со старого прода (до замены БД — на случай отката/сверки) |
| `inc/redirects.php` + `legacy-attachments.php` | PR **#212** (редиректы в теме) |
| `scripts/build_prod_legacy_redirect_map.py` | Пересборка CSV |
| `scripts/verify_url_map_sitemap.py` | Семантика + `--legacy-csv` |
| `scripts/zhiraf_prod_db_cutover.py` | План / dry-run cutover БД |
| `scripts/deploy_zhiraf_b2b_theme_sftp.py` | **Только b2b-tour.ru** (тема) |
| `deliverables/zhiraf-ufa/cutover-artifacts/` | Дампы SQL локально (**в .gitignore**, не коммитить) |

---

## Фаза 1 — подготовка (репозиторий + тест, **без прода**)

Выполняет команда в Cursor; прод не трогаем.

1. **Тема на b2b** — актуальный `main` / PR **#213** («О нас») на стейдже; виртуальные лендинги открываются 200.
2. **PR #212** — редиректы: `python3 scripts/verify_url_map_sitemap.py --legacy-csv` → **166/166** в коде; **не мержить** до разрешения владельца.
3. **Семантика** — `python3 scripts/verify_url_map_sitemap.py` → 30/30.
4. **План БД** — `python3 scripts/zhiraf_prod_db_cutover.py plan`.
5. **Dry-run выгрузки стейджа** (когда есть `B2B_TOUR_*` в Secrets):
   - `python3 scripts/zhiraf_prod_db_cutover.py check-b2b-env`
   - `python3 scripts/zhiraf_prod_db_cutover.py export-b2b` *(без `--execute` — только план шага)*
   - После ручного `wp db export` на b2b: положить SQL в `cutover-artifacts/` и  
     `python3 scripts/zhiraf_prod_db_cutover.py dry-run-transform --sql …/b2b-export.sql`
6. **Чеклист контента на стейдже** — страницы из `06-url-map.csv` (`create`), формы, sitemap темы (`inc/sitemaps.php`), `blog_public=0` на b2b до cutover.
7. **Зафиксировать версию темы** (`ZHIRAF_UFA_VERSION`) для выкладки на прод вместе с БД.

### Особенности варианта A

- После импорта на проде **нет старых Elementor-страниц из текущей боевой БД** — контент = то, что на b2b (в основном тема + нужные WP-страницы). Legacy-редиректы всё равно нужны для **старых URL в индексе** и attachment-slug’ов.
- `uploads` — убедиться, что медиа на b2b достаточны; при необходимости rsync `wp-content/uploads` b2b → prod **в окне cutover** (отдельный шаг на хостинге).
- `wp-config.php` на проде: корректные **prod** DB credentials; `WP_HOME` / `WP_SITEURL` или опции после `search-replace`.

---

## Фаза 2 — переезд (REG.RU, **только с разрешения владельца**)

**Предусловия (gate):**

- [ ] В Cursor Secrets добавлены **prod**-переменные (см. ниже)
- [ ] Владелец **явно разрешил** merge **PR #212** и окно cutover (дата/время, UTC+5)
- [ ] `python3 scripts/zhiraf_prod_db_cutover.py check-prod-env` — без MISSING

**Порядок в окне (короткий maintenance):**

1. **Бэкап живой prod БД** (обязательно до любой записи):
   - `python3 scripts/zhiraf_prod_db_cutover.py backup-prod` → затем ручной `wp db export` на `zhiraf-ufa.ru`, файл сохранить **вне сайта** (REG.RU бэкап + локальная копия в `cutover-artifacts/`).
2. **Бэкап файлов прода** — tarball `wp-content` (минимум `uploads`, `themes/zhiraf-ufa`).
3. **Свежий export b2b** — `wp db export` на стейдже.
4. **Search-replace** (на сервере, WP-CLI):
   ```bash
   wp search-replace 'https://b2b-tour.ru' 'https://zhiraf-ufa.ru' --all-tables --precise
   wp search-replace 'http://b2b-tour.ru' 'https://zhiraf-ufa.ru' --all-tables --precise
   ```
   Либо импорт дампа и те же команды на проде.
5. **Import на prod** — `wp db import` трансформированного дампа **или** замена БД в панели (по согласованию с хостингом).
6. **Тема** — залить ту же сборку, что на b2b (`zhiraf-ufa` с merged #212).
7. **Пост-cutover WP:**
   - `wp option update blog_public 1`
   - `wp rewrite flush`
   - `wp cache flush`
8. **Проверки:**
   - Главная, `/kontakty/`, `/o-nas/`, 3–5 хабов `/tour/…/`
   - `curl -sI` по строкам **не-media** из `zhiraf-ufa-prod-legacy-redirects.csv` → 301/200
   - `https://zhiraf-ufa.ru/wp-sitemap.xml` — без b2b URL
9. **DNS / SSL** — без изменений, если домен уже на REG.RU; иначе — по инструкции хостинга **до** импорта или в начале окна.

**Откат:** восстановить **prod-backup** SQL + прежний `wp-content` из п.2.

---

## Cursor Secrets — имена (значения не коммитить)

### Уже для стейджа (фаза 1)

| Secret | Назначение |
|--------|------------|
| `B2B_TOUR_SSH_HOST` | SSH (или URL панели ISPmanager) |
| `B2B_TOUR_SSH_PORT` | опционально, default 22 |
| `B2B_TOUR_SSH_USER` | SSH user b2b |
| `B2B_TOUR_SSH_PASS` **или** `B2B_TOUR_SSH_KEY_PATH` | аутентификация |
| `B2B_TOUR_SSH_WP_ROOT` | document root WordPress **b2b-tour.ru** |
| `B2B_TOUR_WP_APP_PASSWORD` | REST bootstrap (не для cutover БД) |

### Нужны от владельца для фазы 2 (REG.RU / prod)

| Secret | Назначение |
|--------|------------|
| `ZHIRAF_UFA_SSH_HOST` | SSH к серверу с **zhiraf-ufa.ru** |
| `ZHIRAF_UFA_SSH_PORT` | опционально |
| `ZHIRAF_UFA_SSH_USER` | SSH user prod |
| `ZHIRAF_UFA_SSH_PASS` **или** `ZHIRAF_UFA_SSH_KEY_PATH` | аутентификация |
| `ZHIRAF_UFA_SSH_WP_ROOT` | **абсолютный** путь к корню WP на prod (напр. `…/zhiraf-ufa.ru/public_html`) |
| `ZHIRAF_UFA_DB_HOST` | MySQL host (часто `localhost`) |
| `ZHIRAF_UFA_DB_NAME` | имя БД prod |
| `ZHIRAF_UFA_DB_USER` | пользователь БД |
| `ZHIRAF_UFA_DB_PASS` | пароль БД |

Дополнительно **не в Secrets**, а устно/в тикете:

- Доступ **ISPmanager** (если DB/бэкапы только через панель)
- Подтверждение, что **b2b и prod на одном сервере REG.RU** или отдельные — влияет на путь rsync uploads
- **Окно maintenance** (дата, время Asia/Yekaterinburg)
- Явное **«можно мержить #212 и выкладывать на prod»**

---

## После выкладки

1. GSC / Вебмастер — переобход sitemap `https://zhiraf-ufa.ru/wp-sitemap.xml`
2. Мониторинг 404 (legacy attachment) 48–72 ч
3. **b2b-tour.ru** — оставить `blog_public=0` / noindex; не отключать до стабилизации прода