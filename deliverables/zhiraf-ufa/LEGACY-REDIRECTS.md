# Legacy redirects — zhiraf-ufa.ru → тема

## Выбранный механизм: **тема (`inc/redirects.php` + `legacy-attachments.php`)**

| Вариант | Почему не основной |
|---------|-------------------|
| `.htaccess` | Редиректы не версиониются вместе с темой, легко расходятся со стейджем; на shared-хостинге правки опаснее merge при деплое. |
| Плагин (Redirection/Yoast) | Зависимость от состояния БД на проде, нет гарантии на b2b-tour.ru, сложнее code review. |
| **Тема** | Уже есть hook `template_redirect` (priority 0), retired resort map, 154 attachment slug’а; деплой темы = единая активация на стейдже и проде. |

Явные бизнес-URL — в `zhiraf_ufa_legacy_redirect_map()`. Старые медиа/Elementor attachment pages — в `zhiraf_ufa_legacy_attachment_paths()`, отдают 301 на `/` только при **404** (если slug не занят записью в БД).

## Инвентарь

- `url_map_zhiraf-ufa.ru.csv` — 185 строк: **8 keep** (тот же путь в новой теме), **177×301**.
- `zhiraf-ufa-prod-legacy-redirects.csv` — **166** уникальных `old_url` с `new_url` и `reason` (дедуп 177 строк url_map + sitemap + 06-url-map).
- Живой sitemap прода (дек 2025): 15 URL; все учтены в keep или explicit map.

Пересборка CSV: `python3 scripts/build_prod_legacy_redirect_map.py`.

Проверка покрытия в коде: `python3 scripts/verify_url_map_sitemap.py --legacy-csv`.