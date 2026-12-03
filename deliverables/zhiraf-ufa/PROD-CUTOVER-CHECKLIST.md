# Чеклист переноса темы zhiraf-ufa → zhiraf-ufa.ru (без автодеплоя)

Связанные артефакты:

- Инвентарь 301: `deliverables/zhiraf-ufa/zhiraf-ufa-prod-legacy-redirects.csv` (генератор: `scripts/build_prod_legacy_redirect_map.py`)
- Реализация редиректов: `wp-theme/zhiraf-ufa/inc/redirects.php` + `inc/legacy-attachments.php`
- Семантика новых URL: `teya-memory/semantic-core/zhiraf-ufa-2026/06-url-map.csv`
- Исходный срез прода: `deliverables/zhiraf-ufa/url_map_zhiraf-ufa.ru.csv`

## До выкладки на прод

1. **Сверка маршрутизации с семантикой** — `python3 scripts/verify_url_map_sitemap.py` (ожидается `0`, расхождений нет).
2. **Покрытие legacy-редиректов в коде** — `python3 scripts/verify_url_map_sitemap.py --legacy-csv deliverables/zhiraf-ufa/zhiraf-ufa-prod-legacy-redirects.csv` (каждый `old_url` должен иметь явный 301 в `legacy_redirect_map` или путь в `legacy-attachments`).
3. **Живые ответы на стейдже под боевым доменом (или локально с подменой host)** — для каждой строки CSV:
   - `curl -sI` по `old_url` (путь на стейдже с темой): **301** `Location` = канонический `new_url`, либо **200** для URL из блока `keep` в `url_map` (те же пути, что в новой теме).
   - Целевой `new_url` после follow-редиректов: **200** (не 404).
4. **Sitemap прода после cutover** — без `/tip/`, attachment-slug’ов, `kontacty`, `rasskazy`; canonical только `https://zhiraf-ufa.ru`.
5. **Блочные страницы Elementor** — при сценарии «чистая БД + только тема» старые Elementor-страницы не рендерятся; все attachment/мусорные slug’и уходят в 301 (см. CSV). При сценарии «старая БД» проверить вручную топ-10 лендингов из Search Console.

## После выкладки

1. Повторить п. 2–3 против `https://zhiraf-ufa.ru` (выборочно 20 URL + все не-media из CSV).
2. `site:zhiraf-ufa.ru` / GSC Coverage — нет всплеска 404 по attachment-путям.